<?php
require_once APPPATH . 'controllers/BaseController.php';

class Reports extends BaseController {
    
    public function index() {
        $data = [
            'cases' => $this->model->get_all_cases(),
            'stats' => $this->model->get_dashboard_stats(),
            'page_title' => 'TAT Reports',
        ];
        $this->view('layout/header', $data);
        $this->view('reports/index', $data);
        $this->view('layout/footer', $data);
    }
}
