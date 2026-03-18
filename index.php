<?php
/**
 * Turn-Around Time Stop Clock System
 * CodeIgniter 3 - PHP 7.2 Compatible
 * JSON File-Based Storage
 */

define('ENVIRONMENT', 'development');
define('BASEPATH', __DIR__ . '/system/');
define('APPPATH', __DIR__ . '/application/');
define('VIEWPATH', APPPATH . 'views/');
define('FCPATH', __DIR__ . '/');

// Simple routing without full CI framework
$uri = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$base_segments = trim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
if ($base_segments && strpos($uri, $base_segments) === 0) {
    $uri = trim(substr($uri, strlen($base_segments)), '/');
}

$segments = $uri ? explode('/', $uri) : [];
$controller = isset($segments[0]) && $segments[0] !== '' ? $segments[0] : 'dashboard';
$method = isset($segments[1]) ? $segments[1] : 'index';
$params = array_slice($segments, 2);

// Base URL detection
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$script_dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
define('BASE_URL', $protocol . '://' . $host . $script_dir . '/');

// Load helper
require_once APPPATH . 'helpers/json_db_helper.php';

// Load model
require_once APPPATH . 'models/Case_model.php';

// Route to controller
$controller_file = APPPATH . 'controllers/' . ucfirst($controller) . '.php';
if (file_exists($controller_file)) {
    require_once $controller_file;
    $class = ucfirst($controller);
    $obj = new $class();
    if (method_exists($obj, $method)) {
        call_user_func_array([$obj, $method], $params);
    } else {
        http_response_code(404);
        echo '404 - Method not found';
    }
} else {
    http_response_code(404);
    echo '404 - Controller not found';
}
