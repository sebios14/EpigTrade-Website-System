<?php

session_start();


require 'db_connect.php'; 
$conn = connect();


if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php"); 
    exit;
}

$message = '';
$pig = null; 
$pig_id_to_edit = $_GET['id'] ?? null;


if (!$pig_id_to_edit) {
   
    header("Location: admin_dashboard.php");
    exit;
}


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_pig'])) {
    
   
    $unique_tag = trim($_POST['unique_tag']);
    $breed = trim($_POST['breed']);
    $current_weight = (float)$_POST['current_weight'];
    $age_days = (int)$_POST['age_days'];
    $gender = trim($_POST['gender']);
    $selling_price = (float)$_POST['selling_price'];
    $description = trim($_POST['description']);
    $status = trim($_POST['status']);
    $original_image = trim($_POST['original_image']);
    $image_filename = $original_image;

   
    if (empty($unique_tag) || empty($breed) || $current_weight <= 0 || $age_days <= 0 || $selling_price <= 0) {
        $message = '<div class="alert alert-danger">❌Error: All main fields must be filled and numbers must be positive.</div>';
    } else {

        
        if (isset($_FILES['pig_image']) && $_FILES['pig_image']['error'] == 0) {
            $upload_dir = 'uploads/';
            $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
            $max_size = 5 * 1024 * 1024; // 5 MB
            
            $file_info = $_FILES['pig_image'];
            $file_extension = strtolower(pathinfo($file_info['name'], PATHINFO_EXTENSION));
            
           
            $unique_filename = $unique_tag . '_' . time() . '.' . $file_extension;
            $destination = $upload_dir . $unique_filename;

            
            if (!in_array($file_info['type'], $allowed_types) || $file_info['size'] > $max_size) {
                 $message = '<div class="alert alert-warning">Warning: New image upload failed (type or size limit). Keeping old image.</div>';
                 
            } elseif (move_uploaded_file($file_info['tmp_name'], $destination)) {
                 $image_filename = $unique_filename;
                 
                 if ($original_image && file_exists($upload_dir . $original_image)) {
                     // unlink($upload_dir . $original_image); 
                 }
            } else {
                 $message = '<div class="alert alert-warning">Warning: File move failed. Keeping old image.</div>';
               
            }
        }
        
      
        $sql = "UPDATE pigs SET 
                unique_tag = ?, 
                breed = ?, 
                current_weight = ?, 
                age_days = ?, 
                gender = ?, 
                selling_price = ?, 
                description = ?,
                image_filename = ?,
                status = ?
                WHERE unique_tag = ?"; 
        
        $stmt = $conn->prepare($sql);
        
        
        $stmt->bind_param("ssdissdsss", 
            $unique_tag, $breed, $current_weight, $age_days, $gender, 
            $selling_price, $description, $image_filename, $status,
            $pig_id_to_edit 
        );

        if ($stmt->execute()) {
            $message = '<div class="alert alert-success">Pig **' . htmlspecialchars($unique_tag) . '** updated successfully!</div>';
           
            $pig_id_to_edit = $unique_tag; 
        } else {
            if ($conn->errno == 1062) { 
                $message = '<div class="alert alert-danger">Error: The new Pig Tag ID already exists. Pig not updated.</div>';
            } else {
                $message = '<div class="alert alert-danger">Database Error: ' . htmlspecialchars($conn->error) . '</div>';
            }
        }
        $stmt->close();
    }
}


if ($conn) {
  
    $sql_fetch_one = "SELECT * FROM pigs WHERE unique_tag = ?";
    $stmt_fetch = $conn->prepare($sql_fetch_one);
    $stmt_fetch->bind_param("s", $pig_id_to_edit);
    $stmt_fetch->execute();
    $result = $stmt_fetch->get_result();

    if ($result->num_rows === 1) {
        $pig = $result->fetch_assoc();
    } else {
        $message = '<div class="alert alert-danger">Error: Pig record not found.</div>';
        
    }
    $stmt_fetch->close();
}

if (!$pig) {
   
    header("Location: admin_dashboard.php"); 
    exit;
}

$admin_name = htmlspecialchars($_SESSION['fullname'] ?? 'Admin');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pig | <?= htmlspecialchars($pig['unique_tag']) ?> | EPIGTRADE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Shared Styles */
        :root {
            --primary-color: #ff00ff; 
            --body-bg: #150c2a; 
            --light-text: #e0e0e0;
            --logo-color: #00ffaa;
            --sidebar-bg: #1a1030; 
        }
        body { font-family: 'Inter', sans-serif; background: var(--body-bg); color: var(--light-text); min-height: 100vh; }
        .navbar { background-color: var(--sidebar-bg) !important; border-bottom: 1px solid rgba(255, 0, 255, 0.2); }
        .navbar-brand { color: var(--logo-color) !important; font-weight: 800; }
        .btn-logout { background-color: var(--primary-color); color: white; border: none; }
        .sidebar { width: 250px; background-color: var(--sidebar-bg); padding: 20px 0; position: fixed; top: 0; left: 0; bottom: 0; margin-top: 70px; border-right: 1px solid rgba(255, 0, 255, 0.1); }
        .sidebar-link { display: block; padding: 12px 20px; color: var(--light-text); text-decoration: none; border-left: 5px solid transparent; }
        .sidebar-link.active { background-color: rgba(0, 255, 170, 0.1); border-left: 5px solid var(--logo-color); color: white; }
        .sidebar-link:hover { background-color: rgba(255, 0, 255, 0.1); border-left: 5px solid var(--primary-color); }
        .sidebar-link i { margin-right: 10px; color: var(--primary-color); }
        .main-content { margin-left: 250px; padding: 20px; padding-top: 80px; }
        .card-custom { background-color: var(--sidebar-bg); border: 1px solid rgba(255, 0, 255, 0.3); border-radius: 10px; padding: 20px; }
        .img-preview { width: 100px; height: 100px; object-fit: cover; border-radius: 5px; margin-top: 10px; border: 2px solid var(--logo-color); }
    </style>
