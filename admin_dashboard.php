<?php
session_start();
require_once "config.php";


if(isset($_GET['logout'])){
    session_destroy();
    header("Location: index.php"); 
    exit;
}


if(!isset($_SESSION['id']) || $_SESSION['role'] != 'admin'){
    header("Location: index.php");
    exit;
}



if(isset($_POST['add_pig'])){
    $pig_name = trim($_POST['pig_name']);
    $breed = trim($_POST['breed']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $weight_kg = floatval($_POST['weight_kg']);
    $uploaded_by_id = $_SESSION['id'];

    
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $uploadDir = "uploads/";
        if(!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileExt = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid('pig_').'.'.$fileExt;
        $targetFile = $uploadDir . $fileName;

        if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
            $image_path = $targetFile;
        } else {
            $image_path = '';
        }
    } else {
        $image_path = '';
    }

    
    $stmt = $conn->prepare("INSERT INTO pigs (pig_name, breed, description, price, weight_kg, image_path, uploaded_by_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssddsi", $pig_name, $breed, $description, $price, $weight_kg, $image_path, $uploaded_by_id);

    if($stmt->execute()){
        
        $_SESSION['msg'] = "Pig added successfully!";
    } else {
        $_SESSION['msg'] = "Error adding pig: ".$stmt->error;
    }

    $stmt->close();
    header("Location: admin.php"); 
    exit;
}


if(isset($_POST['delete_pig'])){
    $pig_id = intval($_POST['pig_id']);
    
   
    $stmt = $conn->prepare("SELECT image_path FROM pigs WHERE id = ?");
    $stmt->bind_param("i", $pig_id);
    $stmt->execute();
    $result_img = $stmt->get_result();
    $row_img = $result_img->fetch_assoc();
    $image_path_to_delete = $row_img['image_path'] ?? '';
    $stmt->close();

    
    $stmt = $conn->prepare("DELETE FROM pigs WHERE id = ?");
    $stmt->bind_param("i", $pig_id);

    if($stmt->execute()){
       
        if($image_path_to_delete && file_exists($image_path_to_delete)){
            unlink($image_path_to_delete);
        }
        $_SESSION['msg'] = "Pig deleted successfully!";
    } else {
        $_SESSION['msg'] = "Error deleting pig: ".$stmt->error;
    }
    $stmt->close();
    header("Location: admin.php"); 
    exit;
}



