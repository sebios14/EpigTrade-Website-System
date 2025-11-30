<?php
session_start();
require_once "config.php";

if(!isset($_SESSION['id']) || $_SESSION['role'] !== 'buyer'){
    header("Location: index.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cart_id'])){
    $cart_id = intval($_POST['cart_id']);
    $buyer_id = $_SESSION['id'];

    $stmt = $conn->prepare("DELETE FROM cart WHERE id=? AND buyer_id=?");
    $stmt->bind_param("ii", $cart_id, $buyer_id);
    $stmt->execute();

    header("Location: buyer_dashboard.php#cart");
    exit;
}
?>
