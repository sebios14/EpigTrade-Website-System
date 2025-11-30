<?php
session_start();
header('Content-Type: application/json');
require_once "config.php";


$action = $_POST['action'] ?? '';


if ($action === "register") {

    $fullname = trim($_POST['fullname'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($fullname === '' || $email === '' || $password === '') {
        echo json_encode(["success" => false, "message" => "All fields are required."]);
        exit;
    }

    
    $check = $conn->prepare("SELECT id FROM users WHERE email=?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "Email already exists."]);
        exit;
    }

    
    $hash = password_hash($password, PASSWORD_DEFAULT);

    
    $insert = $conn->prepare("INSERT INTO users (fullname, email, password, role) VALUES (?, ?, ?, 'buyer')");
    $insert->bind_param("sss", $fullname, $email, $hash);

    if ($insert->execute()) {
        echo json_encode(["success" => true, "message" => "Registration successful!"]);
    } else {
        echo json_encode(["success" => false, "message" => "Database error."]);
    }

    exit;
}



if ($action === "login") {

    $email    = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        echo json_encode(["success" => false, "message" => "Email and password required."]);
        exit;
    }

    $query = $conn->prepare("SELECT id, fullname, role, password FROM users WHERE email=?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(["success" => false, "message" => "Account not found."]);
        exit;
    }

    $user = $result->fetch_assoc();

    if (!password_verify($password, $user['password'])) {
        echo json_encode(["success" => false, "message" => "Incorrect password."]);
        exit;
    }

    
    $_SESSION['id'] = $user['id'];
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['role'] = $user['role'];

   
    $redirect = ($user['role'] === 'admin') ? "admin_dashboard.php" : "buyer_dashboard.php";

    echo json_encode([
        "success" => true,
        "message" => "Login successful!",
        "redirect" => $redirect
    ]);
    exit;
}

echo json_encode(["success" => false, "message" => "Invalid request."]);
exit;
?>
