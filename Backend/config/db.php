<?php
$servername = "localhost";
$username = "root";
$password = "";
$db_name = "blog_app";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$db_name;charset=utf8", $username, $password);

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connection successful";
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
