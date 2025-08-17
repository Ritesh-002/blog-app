<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../models/blogs.php');

class BlogController {
    private $db;
    private $blog;

    public function __construct() {
        $database = new Database();
        $this->db = $database->connect();
        $this->blog = new Blog($this->db);
    }

    public function create() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        header('Content-Type: application/json');

        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            echo json_encode([
                "success" => false,
                "message" => "Unauthorized. Only admin can create blogs.",
                "status_code" => 403
            ]);
            return;
        }

        $data = json_decode(file_get_contents("php://input"), true);

        if (!isset($data['title']) || !isset($data['content'])) {
            echo json_encode([
                "success" => false,
                "message" => "Title and Content are required",
                "status_code" => 400
            ]);
            return;
        }

        $title = htmlspecialchars(strip_tags($data['title']));
        $content = htmlspecialchars(strip_tags($data['content']));
        $author_id = $_SESSION['user_id'];

        if ($this->blog->create($title, $content, $author_id)) {
            echo json_encode([
                "success" => true,
                "message" => "Blog created successfully",
                "status_code" => 201
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Failed to create blog",
                "status_code" => 500
            ]);
        }
    }
}
