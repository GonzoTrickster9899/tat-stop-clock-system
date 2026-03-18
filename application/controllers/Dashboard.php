<?php
require_once APPPATH . 'controllers/BaseController.php';

class Dashboard extends BaseController {
    
    public function index() {
        $data = [
            'stats' => $this->model->get_dashboard_stats(),
            'cases' => $this->model->get_all_cases(),
            'page_title' => 'Dashboard',
        ];
        $this->view('layout/header', $data);
        $this->view('dashboard/index', $data);
        $this->view('layout/footer', $data);
    }
}
