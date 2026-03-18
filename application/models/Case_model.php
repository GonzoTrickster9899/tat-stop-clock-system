<?php
/**
 * Case Model
 * Handles case operations and TAT calculations
 */

class Case_model {
    private $db;

    public function __construct() {
        $this->db = new JsonDB();
    }

    public function get_all_cases() {
        $cases = $this->db->read('cases');
        foreach ($cases as &$case) {
            $tat = $this->calculate_tat($case['id'], $case['filed_date']);
            $case['tat'] = $tat;
        }
        return $cases;
    }

    public function get_case($id) {
        $case = $this->db->find('cases', $id);
        if ($case) {
            $case['tat'] = $this->calculate_tat($case['id'], $case['filed_date']);
            $case['stop_clock_history'] = $this->get_stop_clock_history($id);
        }
        return $case;
    }

    public function create_case($data) {
        $cases = $this->db->read('cases');
        $count = count($cases) + 1;
        $data['case_number'] = 'TAT-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        $data['filed_date'] = date('Y-m-d H:i:s');
        $data['status_id'] = 'status-001';
        $data['current_status'] = 'New';
        $data['status_type'] = 'active';
        
        $record = $this->db->insert('cases', $data);
        
        $this->log_audit($record['id'], $data['case_number'], 'case_created', 'Case created', '', 'New', 'System');
        
        return $record;
    }

    public function update_case_status($case_id, $new_status_id, $reason = '') {
        $case = $this->db->find('cases', $case_id);
        if (!$case) return null;

        $statuses = $this->db->read('statuses');
        $new_status = null;
        foreach ($statuses as $s) {
            if ($s['id'] === $new_status_id) {
                $new_status = $s;
                break;
            }
        }
        if (!$new_status) return null;

        $old_status = $case['current_status'];
        $old_type = $case['status_type'];
        $new_type = $new_status['type'];

        // Handle Stop Clock logic
        if ($old_type === 'active' && $new_type === 'stop_clock') {
            // Trigger stop clock
            $sc_record = [
                'case_id' => $case_id,
                'start_time' => date('Y-m-d H:i:s'),
                'end_time' => null,
                'reason' => $reason,
                'status_on_pause' => $new_status['name'],
                'status_on_resume' => null,
                'is_active' => true,
            ];
            $this->db->insert('stop_clocks', $sc_record);
            
            $this->log_audit($case_id, $case['case_number'], 'stop_clock_start', 
                'Stop Clock activated - ' . $new_status['name'], $old_status, $new_status['name'], 'System');
        }
        elseif ($old_type === 'stop_clock' && ($new_type === 'active' || $new_type === 'closed')) {
            // Resume clock
            $stop_clocks = $this->db->read('stop_clocks');
            foreach ($stop_clocks as &$sc) {
                if ($sc['case_id'] === $case_id && $sc['is_active'] === true) {
                    $sc['end_time'] = date('Y-m-d H:i:s');
                    $sc['status_on_resume'] = $new_status['name'];
                    $sc['is_active'] = false;
                    $sc['updated_at'] = date('Y-m-d H:i:s');
                    break;
                }
            }
            $this->db->write('stop_clocks', $stop_clocks);
            
            $this->log_audit($case_id, $case['case_number'], 'stop_clock_end', 
                'Stop Clock deactivated - Resumed to ' . $new_status['name'], $old_status, $new_status['name'], 'System');
        }
        elseif ($old_type === 'stop_clock' && $new_type === 'stop_clock') {
            // Switching between stop clock statuses
            $stop_clocks = $this->db->read('stop_clocks');
            foreach ($stop_clocks as &$sc) {
                if ($sc['case_id'] === $case_id && $sc['is_active'] === true) {
                    $sc['end_time'] = date('Y-m-d H:i:s');
                    $sc['status_on_resume'] = $new_status['name'];
                    $sc['is_active'] = false;
                    $sc['updated_at'] = date('Y-m-d H:i:s');
                    break;
                }
            }
            $this->db->write('stop_clocks', $stop_clocks);
            
            // Start new stop clock
            $sc_record = [
                'case_id' => $case_id,
                'start_time' => date('Y-m-d H:i:s'),
                'end_time' => null,
                'reason' => $reason,
                'status_on_pause' => $new_status['name'],
                'status_on_resume' => null,
                'is_active' => true,
            ];
            $this->db->insert('stop_clocks', $sc_record);
        }

        // Status change audit
        $this->log_audit($case_id, $case['case_number'], 'status_change', 
            'Status changed from ' . $old_status . ' to ' . $new_status['name'], $old_status, $new_status['name'], 'System');

        // Update the case
        return $this->db->update('cases', $case_id, [
            'status_id' => $new_status_id,
            'current_status' => $new_status['name'],
            'status_type' => $new_type,
        ]);
    }

