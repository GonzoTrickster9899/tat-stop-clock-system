<?php
require_once APPPATH . 'controllers/BaseController.php';

class Api extends BaseController {

    public function update_status() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json_response(['error' => 'Method not allowed'], 405);
        }
        $input = $this->all_input();
        $case_id = isset($input['case_id']) ? $input['case_id'] : '';
        $status_id = isset($input['status_id']) ? $input['status_id'] : '';
        $reason = isset($input['reason']) ? $input['reason'] : '';

        if (!$case_id || !$status_id) {
            $this->json_response(['error' => 'Missing required fields'], 400);
        }

        $result = $this->model->update_case_status($case_id, $status_id, $reason);
        if ($result) {
            $case = $this->model->get_case($case_id);
            $this->json_response(['success' => true, 'case' => $case]);
        } else {
            $this->json_response(['error' => 'Update failed'], 500);
        }
    }

    public function get_case($id = '') {
        $case = $this->model->get_case($id);
        if ($case) {
            $this->json_response($case);
        } else {
            $this->json_response(['error' => 'Case not found'], 404);
        }
    }

    public function get_cases() {
        $cases = $this->model->get_all_cases();
        $this->json_response($cases);
    }

    public function get_stats() {
        $stats = $this->model->get_dashboard_stats();
        $this->json_response($stats);
    }

    public function get_audit_logs() {
        $case_id = $this->input('case_id', '');
        $logs = $this->model->get_audit_logs($case_id ?: null);
        $this->json_response($logs);
    }

    public function create_case() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->json_response(['error' => 'Method not allowed'], 405);
        }
        $input = $this->all_input();
        $result = $this->model->create_case($input);
        $this->json_response(['success' => true, 'case' => $result]);
    }
}
