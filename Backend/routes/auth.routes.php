<?php
require_once(__DIR__ . '/../controllers/auth.controller.php');

$auth_controller = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    switch ($_POST['action']) {
        case 'register':
            $auth_controller->register($_POST);
            break;
        case 'logout':
            $auth_controller->logout($_POST);
            break;
        case 'login':
            $auth_controller->login($_POST);
            break;
        default:
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Send a POST request with action']);
?>