</head>
<body>

<nav class="navbar fixed-top navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="admin_dashboard.php">EPIGTRADE <span style="font-size:0.8em; color: var(--primary-color);">| Admin</span></a>
        <div class="d-flex align-items-center">
            <span class="nav-link text-white me-4 d-none d-md-block">
                Welcome, <strong><?= $admin_name ?></strong>
            </span>
            <a href="logout.php" class="btn btn-logout">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="d-flex">
    
    <div class="sidebar d-none d-lg-block">
        <nav class="nav flex-column">
            <a class="sidebar-link" href="admin_dashboard.php"><i class="fas fa-chart-line"></i> Dashboard</a>
            <a class="sidebar-link active" href="#"><i class="fas fa-edit"></i> Edit Pig (<?= htmlspecialchars($pig['unique_tag']) ?>)</a>
            <a class="sidebar-link" href="#"><i class="fas fa-clipboard-list"></i> Manage Orders</a>
            <a class="sidebar-link" href="#"><i class="fas fa-users"></i> Manage Users</a>
        </nav>
    </div>

    <div class="main-content flex-grow-1">
        
        <div class="dashboard-header">
            <h2 class="text-white"><i class="fas fa-edit me-2"></i> Editing Pig: **<?= htmlspecialchars($pig['unique_tag']) ?>**</h2>
        </div>
        
        <?= $message ?>

        <div class="card-custom mb-5">
            <form action="edit_pig.php?id=<?= urlencode($pig['unique_tag']) ?>" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="update_pig" value="1">
                <input type="hidden" name="original_image" value="<?= htmlspecialchars($pig['image_filename']) ?>">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="unique_tag" class="form-label">Tag ID (Unique) - Cannot be changed after creation</label>
                        <input type="text" class="form-control" id="unique_tag" name="unique_tag" value="<?= htmlspecialchars($pig['unique_tag']) ?>" readonly>
                        </div>
                    <div class="col-md-6 mb-3">
                        <label for="breed" class="form-label">Breed</label>
                        <input type="text" class="form-control" id="breed" name="breed" value="<?= htmlspecialchars($pig['breed']) ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-3 mb-3">
                        <label for="current_weight" class="form-label">Weight (kg)</label>
                        <input type="number" step="0.01" class="form-control" id="current_weight" name="current_weight" value="<?= htmlspecialchars($pig['current_weight']) ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="age_days" class="form-label">Age (Days)</label>
                        <input type="number" class="form-control" id="age_days" name="age_days" value="<?= htmlspecialchars($pig['age_days']) ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="gender" class="form-label">Gender</label>
                        <select class="form-select" id="gender" name="gender" required>
                            <option value="Male" <?= ($pig['gender'] == 'Male' ? 'selected' : '') ?>>Male</option>
                            <option value="Female" <?= ($pig['gender'] == 'Female' ? 'selected' : '') ?>>Female</option>
                        </select>
                    </div>
                     <div class="col-md-3 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <?php $statuses = ['Available for Sale', 'In Stock', 'Sold', 'Culled']; ?>
                            <?php foreach ($statuses as $s): ?>
                                <option value="<?= $s ?>" <?= ($pig['status'] == $s ? 'selected' : '') ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="selling_price" class="form-label">Selling Price (P)</label>
                        <input type="number" step="0.01" class="form-control" id="selling_price" name="selling_price" value="<?= htmlspecialchars($pig['selling_price']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="pig_image" class="form-label">Change Pig Image (Current Image Below)</label>
                        <input type="file" class="form-control" id="pig_image" name="pig_image" accept="image/*">
                        <small class="form-text text-muted">Leave empty to keep the current image.</small>
                        <div class="mt-2">
                             <?php $imagePath = !empty($pig['image_filename']) ? 'uploads/' . htmlspecialchars($pig['image_filename']) : 'https://via.placeholder.com/100x100?text=No+Image'; ?>
                            <img src="<?= $imagePath ?>" class="img-preview" alt="Current Pig Image">
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <label for="description" class="form-label">Description / Notes</label>
                    <textarea class="form-control" id="description" name="description" rows="3"><?= htmlspecialchars($pig['description']) ?></textarea>
                </div>

                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-primary" style="background-color: var(--logo-color); border: none; color: var(--body-bg);">
                        <i class="fas fa-sync-alt me-2"></i> **Update Pig Record**
                    </button>
                    <a href="admin_dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back to Dashboard
                    </a>
                </div>
            </form>
        </div>
        
    </div> 
</div> 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>