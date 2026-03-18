<?php
require_once APPPATH . 'controllers/BaseController.php';

class Audit extends BaseController {
    
    public function index() {
        $data = [
            'logs' => $this->model->get_audit_logs(),
            'page_title' => 'Audit Trail',
        ];
        $this->view('layout/header', $data);
        $this->view('audit/index', $data);
        $this->view('layout/footer', $data);
    }
}