    public function calculate_tat($case_id, $filed_date) {
        $filed = new DateTime($filed_date);
        $now = new DateTime();
        
        $calendar_days = $filed->diff($now)->days;
        
        // Calculate total stop clock duration
        $stop_clocks = $this->db->find_where('stop_clocks', ['case_id' => $case_id]);
        $total_stop_seconds = 0;
        $stop_clock_entries = [];
        
        foreach ($stop_clocks as $sc) {
            $start = new DateTime($sc['start_time']);
            $end = $sc['end_time'] ? new DateTime($sc['end_time']) : $now;
            $diff = $start->diff($end);
            $seconds = ($diff->days * 86400) + ($diff->h * 3600) + ($diff->i * 60) + $diff->s;
            $total_stop_seconds += $seconds;
            
            $stop_clock_entries[] = [
                'start' => $sc['start_time'],
                'end' => $sc['end_time'],
                'reason' => $sc['reason'],
                'duration_days' => round($seconds / 86400, 1),
                'is_active' => $sc['is_active'],
            ];
        }
        
        $total_stop_days = round($total_stop_seconds / 86400, 1);
        $active_tat_days = max(0, $calendar_days - $total_stop_days);
        
        return [
            'calendar_days' => $calendar_days,
            'stop_clock_days' => $total_stop_days,
            'active_tat_days' => round($active_tat_days, 1),
            'stop_clock_entries' => $stop_clock_entries,
        ];
    }

    public function get_stop_clock_history($case_id) {
        return $this->db->find_where('stop_clocks', ['case_id' => $case_id]);
    }

    public function get_all_statuses() {
        return $this->db->read('statuses');
    }

    public function get_audit_logs($case_id = null) {
        if ($case_id) {
            return $this->db->find_where('audit_logs', ['case_id' => $case_id]);
        }
        $logs = $this->db->read('audit_logs');
        usort($logs, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        return $logs;
    }

    public function get_dashboard_stats() {
        $cases = $this->get_all_cases();
        $stats = [
            'total_cases' => count($cases),
            'active_cases' => 0,
            'stopped_cases' => 0,
            'closed_cases' => 0,
            'avg_active_tat' => 0,
            'avg_calendar_tat' => 0,
            'total_stop_clock_days' => 0,
            'cases_by_status' => [],
            'cases_by_priority' => ['high' => 0, 'medium' => 0, 'low' => 0],
        ];

        $active_tat_sum = 0;
        $calendar_tat_sum = 0;
        $status_counts = [];

        foreach ($cases as $case) {
            if ($case['status_type'] === 'active') $stats['active_cases']++;
            elseif ($case['status_type'] === 'stop_clock') $stats['stopped_cases']++;
            elseif ($case['status_type'] === 'closed') $stats['closed_cases']++;

            $active_tat_sum += $case['tat']['active_tat_days'];
            $calendar_tat_sum += $case['tat']['calendar_days'];
            $stats['total_stop_clock_days'] += $case['tat']['stop_clock_days'];

            if (!isset($status_counts[$case['current_status']])) {
                $status_counts[$case['current_status']] = 0;
            }
            $status_counts[$case['current_status']]++;

            if (isset($case['priority'])) {
                $stats['cases_by_priority'][$case['priority']]++;
            }
        }

        if ($stats['total_cases'] > 0) {
            $stats['avg_active_tat'] = round($active_tat_sum / $stats['total_cases'], 1);
            $stats['avg_calendar_tat'] = round($calendar_tat_sum / $stats['total_cases'], 1);
        }

        $stats['cases_by_status'] = $status_counts;

        return $stats;
    }

    private function log_audit($case_id, $case_number, $action, $description, $old_status, $new_status, $user) {
        $logs = $this->db->read('audit_logs');
        $logs[] = [
            'id' => 'log-' . substr(md5(uniqid(mt_rand(), true)), 0, 8),
            'case_id' => $case_id,
            'case_number' => $case_number,
            'action' => $action,
            'description' => $description,
            'old_status' => $old_status,
            'new_status' => $new_status,
            'user' => $user,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $this->db->write('audit_logs', $logs);
    }
}
