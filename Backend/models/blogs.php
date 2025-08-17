<?php
require_once(__DIR__ . '/../config/db.php');

class Blog {
    private $conn;
    private $table = "blogs";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($title, $content, $author_id) {
        try {
            $sql = "INSERT INTO {$this->table} (title, content, author_id, created_at) 
                    VALUES (:title, :content, :author_id, NOW())";
            $stmt = $this->conn->prepare($sql);

            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':content', $content);
            $stmt->bindParam(':author_id', $author_id);

            if ($stmt->execute()) {
                return true;
            }
            return false;
        } catch (PDOException $e) {
            error_log("Blog create error: " . $e->getMessage());
            return false;
        }
    }
}
