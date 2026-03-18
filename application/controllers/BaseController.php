<?php
/**
 * Base Controller
 */
class BaseController {
    protected $model;

    public function __construct() {
        $this->model = new Case_model();
    }

    protected function view($template, $data = []) {
        extract($data);
        ob_start();
        include VIEWPATH . $template . '.php';
        $content = ob_get_clean();
        echo $content;
    }

    protected function json_response($data, $code = 200) {
        http_response_code($code);
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    protected function input($key, $default = '') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $raw = file_get_contents('php://input');
            $json = json_decode($raw, true);
            if ($json && isset($json[$key])) {
                return $json[$key];
            }
            return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
        }
        return isset($_GET[$key]) ? trim($_GET[$key]) : $default;
    }

    protected function all_input() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $raw = file_get_contents('php://input');
            $json = json_decode($raw, true);
            if ($json) return $json;
            return $_POST;
        }
        return $_GET;
    }
}