if(isset($_POST['update_pig'])){
    $pig_id = intval($_POST['pig_id']);
    $pig_name = trim($_POST['pig_name_edit']);
    $breed = trim($_POST['breed_edit']);
    $description = trim($_POST['description_edit']);
    $price = floatval($_POST['price_edit']);
    $weight_kg = floatval($_POST['weight_kg_edit']);
    
    $image_path = ''; 

    
    if(isset($_FILES['image_edit']) && $_FILES['image_edit']['error'] == 0 && $_FILES['image_edit']['size'] > 0){
        $uploadDir = "uploads/";
        if(!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

        $fileExt = pathinfo($_FILES['image_edit']['name'], PATHINFO_EXTENSION);
        $fileName = uniqid('pig_').'.'.$fileExt;
        $targetFile = $uploadDir . $fileName;

        if(move_uploaded_file($_FILES['image_edit']['tmp_name'], $targetFile)){
            $image_path = $targetFile;
            
            
            $stmt_old_img = $conn->prepare("SELECT image_path FROM pigs WHERE id = ?");
            $stmt_old_img->bind_param("i", $pig_id);
            $stmt_old_img->execute();
            $result_old_img = $stmt_old_img->get_result();
            $row_old_img = $result_old_img->fetch_assoc();
            $old_image_path = $row_old_img['image_path'] ?? '';
            $stmt_old_img->close();

            
            if($old_image_path && file_exists($old_image_path)){
                unlink($old_image_path);
            }
        }
    }

    if ($image_path) {
       
        $stmt = $conn->prepare("UPDATE pigs SET pig_name=?, breed=?, description=?, price=?, weight_kg=?, image_path=? WHERE id=?");
        $stmt->bind_param("sssddsi", $pig_name, $breed, $description, $price, $weight_kg, $image_path, $pig_id);
    } else {
       
        $stmt = $conn->prepare("UPDATE pigs SET pig_name=?, breed=?, description=?, price=?, weight_kg=? WHERE id=?");
        $stmt->bind_param("ssddsi", $pig_name, $breed, $description, $price, $weight_kg, $pig_id);
    }

    if($stmt->execute()){
        $_SESSION['msg'] = "Pig updated successfully!";
    } else {
        $_SESSION['msg'] = "Error updating pig: ".$stmt->error;
    }

    $stmt->close();
    header("Location: admin.php"); 
    exit;
}



$msg = $_SESSION['msg'] ?? '';
unset($_SESSION['msg']);



$result = $conn->query("SELECT * FROM pigs ORDER BY id DESC"); 

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - EPIGTRADE</title>
    <!-- Include Tailwind for utility classes alongside Bootstrap (optional but good practice) -->
    <script src="https://cdn.tailwindcss.com"></script> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
       
        :root {
           
            --dark-bg: #F5F5DC; 
           
            --light-text: #4C3C30; 
            --form-bg: #FFFFFF;
            --primary-color: #895129; 
            --logo-color: #A0988F;
            --success-color: #466746;
            --warn-color: #A0814F;
        }

        
        body {
            background-color: var(--dark-bg) !important;
            color: var(--light-text) !important;
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }

       
        .container, h1, h2, h3, h4, h5, h6, p, label, span, .card-title, .card-text {
            color: var(--light-text) !important;
        }

       
        h1 {
            color: var(--primary-color) !important;
            font-weight: 800 !important;
        }

       
        .card, .bg-secondary {
            background-color: var(--form-bg) !important; 
            border: 1px solid var(--logo-color) !important;
            padding: 1.5rem !important; 
            border-radius: 1rem !important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1) !important; 
        }
        
       
        .modal-content.card {
            padding: 0 !important; 
        }
        .modal-header, .modal-footer {
            border-color: var(--logo-color) !important;
        }
        .modal-header .btn-close {
            filter: none;
            opacity: 0.8;
        }
        .modal-header .btn-close:hover {
            opacity: 1;
        }

       
        .btn-primary, .btn-danger {
            background-color: var(--primary-color) !important;
            border: 1px solid var(--primary-color) !important;
            color: white !important;
            font-weight: bold !important;
            padding: 0.75rem 1.5rem !important;
            border-radius: 0.5rem !important;
            transition: background-color 0.2s, transform 0.1s !important;
            line-height: normal !important;
        }
       
        .btn-sm {
            padding: 0.5rem 1rem !important;
            line-height: 1 !important;
        }
        
        .btn-primary:hover, .btn-danger:hover {
            background-color: #754522 !important; 
            border-color: #754522 !important;
            transform: translateY(-1px) !important;
        }
        .btn-primary:active, .btn-danger:active {
            transform: translateY(0) !important;
        }
        
       
        .btn-secondary {
            background-color: var(--logo-color) !important;
            border: 1px solid var(--logo-color) !important;
            color: var(--light-text) !important;
            font-weight: bold !important;
            padding: 0.75rem 1.5rem !important;
            border-radius: 0.5rem !important;
            transition: background-color 0.2s, transform 0.1s !important;
            line-height: normal !important;
        }
        .btn-secondary:hover {
            background-color: #908479 !important; 
            border-color: #908479 !important;
            transform: translateY(-1px) !important;
            color: white !important;
        }

       
        .form-control {
            background-color: var(--form-bg) !important; 
            border: 1px solid var(--logo-color) !important; 
            color: var(--light-text) !important; 
            padding: 0.5rem !important;
            border-radius: 0.375rem !important;
            width: 100% !important;
            opacity: 1; 
        }
       
        .form-control:focus {
            outline: none !important;
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 0.25rem rgba(137, 81, 41, 0.5) !important;
            background-color: var(--form-bg) !important;
        }

       
        .alert-info {
            background-color: var(--logo-color) !important; 
            border-color: var(--primary-color) !important; 
            color: white !important; 
        }
        
       
        .card-img-top {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-top-left-radius: calc(1rem - 1px);
            border-top-right-radius: calc(1rem - 1px);
        }
        
       
        .placeholder-image {
             background-color: var(--logo-color);
             color: white; 
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Admin Dashboard</h1>
        <a href="?logout=true" class="btn btn-danger">Logout</a>
    </div>

    
    <?php if(!empty($msg)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

   
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Add New Pig</h5>
            <form method="POST" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Pig Name</label>
                        <input type="text" name="pig_name" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Breed</label>
                        <input type="text" name="breed" class="form-control" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Price (PHP)</label>
                        <input type="number" step="0.01" name="price" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Weight (kg)</label>
                        <input type="number" step="0.01" name="weight_kg" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label>Image</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <button type="submit" name="add_pig" class="btn btn-primary w-full">Add Pig</button>
            </form>
        </div>
    </div>

    
    <h3 class="mb-3">Pig Inventory (<?= $result->num_rows ?> Items)</h3>
    <?php if ($result->num_rows > 0): ?>
    <div class="row">
        <?php while($row = $result->fetch_assoc()): ?>
            <div class="col-md-4 mb-4">
                <div class="card p-0 h-100 d-flex flex-column">
                    
                    <?php if($row['image_path'] && file_exists($row['image_path'])): ?>
                        <img src="<?= htmlspecialchars($row['image_path']) ?>" class="card-img-top" alt="Pig Image" onerror="this.onerror=null;this.src='https://placehold.co/400x200/A0988F/FFFFFF?text=No+Image';">
                    <?php else: ?>
                        <div class="placeholder-image d-flex align-items-center justify-content-center text-center w-100" style="height: 200px; border-top-left-radius: calc(1rem - 1px); border-top-right-radius: calc(1rem - 1px); color: white !important;">
                            <span class="fs-4">No Image Available</span>
                        </div>
                    <?php endif; ?>
                    
                    <div class="card-body flex-grow-1">
                        <h5 class="card-title"><?= htmlspecialchars($row['pig_name']) ?> <span class="badge text-bg-secondary float-end">ID: <?= $row['id'] ?></span></h5>
                        <p class="card-text mb-1"><strong>Breed:</strong> <?= htmlspecialchars($row['breed']) ?></p>
                        <p class="card-text mb-1"><strong>Price:</strong> <span class="text-green-400 fw-bold">₱<?= number_format($row['price'], 2) ?></span></p>
                        <p class="card-text mb-1"><strong>Weight:</strong> <?= number_format($row['weight_kg'], 2) ?> kg</p>
                        <p class="card-text text-muted mt-2 text-truncate" title="<?= htmlspecialchars($row['description']) ?>">
                            <small>Desc: <?= htmlspecialchars($row['description']) ?></small>
                        </p>
                    </div>
                    
                    <div class="card-footer bg-white d-flex justify-content-between border-top">
                       
                        <button class="btn btn-primary btn-sm edit-btn flex-fill me-2"
                                data-bs-toggle="modal" 
                                data-bs-target="#editPigModal"
                                data-id="<?= $row['id'] ?>"
                                data-name="<?= htmlspecialchars($row['pig_name']) ?>"
                                data-breed="<?= htmlspecialchars($row['breed']) ?>"
                                data-desc="<?= htmlspecialchars($row['description']) ?>"
                                data-price="<?= htmlspecialchars($row['price']) ?>"
                                data-weight="<?= htmlspecialchars($row['weight_kg']) ?>">
                            Edit Price/Details
                        </button>
                       
                        <form method="POST" onsubmit="return confirm('Are you sure you want to permanently delete \'<?= htmlspecialchars($row['pig_name']) ?>\'? This action cannot be undone.');">
                            <input type="hidden" name="pig_id" value="<?= $row['id'] ?>">
                            <button type="submit" name="delete_pig" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
    <?php else: ?>
        <div class="alert alert-info text-center" style="background-color: #e0e0e0 !important; color: var(--light-text) !important;">
            The pig inventory is currently empty. Please use the form above to add new pigs.
        </div>
    <?php endif; ?>
</div>


<div class="modal fade" id="editPigModal" tabindex="-1" aria-labelledby="editPigModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
       
        <div class="modal-content card"> 
            <div class="modal-header border-b">
                <h5 class="modal-title" id="editPigModalLabel">Edit Pig Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="pig_id" id="edit_pig_id">
                    <input type="hidden" name="update_pig" value="1">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="pig_name_edit" class="form-label">Pig Name</label>
                            <input type="text" name="pig_name_edit" id="pig_name_edit" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="breed_edit" class="form-label">Breed</label>
                            <input type="text" name="breed_edit" id="breed_edit" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price_edit" class="form-label">Price (PHP)</label>
                            <input type="number" step="0.01" name="price_edit" id="price_edit" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="weight_kg_edit" class="form-label">Weight (kg)</label>
                            <input type="number" step="0.01" name="weight_kg_edit" id="weight_kg_edit" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description_edit" class="form-label">Description</label>
                        <textarea name="description_edit" id="description_edit" class="form-control" rows="3"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="image_edit" class="form-label">Change Image (Optional)</label>
                        <input type="file" name="image_edit" id="image_edit" class="form-control">
                        <small class="text-muted" style="color: var(--light-text) !important; opacity: 0.8;">Leave blank to keep current image. Uploading a new image will replace the old one.</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const editModal = document.getElementById('editPigModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            
            const button = event.relatedTarget;
            const pigId = button.getAttribute('data-id');
            const pigName = button.getAttribute('data-name');
            const breed = button.getAttribute('data-breed');
            const desc = button.getAttribute('data-desc');
            const price = button.getAttribute('data-price');
            const weight = button.getAttribute('data-weight');

            
            document.getElementById('edit_pig_id').value = pigId;
            document.getElementById('pig_name_edit').value = pigName;
            document.getElementById('breed_edit').value = breed;
            document.getElementById('description_edit').value = desc;
            document.getElementById('price_edit').value = parseFloat(price).toFixed(2);
            document.getElementById('weight_kg_edit').value = parseFloat(weight).toFixed(2);
            
          
            document.getElementById('image_edit').value = ''; 
        });
    });
</script>
</body>
</html>