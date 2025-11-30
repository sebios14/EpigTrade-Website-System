<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] !== 'buyer'){
    header("Location: index.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pig_id'])){
    $buyer_id = $_SESSION['id'];
    $pig_id = intval($_POST['pig_id']);

    
    $stmt = $conn->prepare("SELECT id FROM cart WHERE buyer_id=? AND pig_id=?");
    $stmt->bind_param("ii", $buyer_id, $pig_id);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows == 0){
        $stmt_insert = $conn->prepare("INSERT INTO cart (buyer_id, pig_id, created_at) VALUES (?, ?, NOW())");
        $stmt_insert->bind_param("ii", $buyer_id, $pig_id);
        $stmt_insert->execute();
    }

    header("Location: buyer_dashboard.php#cart");
    exit;
}
?>
s