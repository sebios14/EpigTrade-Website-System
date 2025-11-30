<?php
session_start();
if(!isset($_SESSION['id']) || $_SESSION['role'] !== 'buyer'){
    header("Location: index.php");
    exit;
}
require_once "connect.php"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Buyer Dashboard - EPIGTRADE</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
<style>

:root {
            --primary-color: #895129; 
            --secondary-color: #FFFFFF; 
            --dark-bg: #FBF8F4; 
            --light-text: #292524; 
            --logo-color: #BCAAA4;
            --form-bg: #FFFFFF; 
        }

      
        body {
            font-family: 'Inter', sans-serif; 
            background: var(--dark-bg);
            color: var(--light-text);
            scroll-behavior: smooth;
            overflow-x: hidden;
        }
        
        h1, h2, h3, h4, h5, h6, p, .nav-link, .card-text {
            color: var(--light-text) !important;
        }

       
        .alert-fixed {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1050;
            max-width: 400px;
        }


        
        #sidebar {
            background: var(--form-bg); 
            min-height: 100vh;
          
            border-right: 1px solid var(--logo-color); 
            padding: 20px;
        }
    
        #sidebar .logo-text {
            color: var(--primary-color) !important;
            font-weight: 800;
            font-size: 1.8rem;
            margin-bottom: 20px;
            text-align: center;
        }
        
        
        #sidebar .nav-link {
            color: var(--light-text) !important;
            margin-bottom: 5px;
            border-radius: 8px; 
            transition: 0.3s;
            padding: 10px 15px;
            font-weight: 500;
        }
        
        #sidebar .nav-link:hover, .nav-link.active {
            background: var(--primary-color); 
            color: white !important;
        }
        
        
        .card-pig {
            background: var(--form-bg); 
            border: 1px solid var(--logo-color);
            border-radius: 10px;
            transition: 0.3s;
        }
       
        .card-pig:hover {
            box-shadow: 0 5px 20px rgba(137, 81, 41, 0.2); 
            transform: translateY(-3px);
        }

       
        .card-pig img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
            transition: 0.3s;
        }

       
        .card-pig .card-title {
            color: var(--primary-color) !important; 
            font-weight: 700;
        }

        
        .card-pig p {
            color: var(--light-text) !important;
        }

        
        #main-content {
            padding: 30px;
        }
        
       
        .btn-action {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white !important;
            font-weight: 600;
            transition: 0.3s;
            border-radius: 5px;
        }
        .btn-action:hover {
            background-color: #754522;
            border-color: #754522;
        }


       
        .alert-success-custom {
           
            background-color: #D4EDDA; 
            color: #155724; 
            border-color: #C3E6CB;
        }
        .alert-danger-custom {
           
            background-color: #F8D7DA;
            color: #721C24;
            border-color: #F5C6CB;
        }
    </style>
</head>
<body>

