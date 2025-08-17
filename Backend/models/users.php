<?php
require_once(__DIR__ . '/../config/db.php');

class User {
    public $conn;

    public function __construct() {
        global $conn; 
        $this->conn = $conn;
    }

    public function create($username, $email, $password) {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)"
        );

        $result = $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':password' => $password
        ]);

        if ($result) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    public function existsByEmail($email) {
        $stmt = $this->conn->prepare(
            "SELECT user_id FROM users WHERE email = :email"
        );

        $stmt->execute([':email' => $email]);

        return $stmt->rowCount() > 0;
    }
}
?>
