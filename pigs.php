<?php
session_start();
require 'config.php'; 


if(!isset($_SESSION['id'])){
    header("Location: index.php");
    exit;
}


if(isset($_POST['add_pig'])){
    $pig_name = $_POST['pig_name'];
    $breed = $_POST['breed'];
    $weight = $_POST['weight'];
    $price = $_POST['price'];

   
    $image = '';
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ''){
        $target_dir = "uploads/";
        if(!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $target_dir.$image);
    }

    $stmt = $conn->prepare("INSERT INTO pigs (pig_name, breed, weight, price, image) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdds", $pig_name, $breed, $weight, $price, $image);
    $stmt->execute();
    $stmt->close();
    header("Location: pigs.php");
}


if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    
    $res = $conn->query("SELECT image FROM pigs WHERE id=$id");
    $row = $res->fetch_assoc();
    if($row['image'] && file_exists('uploads/'.$row['image'])){
        unlink('uploads/'.$row['image']);
    }
    $conn->query("DELETE FROM pigs WHERE id=$id");
    header("Location: pigs.php");
}


if(isset($_POST['edit_pig'])){
    $id = $_POST['id'];
    $pig_name = $_POST['pig_name'];
    $breed = $_POST['breed'];
    $weight = $_POST['weight'];
    $price = $_POST['price'];

   
    $image = $_POST['old_image']; 
    if(isset($_FILES['image']) && $_FILES['image']['name'] != ''){
        if($image && file_exists('uploads/'.$image)) unlink('uploads/'.$image);
        $image = time() . "_" . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], 'uploads/'.$image);
    }

    $stmt = $conn->prepare("UPDATE pigs SET pig_name=?, breed=?, weight=?, price=?, image=? WHERE id=?");
    $stmt->bind_param("ssddsi", $pig_name, $breed, $weight, $price, $image, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: pigs.php");
}


$pigs = $conn->query("SELECT * FROM pigs ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Pigs</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
.card img { max-height: 200px; object-fit: cover; }
</style>
</head>
<body class="bg-dark text-light">
<div class="container py-5">
<h1 class="mb-4">Pigs Management</h1>

<!-- Add Pig Form -->
<div class="card mb-4 p-4 bg-secondary">
    <h4>Add New Pig</h4>
    <form method="post" enctype="multipart/form-data">
        <div class="mb-2">
            <input type="text" name="pig_name" class="form-control" placeholder="Pig Name" required>
        </div>
        <div class="mb-2">
            <input type="text" name="breed" class="form-control" placeholder="Breed" required>
        </div>
        <div class="mb-2">
            <input type="number" step="0.01" name="weight" class="form-control" placeholder="Weight (kg)" required>
        </div>
        <div class="mb-2">
            <input type="number" step="0.01" name="price" class="form-control" placeholder="Price" required>
        </div>
        <div class="mb-2">
            <input type="file" name="image" class="form-control">
        </div>
        <button type="submit" name="add_pig" class="btn btn-primary">Add Pig</button>
    </form>
</div>

<!-- Display Pigs -->
<div class="row">
<?php while($pig = $pigs->fetch_assoc()): ?>
    <div class="col-md-4 mb-4">
        <div class="card bg-secondary text-light">
            <?php if($pig['image']): ?>
                <img src="uploads/<?= $pig['image'] ?>" class="card-img-top" alt="<?= $pig['pig_name'] ?>">
            <?php endif; ?>
            <div class="card-body">
                <h5 class="card-title"><?= $pig['pig_name'] ?></h5>
                <p>Breed: <?= $pig['breed'] ?><br>Weight: <?= $pig['weight'] ?> kg<br>Price: ₱<?= $pig['price'] ?></p>
                <a href="edit_pig.php?id=<?= $pig['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="pigs.php?delete=<?= $pig['id'] ?>" onclick="return confirm('Delete this pig?')" class="btn btn-danger btn-sm">Delete</a>
            </div>
        </div>
    </div>
<?php endwhile; ?>
</div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
