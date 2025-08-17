<?php
require_once(__DIR__ . '/../controllers/blog.controller.php');

$blogController = new BlogController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_GET['action'] === 'create') {
    $blogController->create();
} else {
    header('Content-Type: application/json');
    echo json_encode([
        "success" => false,
        "message" => "Invalid action or request method",
        "status_code" => 400
    ]);
}
