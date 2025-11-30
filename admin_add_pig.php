<?php
session_start();
require 'config.php'; 

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    $pig_name = trim($_POST['pig_name']);
    $breed = trim($_POST['breed']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $weight_kg = floatval($_POST['weight_kg']);
    $uploaded_by_id = intval($_POST['uploaded_by_id']);

   
    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0){
        $file_tmp = $_FILES['image']['tmp_name'];
        $file_name = time() . '_' . basename($_FILES['image']['name']);
        $upload_dir = 'uploads/'; 
        $file_path = $upload_dir . $file_name;

        if(move_uploaded_file($file_tmp, $file_path)){
            // Insert into database
            $stmt = $conn->prepare("INSERT INTO pigs (pig_name, breed, description, price, weight_kg, image_path, uploaded_by_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())");
            $stmt->bind_param("sssddsi", $pig_name, $breed, $description, $price, $weight_kg, $file_path, $uploaded_by_id);

            if($stmt->execute()){
                echo "Pig added successfully!";
            } else {
                echo "Database error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Failed to upload image.";
        }
    } else {
        echo "No image uploaded or upload error.";
    }
} else {
    echo "Invalid request.";
}
?>