<div class="d-flex">
   
    <nav id="sidebar" class="p-3">
        <h4 class="text-center mb-4" style="color: var(--logo-color);">EPIGTRADE</h4>
        <ul class="nav flex-column">
            <li class="nav-item mb-2">
             
                <a href="#" class="nav-link active" id="nav-inventory"><i class="fas fa-piggy-bank me-2"></i>Inventory</a>
            </li>
            <li class="nav-item mb-2">
                
                <a href="cart.php?tab=cart" class="nav-link" id="nav-cart"><i class="fas fa-shopping-cart me-2"></i>Cart & Checkout</a>
            </li>
            <li class="nav-item mb-2">
                
                <a href="cart.php?tab=history" class="nav-link" id="nav-reports"><i class="fas fa-chart-line me-2"></i>Order History</a>
            </li>
            
            <li class="nav-item mt-4">
                <a href="logout.php" class="nav-link text-danger"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
            </li>
        </ul>
    </nav>

   
    <div class="flex-grow-1 p-4" id="dashboard-content">
        <h3>Welcome, <?= htmlspecialchars($_SESSION['fullname']); ?></h3>
        <p>Explore the latest pigs in our inventory!</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const content = document.getElementById('dashboard-content');
    const navInventory = document.getElementById('nav-inventory');

    
    const showMessage = (message, type = 'success') => {
        const messageBox = document.createElement('div');
        messageBox.className = `alert alert-fixed alert-dismissible fade show shadow-lg alert-${type === 'success' ? 'success-custom' : 'danger-custom'}`;
        messageBox.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        document.body.appendChild(messageBox);
        
       
        setTimeout(() => {
            if(messageBox) messageBox.classList.remove('show');
            setTimeout(() => messageBox.remove(), 500);
        }, 5000);
    };


   
    const loadInventory = async () => {
        content.innerHTML = '<h4>Loading Inventory...</h4><div class="text-center mt-5"><i class="fas fa-spinner fa-spin fa-2x"></i></div>';
        
        
        document.querySelectorAll('#sidebar .nav-link').forEach(link => link.classList.remove('active'));
        navInventory.classList.add('active');

        try {
            const res = await fetch('buyer_dashboard_ajax.php?action=inventory');
            const data = await res.json();

            let html = '<h4>Inventory</h4><div class="row mt-3">';
            if(data.length === 0){
                html += '<p class="mt-4">No pigs available at the moment. Check back later!</p>';
            } else {
                data.forEach(pig => {
                    html += `
                    <div class="col-sm-6 col-md-4 col-lg-3 mb-4 d-flex"> 
                        <div class="card card-pig p-3 w-100 d-flex flex-column">
                            <div style="height:200px; overflow:hidden;">
                                <img src="${pig.image}" class="card-img-top" alt="${pig.name}" onerror="this.onerror=null;this.src='https://placehold.co/400x200/6a0dad/e0e0e0?text=${pig.name}+Image'">
                            </div>
                            <div class="flex-grow-1 text-center"> 
                                <h5 class="card-title mt-2 mb-1">${pig.name}</h5>
                                <p class="mb-2 text-sm text-muted">ID: ${pig.id}</p>
                                <p class="text-lg fw-bold mb-3" style="color: var(--primary-color);">₱${parseFloat(pig.price).toLocaleString('en-US', { minimumFractionDigits: 2 })}</p>
                                <p class="text-sm">Breed: ${pig.breed}<br>Weight: ${pig.weight}kg</p>
                            </div>
                            <button class="btn btn-primary w-100 add-cart mt-auto" style="background-color: var(--primary-color); border-color: var(--primary-color);" data-id="${pig.id}"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                        </div>
                    </div>`;
                });
            }
            html += '</div>';
            content.innerHTML = html;

           
            document.querySelectorAll('.add-cart').forEach(btn => {
                btn.addEventListener('click', async () => {
                    const pigId = btn.dataset.id;
                    btn.disabled = true;
                    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Adding...';
                    
                    try {
                        const res = await fetch('buyer_dashboard_ajax.php?action=add_to_cart', {
                            method:'POST',
                            headers: {'Content-Type':'application/x-www-form-urlencoded'},
                            body:`pig_id=${pigId}`
                        });
                        const result = await res.json();
                        
                        if (result.success) {
                            showMessage(result.message, 'success');
                        } else {
                            showMessage(result.message, 'danger');
                        }
                    } catch (err) {
                         showMessage('An error occurred during API call.', 'danger');
                         console.error('Add to cart error:', err);
                    } finally {
                        btn.disabled = false;
                        btn.innerHTML = '<i class="fas fa-cart-plus me-2"></i>Add to Cart';
                    }
                });
            });

        } catch(err){
            content.innerHTML = '<p class="text-danger mt-4">Failed to load inventory. Please check the network connection or PHP configuration.</p>';
            console.error(err);
        }
    };

    navInventory.addEventListener('click', (e) => {
        e.preventDefault();
        loadInventory();
    });
    
    
    loadInventory();
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>