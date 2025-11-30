
<?php
session_start();

if(isset($_SESSION['id'])) {
    $dashboard = ($_SESSION['role'] == 'admin') ? 'admin_dashboard.php' : 'buyer_dashboard.php';
    header("Location: {$dashboard}");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ePigTrade</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    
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
            font-family: 'Inter',; 
            background: var(--dark-bg);
            color: var(--light-text);
            scroll-behavior: smooth;
            overflow-x:;
        }
        
       
        h1, h2, h3, h4, h5, h6, p, .nav-link, .modal-title {
            color: var(--light-text) !important;
        }

      
        .navbar {
            background-color: var(--secondary-color) !important; 
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.1); 
            transition: background-color 0.5s;
        }
        .navbar-brand {
            color: var(--primary-color) !important; 
            font-weight: 700;
            font-size: 1.5rem;
        }
        .nav-link {
            color: var(--light-text) !important;
            margin-right: 10px;
            padding: 10px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }
        .nav-link:hover {
            background-color: rgba(137, 81, 41, 0.1); 
            color: var(--primary-color) !important;
        }

        
        .right-nav-controls {
            display: flex;
            align-items: center;
        }
        .search-box {
            position: relative;
        }
        .search-box input {
            background-color: white; 
            border: 1px solid #D1D5DB; 
            color: var(--light-text);
            padding: 8px 30px 8px 15px;
            border-radius: 20px;
            width: 180px;
        }
        .search-box i {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--light-text);
        }
        .btn-login {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white !important; 
            font-weight: 600;
            padding: 8px 20px;
            border-radius: 20px;
            margin-left: 15px;
            transition: 0.3s;
        }
        .btn-login:hover {
            background-color: #754522; 
            box-shadow: 0 0 15px rgba(137, 81, 41, 0.5);
        }

       
        .hero {
            background: radial-gradient(circle at 50% 50%, rgba(137, 81, 41, 0.1) 0%, var(--dark-bg) 100%);
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            overflow: hidden;
            padding-top: 80px;
        }

       
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 200%;
            height: 200%;
            background: radial-gradient(ellipse at 50% 50%, rgba(137, 81, 41, 0.05) 0%, transparent 70%);
            opacity: 0.5;
            animation: background-move 60s linear infinite;
        }
        @keyframes background-move {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-50%, -50%); }
        }

        .hero-content {
            z-index: 10;
        }
        .hero-content h1 {
            font-size: 7rem; 
            font-weight: 900;
            line-height: 1; 
            color: var(--light-text) !important;
            margin-bottom: 20px;
        }
        .hero-content p {
            font-size: 1.25rem;
            color: var(--light-text) !important;
            margin-bottom: 40px;
            max-width: 90%; 
        }

        .btn-buy-now {
            background-color: var(--primary-color);
            border: none;
            color: white !important;
            padding: 15px 35px;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
        }
        .btn-buy-now:hover {
            background-color: #754522; 
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(137, 81, 41, 0.5);
        }

        
        .modal-content {
            background-color: var(--form-bg);
            color: var(--light-text);
            border: 1px solid rgba(137, 81, 41, 0.3);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1); 
            animation: modal-fade-in 0.5s ease-out;
        }
        @keyframes modal-fade-in {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .modal-header {
            border-bottom: 1px solid rgba(137, 81, 41, 0.3);
        }
        .modal-title {
            color: var(--primary-color) !important;
            font-weight: 700;
        }
        .btn-close {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%23292524'%3e%3cpath d='M.293.293a1 1 0 0 1 1.414 0L8 6.586 14.293.293a1 1 1 1 1.414 1.414L9.414 8l6.293 6.293a1 1 0 0 1-1.414 1.414L8 9.414l-6.293 6.293a1 1 0 0 1-1.414-1.414L6.586 8 .293 1.707a1 1 0 0 1 0-1.414z'/%3e%3c/svg%3e");
            opacity: 1; 
        }

        
        .form-control {
            background-color: white;
            border: 1px solid #D1D5DB; 
            color: var(--light-text);
            transition: 0.3s;
            border-radius: 8px; 
        }
        .form-control:focus {
            background-color: white;
            box-shadow: 0 0 0 0.25rem rgba(137, 81, 41, 0.4);
            border-color: var(--primary-color);
            color: var(--light-text);
        }
        .form-control::placeholder {
            color: #9CA3AF;
        }

        
        .btn-form-submit {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 600;
            transition: 0.3s;
            border-radius: 8px;
            color: white !important; 
        }
        .btn-form-submit:hover {
            background-color: #754522;
            border-color: #754522;
            transform: translateY(-2px);
        }
        .text-link {
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.3s;
        }
        .text-link:hover {
            color: var(--logo-color);
        }

        
        .modal-alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
            font-weight: 600;
        }
        .alert-success-custom {
            background-color: rgba(255, 235, 59, 0.2); 
            color: #C5A400; 
            border: 1px solid #C5A400;
        }
        .alert-danger-custom {
            background-color: rgba(255, 0, 0, 0.1);
            color: #CC0000;
            border: 1px solid #CC0000;
        }

        .pig-illustration {
            position: relative;
            z-index: 5;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .monitor-placeholder {
            width: 450px; 
            height: 350px; 
            background: var(--secondary-color); 
            border: 3px solid var(--logo-color); 
            border-radius: 15px;
            box-shadow: 0 0 50px rgba(137, 81, 41, 0.2), inset 0 0 20px rgba(188, 170, 164, 0.1);
            position: relative;
            padding: 60px 20px 20px 20px; 
            display: flex;
            flex-wrap: wrap;
            justify-content: center; 
            align-items: center;
            overflow: visible; 
            transform: translateX(50px) rotate(-3deg); 
        }
        .pig-item-icon {
            width: 100px;
            height: 100px;
            background-color: white; 
            border-radius: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--light-text);
            border: 2px solid var(--primary-color);
            transition: transform 0.3s;
            cursor: pointer;
            margin: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .pig-item-icon i, .pig-item-icon span {
            color: var(--primary-color) !important;
        }
        .pig-item-icon:hover {
            transform: scale(1.1) rotate(0deg);
            background-color: rgba(137, 81, 41, 0.1);
        }
        .pig-item-icon i {
            font-size: 2rem;
            margin-bottom: 5px;
        }

        
        .floating-element {
            position: absolute;
            width: 60px;
            height: 60px;
            background: var(--primary-color); 
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white; 
            box-shadow: 0 0 20px rgba(137, 81, 41, 0.5);
            animation: float 5s ease-in-out infinite alternate;
            z-index: 1; 
        }
        #float-percent { top: 150px; left: -40px; transform: rotate(-15deg); animation-delay: 0s; }
        #float-pig { top: 30px; right: -40px; animation-delay: 2s; }
        #float-cart { bottom: 50px; right: 80px; transform: rotate(10deg); animation-delay: 4s; }

        @keyframes float {
            0% { transform: translateY(0) scale(1); }
            100% { transform: translateY(-15px) scale(1.05); }
        }

        .receipt-placeholder {
            position: absolute;
            right: -100px; 
            bottom: 50px; 
            width: 250px;
            height: 350px;
            background: white;
            color: #333;
            padding: 20px;
            border-radius: 5px;
            box-shadow: -10px 10px 30px rgba(0, 0, 0, 0.2);
            transform: rotate(5deg) scale(0.85);
            opacity: 1;
            border-bottom-left-radius: 50px;
            z-index: 20;
        }
        .receipt-line {
            width: 80%;
            height: 8px;
            background: var(--logo-color);
            margin-bottom: 10px;
            border-radius: 2px;
        }
        .receipt-line.long { width: 95%; }
        .receipt-line.short { width: 50%; }


       
        .section { padding: 80px 0; color: var(--light-text); }
        .section h2 { color: var(--primary-color) !important; font-weight: 700; }
        .card-feature { 
            background: var(--secondary-color); 
            border: 1px solid rgba(137, 81, 41, 0.3); 
            color: var(--light-text); 
            border-radius: 10px; 
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        .card-feature:hover { 
            box-shadow: 0 10px 30px rgba(137, 81, 41, 0.3); 
            transform: translateY(-5px); 
            transition: 0.3s; 
        }
        
        .card-feature p {
            color: var(--light-text) !important; 
        }

        .footer { 
            background: white; 
            color: var(--light-text); 
            border-top: 1px solid rgba(137, 81, 41, 0.1); 
            padding: 20px 0;
            text-align: center;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top navbar-dark py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">
            <span style="color:var(--logo-color);">EPIGTRADE</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-controls="navMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
                <li class="nav-item"><a class="nav-link" href="#categories">Features</a></li>
            </ul>
            
            <div class="right-nav-controls">
                <div class="search-box me-3 d-none d-md-block"> <input type="text" placeholder="Search Pig ID, Breed..." class="form-control">
                    <i class="fas fa-search"></i>
                </div>
                <button class="btn btn-login" data-bs-toggle="modal" data-bs-target="#authModal">
                    <i class="fas fa-user me-2"></i>Login / Register
                </button>
            </div>
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <h1>
                    EPIGTRADE
                </h1>
                <p>
                    To help R&J Hog Traders record all their business transactions, manage pig inventory, monitor suppliers and buyers, and automatically generate reports.
                </p>
                <button class="btn btn-buy-now" data-bs-toggle="modal" data-bs-target="#authModal">
                    BUY NOW <i class="fas fa-arrow-right"></i>
                </button>
            </div>
            <div class="col-lg-6 pig-illustration d-none d-lg-flex">
                <div class="monitor-placeholder">
                    <p class="text-center fw-bold text-uppercase position-absolute top-0 start-50 translate-middle-x mt-3" style="color:var(--logo-color); font-size: 1.1rem; letter-spacing: 2px; transform: rotate(3deg);">EPIGTRADE DASHBOARD</p>
                    
                    <div class="floating-element" id="float-percent"><i class="fas fa-percent"></i></div>
                    <div class="floating-element" id="float-pig" style="right: -40px; top: 30px;"><i class="fas fa-bullhorn"></i></div>
                    <div class="floating-element" id="float-cart" style="bottom: 50px; right: 80px; transform: rotate(10deg);"><i class="fas fa-chart-bar"></i></div>
                    
                    <div class="pig-item-icon"> <i class="fas fa-piggy-bank fa-2x" style="color: var(--logo-color);"></i> <small>Pigs</small> </div>
                    <div class="pig-item-icon"> <i class="fas fa-shopping-cart fa-2x" style="color: var(--primary-color);"></i> <small>Cart</small> </div>
                    <div class="pig-item-icon"> <i class="fas fa-chart-line fa-2x" style="color: orange;"></i> <small>Reports</small> </div>
                    
                    <div class="receipt-placeholder">
                        <p class="text-center fw-bold mb-3" style="font-size: 0.9rem; color: #333;">EPIGTRADE RECEIPT</p>
                        <div class="receipt-line long" style="background: var(--primary-color);"></div>
                        <div class="receipt-line short"></div>
                        <div class="receipt-line long"></div>
                        <div class="receipt-line long"></div>
                        <p class="text-end fw-bold mt-4" style="font-size: 1rem; color: #333;">TOTAL: PXX,XXX</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

---

<section id="about" class="section">
    <div class="container">
        <h2 class="text-center mb-5">About EPIGTRADE</h2>
        <div class="row">
            <div class="col-lg-6 mb-4 mb-lg-0"> 
                <h5 style="color:var(--logo-color);"><i class="fas fa-info-circle me-2"></i> Project Overview</h5> 
                <p class="lead">Our system, **ePigTrade**, digitizes the entire operation for R&J Hog Traders. It solves problems with **lost records, slow transactions, and hard-to-track income** by providing a centralized platform to manage transactions and inventory effectively.</p> 
            </div> 
            <div class="col-lg-6"> 
                <h5 style="color:var(--logo-color);"><i class="fas fa-building me-2"></i> Company Background</h5> 
                <ul class="list-unstyled"> 
                    <li><strong style="color:var(--primary-color);">Company Name:</strong> R&J Hog Traders</li> 
                    <li><strong style="color:var(--primary-color);">Location:</strong> Poblacion, Bansalan, Davao del Sur</li> 
                    <li><strong style="color:var(--primary-color);">Owners:</strong> Mr. Ronel & Mrs. Jasmine Dela Cruz</li> 
                    <li><strong style="color:var(--primary-color);">Operations:</strong> Manage 60–100 pigs and 15–20 sales per week.</li> 
                </ul> 
            </div> 
        </div> 
        <p class="text-center mt-5"><button class="btn btn-buy-now btn-sm" data-bs-toggle="modal" data-bs-target="#authModal">Get Started Now</button></p>
    </div>
</section>

---

<section id="categories" class="section">
    <div class="container">
        <h2 class="text-center mb-5">Core System Features</h2>
        <div class="row text-center">
            <div class="col-md-4 mb-4">
                <div class="card card-feature p-4 shadow h-100">
                    <i class="fa-solid fa-database fa-3x mb-3" style="color:var(--primary-color);"></i>
                    <h5 class="fw-bold">Real-Time Pig Inventory</h5>
                    <p class="text-light">Add, view, and update pig details (age, weight, breed, health) instantly with unique ID tracking.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card card-feature p-4 shadow h-100">
                    <i class="fa-solid fa-exchange-alt fa-3x mb-3" style="color:var(--logo-color);"></i>
                    <h5 class="fw-bold">Automated Transactions</h5>
                    <p class="text-light">Record buy and sell transactions, generating automatic price calculations and digital receipts for buyers and suppliers.</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card card-feature p-4 shadow h-100">
                    <i class="fa-solid fa-chart-line fa-3x mb-3" style="color:orange;"></i>
                    <h5 class="fw-bold">Financial Reporting</h5>
                    <p class="text-light">Automatically generate precise daily, weekly, or monthly sales and profit reports to monitor business health.</p>
                </div>
            </div>
        </div>
    </div>
</section>

---

<footer class="footer">
    <div class="container">
        <p class="mb-0 small">&copy;EPIGTRADE AT YOU SEVICE
        </p>
    </div>
</footer>


<div class="modal fade" id="authModal" tabindex="-1" aria-labelledby="authModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="authModalLabel">EPIGTRADE ACCESS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="message-container"></div>
                
                <form id="loginForm" class="form-transition">
                    <input type="hidden" name="action" value="login">
                    <h4 class="text-center mb-4" style="color: var(--primary-color);">Buyer / Admin Login</h4>
                    
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">Email Address</label>
                        <input type="email" name="email" id="loginEmail" placeholder="Enter your email" class="form-control" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="loginPassword" class="form-label">Password</label>
                        <input type="password" name="password" id="loginPassword" placeholder="Enter your password" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-form-submit w-100">
                        <i class="fas fa-sign-in-alt me-2"></i> Log In
                    </button>
                    
                    <p class="mt-3 text-center">
                        Don't have an account? 
                        <a href="#" class="text-link" id="showRegister">Register as Buyer</a>
                    </p>
                </form>

                <form id="registerForm" class="form-transition d-none">
                    <input type="hidden" name="action" value="register">
                    <h4 class="text-center mb-4" style="color: var(--logo-color);">Buyer Registration</h4>
                    
                    <div class="mb-3">
                        <label for="regEmail" class="form-label">Email Address</label>
                        <input type="email" name="email" id="regEmail" placeholder="Enter your email" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="regFullname" class="form-label">Full Name</label>
                        <input type="text" name="fullname" id="regFullname" placeholder="Your full name" class="form-control" required>
                    </div>
                    
                    <div class="mb-4">
                        <label for="regPassword" class="form-label">Password</label>
                        <input type="password" name="password" id="regPassword" placeholder="Choose a secure password" class="form-control" required>
                    </div>
                    
                    <button type="submit" class="btn btn-form-submit w-100">
                        <i class="fas fa-user-plus me-2"></i> Register Account
                    </button>
                    
                    <p class="mt-3 text-center">
                        Already have an account? 
                        <a href="#" class="text-link" id="showLogin">Log In here</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const loginForm = document.getElementById('loginForm');
        const registerForm = document.getElementById('registerForm');
        const showRegisterLink = document.getElementById('showRegister');
        const showLoginLink = document.getElementById('showLogin');
        const messageContainer = document.getElementById('message-container');

      
        function switchForm(showId, hideId) {
            const showForm = document.getElementById(showId);
            const hideForm = document.getElementById(hideId);

            
            hideForm.classList.add('d-none');
            messageContainer.innerHTML = '';
            
            
            showForm.classList.remove('form-transition'); 
            void showForm.offsetWidth; // Force reflow
            showForm.classList.add('form-transition');
            showForm.classList.remove('d-none');
        }

        showRegisterLink.addEventListener('click', (e) => {
            e.preventDefault();
            switchForm('registerForm', 'loginForm');
        });

        showLoginLink.addEventListener('click', (e) => {
            e.preventDefault();
            switchForm('loginForm', 'registerForm');
        });

        
        async function handleFormSubmission(event) {
            event.preventDefault();
            const form = event.target;
            const formData = new FormData(form);
            const submitButton = form.querySelector('button[type="submit"]');

           
            submitButton.disabled = true;
            const originalText = submitButton.innerHTML;
            submitButton.innerHTML = `<i class="fas fa-spinner fa-spin me-2"></i> Processing...`;

            try {
               
                const response = await fetch('auth_handler.php', {
                    method: 'POST',
                    body: formData
                });

                
                const contentType = response.headers.get("content-type");
                if (!contentType || !contentType.includes("application/json")) {
                    throw new Error("Received non-JSON response from server. Check auth_handler.php for PHP errors.");
                }

                const data = await response.json();

               
                messageContainer.innerHTML = `<div class="modal-alert ${data.success ? 'alert-success-custom':'alert-danger-custom'}">${data.message}</div>`;

                if(data.success){
                    form.reset();
                    const actionType = form.querySelector('input[name="action"]').value;
                    
                    if(actionType === 'login' && data.redirect){
                       
                        window.location.href = data.redirect;
                    } else if(actionType === 'register'){
                       
                        setTimeout(()=>{
                            switchForm('loginForm', 'registerForm');
                            messageContainer.innerHTML = ''; 
                        }, 1500); 
                    }
                }
            } catch(err){
                console.error('AJAX/Server Error:', err);
                messageContainer.innerHTML = `<div class="modal-alert alert-danger-custom">An unexpected error occurred. Please check console for details.</div>`;
            } finally {
               
                submitButton.disabled = false;
                submitButton.innerHTML = originalText;
            }
        }

       
        document.getElementById('loginForm').addEventListener('submit', handleFormSubmission);
        document.getElementById('registerForm').addEventListener('submit', handleFormSubmission);


       
        window.addEventListener('scroll', function(){
            const navbar = document.querySelector('.navbar');
            navbar.style.backgroundColor = window.scrollY > 50 ? 'rgba(16, 10, 32, 0.95)' : 'rgba(16, 10, 32, 0.7)';
        });
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
