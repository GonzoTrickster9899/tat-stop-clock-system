<?php
/**
 * JSON Database Helper
 * Provides CRUD operations using JSON files
 */

class JsonDB {
    private $data_dir;

    public function __construct() {
        $this->data_dir = FCPATH . 'data/';
        if (!is_dir($this->data_dir)) {
            mkdir($this->data_dir, 0755, true);
        }
        $this->init_data();
    }

    private function get_file($collection) {
        return $this->data_dir . $collection . '.json';
    }

    public function read($collection) {
        $file = $this->get_file($collection);
        if (!file_exists($file)) {
            return [];
        }
        $content = file_get_contents($file);
        return json_decode($content, true) ?: [];
    }

    public function write($collection, $data) {
        $file = $this->get_file($collection);
        file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT), LOCK_EX);
        return true;
    }

    public function insert($collection, $record) {
        $data = $this->read($collection);
        $record['id'] = $this->generate_id();
        $record['created_at'] = date('Y-m-d H:i:s');
        $record['updated_at'] = date('Y-m-d H:i:s');
        $data[] = $record;
        $this->write($collection, $data);
        return $record;
    }

    public function find($collection, $id) {
        $data = $this->read($collection);
        foreach ($data as $record) {
            if (isset($record['id']) && $record['id'] === $id) {
                return $record;
            }
        }
        return null;
    }

    public function update($collection, $id, $updates) {
        $data = $this->read($collection);
        foreach ($data as &$record) {
            if (isset($record['id']) && $record['id'] === $id) {
                foreach ($updates as $key => $value) {
                    $record[$key] = $value;
                }
                $record['updated_at'] = date('Y-m-d H:i:s');
                $this->write($collection, $data);
                return $record;
            }
        }
        return null;
    }

    public function delete($collection, $id) {
        $data = $this->read($collection);
        $data = array_values(array_filter($data, function($r) use ($id) {
            return !(isset($r['id']) && $r['id'] === $id);
        }));
        $this->write($collection, $data);
        return true;
    }

    public function find_where($collection, $conditions) {
        $data = $this->read($collection);
        return array_values(array_filter($data, function($record) use ($conditions) {
            foreach ($conditions as $key => $value) {
                if (!isset($record[$key]) || $record[$key] !== $value) {
                    return false;
                }
            }
            return true;
        }));
    }

    private function generate_id() {
        return sprintf('%s-%s', date('Ymd'), substr(md5(uniqid(mt_rand(), true)), 0, 8));
    }

    private function init_data() {
        // Initialize statuses if not exists
        if (empty($this->read('statuses'))) {
            $statuses = [
                ['id' => 'status-001', 'name' => 'New', 'type' => 'active', 'color' => '#3b82f6', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
                ['id' => 'status-002', 'name' => 'Under Review', 'type' => 'active', 'color' => '#8b5cf6', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
                ['id' => 'status-003', 'name' => 'In Progress', 'type' => 'active', 'color' => '#06b6d4', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
                ['id' => 'status-004', 'name' => 'Awaiting Documents', 'type' => 'stop_clock', 'color' => '#f59e0b', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
                ['id' => 'status-005', 'name' => 'Coordinating with External Unit', 'type' => 'stop_clock', 'color' => '#ef4444', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
                ['id' => 'status-006', 'name' => 'On Hold - Client Request', 'type' => 'stop_clock', 'color' => '#f97316', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
                ['id' => 'status-007', 'name' => 'Resolved', 'type' => 'closed', 'color' => '#10b981', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
                ['id' => 'status-008', 'name' => 'Closed', 'type' => 'closed', 'color' => '#6b7280', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
            ];
            $this->write('statuses', $statuses);
        }

        // Initialize sample cases if not exists
        if (empty($this->read('cases'))) {
            $this->seed_cases();
        }
    }

    private function seed_cases() {
        $cases = [
            [
                'id' => 'case-001',
                'case_number' => 'TAT-2026-0001',
                'title' => 'Compliance Review - ABC Corporation',
                'description' => 'Annual compliance review filing for ABC Corporation.',
                'status_id' => 'status-003',
                'current_status' => 'In Progress',
                'status_type' => 'active',
                'priority' => 'high',
                'assigned_to' => 'Juan Dela Cruz',
                'filed_date' => '2026-02-15 09:00:00',
                'created_at' => '2026-02-15 09:00:00',
                'updated_at' => '2026-03-10 14:30:00',
            ],
            [
                'id' => 'case-002',
                'case_number' => 'TAT-2026-0002',
                'title' => 'License Application - XYZ Trading',
                'description' => 'New license application processing for XYZ Trading.',
                'status_id' => 'status-004',
                'current_status' => 'Awaiting Documents',
                'status_type' => 'stop_clock',
                'priority' => 'medium',
                'assigned_to' => 'Maria Santos',
                'filed_date' => '2026-02-20 10:30:00',
                'created_at' => '2026-02-20 10:30:00',
                'updated_at' => '2026-03-12 11:00:00',
            ],
            [
                'id' => 'case-003',
                'case_number' => 'TAT-2026-0003',
                'title' => 'Permit Renewal - DEF Industries',
                'description' => 'Processing permit renewal for DEF Industries.',
                'status_id' => 'status-005',
                'current_status' => 'Coordinating with External Unit',
                'status_type' => 'stop_clock',
                'priority' => 'high',
                'assigned_to' => 'Pedro Reyes',
                'filed_date' => '2026-01-10 08:00:00',
                'created_at' => '2026-01-10 08:00:00',
                'updated_at' => '2026-03-05 16:00:00',
            ],
            [
                'id' => 'case-004',
                'case_number' => 'TAT-2026-0004',
                'title' => 'Regulatory Filing - GHI Corp',
                'description' => 'Quarterly regulatory filing for GHI Corp.',
                'status_id' => 'status-007',
                'current_status' => 'Resolved',
                'status_type' => 'closed',
                'priority' => 'low',
                'assigned_to' => 'Ana Gonzales',
                'filed_date' => '2026-01-05 14:00:00',
                'created_at' => '2026-01-05 14:00:00',
                'updated_at' => '2026-02-28 09:00:00',
            ],
            [
                'id' => 'case-005',
                'case_number' => 'TAT-2026-0005',
                'title' => 'Investigation - JKL Enterprises',
                'description' => 'Investigation case for JKL Enterprises regarding compliance.',
                'status_id' => 'status-002',
                'current_status' => 'Under Review',
                'status_type' => 'active',
                'priority' => 'high',
                'assigned_to' => 'Juan Dela Cruz',
                'filed_date' => '2026-03-01 11:00:00',
                'created_at' => '2026-03-01 11:00:00',
                'updated_at' => '2026-03-15 10:00:00',
            ],
        ];
        $this->write('cases', $cases);

        // Seed stop clock history
        $stop_clocks = [
            [
                'id' => 'sc-001',
                'case_id' => 'case-002',
                'start_time' => '2026-03-01 10:00:00',
                'end_time' => '2026-03-05 14:00:00',
                'reason' => 'Awaiting submission of supporting documents from applicant.',
                'status_on_pause' => 'Awaiting Documents',
                'status_on_resume' => 'In Progress',
                'is_active' => false,
                'created_at' => '2026-03-01 10:00:00',
                'updated_at' => '2026-03-05 14:00:00',
            ],
            [
                'id' => 'sc-002',
                'case_id' => 'case-002',
                'start_time' => '2026-03-12 11:00:00',
                'end_time' => null,
                'reason' => 'Additional documents requested from client.',
                'status_on_pause' => 'Awaiting Documents',
                'status_on_resume' => null,
                'is_active' => true,
                'created_at' => '2026-03-12 11:00:00',
                'updated_at' => '2026-03-12 11:00:00',
            ],
            [
                'id' => 'sc-003',
                'case_id' => 'case-003',
                'start_time' => '2026-02-15 09:00:00',
                'end_time' => '2026-02-25 16:00:00',
                'reason' => 'Coordinating with Bureau of Customs for verification.',
                'status_on_pause' => 'Coordinating with External Unit',
                'status_on_resume' => 'In Progress',
                'is_active' => false,
                'created_at' => '2026-02-15 09:00:00',
                'updated_at' => '2026-02-25 16:00:00',
            ],
            [
                'id' => 'sc-004',
                'case_id' => 'case-003',
                'start_time' => '2026-03-05 16:00:00',
                'end_time' => null,
                'reason' => 'Awaiting response from external regulatory body.',
                'status_on_pause' => 'Coordinating with External Unit',
                'status_on_resume' => null,
                'is_active' => true,
                'created_at' => '2026-03-05 16:00:00',
                'updated_at' => '2026-03-05 16:00:00',
            ],
            [
                'id' => 'sc-005',
                'case_id' => 'case-004',
                'start_time' => '2026-01-20 10:00:00',
                'end_time' => '2026-01-28 15:00:00',
                'reason' => 'Client requested hold for internal review.',
                'status_on_pause' => 'On Hold - Client Request',
                'status_on_resume' => 'In Progress',
                'is_active' => false,
                'created_at' => '2026-01-20 10:00:00',
                'updated_at' => '2026-01-28 15:00:00',
            ],
        ];
        $this->write('stop_clocks', $stop_clocks);

        // Seed audit log
        $audit_logs = [
            [
                'id' => 'log-001',
                'case_id' => 'case-002',
                'case_number' => 'TAT-2026-0002',
                'action' => 'stop_clock_start',
                'description' => 'Stop Clock activated - Awaiting Documents',
                'old_status' => 'In Progress',
                'new_status' => 'Awaiting Documents',
                'user' => 'System',
                'created_at' => '2026-03-01 10:00:00',
            ],
            [
                'id' => 'log-002',
                'case_id' => 'case-002',
                'case_number' => 'TAT-2026-0002',
                'action' => 'stop_clock_end',
                'description' => 'Stop Clock deactivated - Resumed processing',
                'old_status' => 'Awaiting Documents',
                'new_status' => 'In Progress',
                'user' => 'System',
                'created_at' => '2026-03-05 14:00:00',
            ],
            [
                'id' => 'log-003',
                'case_id' => 'case-003',
                'case_number' => 'TAT-2026-0003',
                'action' => 'stop_clock_start',
                'description' => 'Stop Clock activated - Coordinating with External Unit',
                'old_status' => 'In Progress',
                'new_status' => 'Coordinating with External Unit',
                'user' => 'System',
                'created_at' => '2026-02-15 09:00:00',
            ],
        ];
        $this->write('audit_logs', $audit_logs);
    }
}
