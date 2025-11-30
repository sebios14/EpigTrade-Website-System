<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($fullname && $email && $password) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, 'buyer')");
        $stmt->bind_param("sss", $fullname, $email, $hashed);
        if ($stmt->execute()) {
            $_SESSION['id'] = $conn->insert_id;
            $_SESSION['fullname'] = $fullname;
            $_SESSION['role'] = 'buyer';
            header("Location: buyer_dashboard.php");
            exit;
        } else {
            $error = "Email already exists";
        }
    } else {
        $error = "All fields are required";
    }
}
?>
