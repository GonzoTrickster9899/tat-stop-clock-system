<?php
require_once APPPATH . 'controllers/BaseController.php';

class Cases extends BaseController {
    
    public function index() {
        $data = [
            'cases' => $this->model->get_all_cases(),
            'statuses' => $this->model->get_all_statuses(),
            'page_title' => 'Case Management',
        ];
        $this->view('layout/header', $data);
        $this->view('cases/index', $data);
        $this->view('layout/footer', $data);
    }

    public function view_case($id = '') {
        $case = $this->model->get_case($id);
        if (!$case) {
            header('Location: ' . BASE_URL . 'cases');
            exit;
        }
        $data = [
            'case' => $case,
            'statuses' => $this->model->get_all_statuses(),
            'audit_logs' => $this->model->get_audit_logs($id),
            'page_title' => $case['case_number'],
        ];
        $this->view('layout/header', $data);
        $this->view('cases/view', $data);
        $this->view('layout/footer', $data);
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->all_input();
            $result = $this->model->create_case($data);
            $this->json_response(['success' => true, 'case' => $result]);
        }
        $data = [
            'statuses' => $this->model->get_all_statuses(),
            'page_title' => 'Create Case',
        ];
        $this->view('layout/header', $data);
        $this->view('cases/create', $data);
        $this->view('layout/footer', $data);
    }
}
