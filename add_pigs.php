<?php
session_start();
require 'config.php';
if(!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') exit;

if(isset($_POST['submit'])){
    $pig_name = $_POST['pig_name'];
    $breed = $_POST['breed'];
    $weight = $_POST['weight'];
    $price = $_POST['price'];

    $image = '';
    if(!empty($_FILES['image']['name'])){
        $image = time().'_'.$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'],'uploads/'.$image);
    }

    $stmt = $conn->prepare("INSERT INTO pigs (pig_name, breed, weight, price, image) VALUES (?,?,?,?,?)");
    $stmt->bind_param("ssdds",$pig_name,$breed,$weight,$price,$image);
    $stmt->execute();
    $stmt->close();

    header("Location: admin_dashboard.php?added=1");
}
