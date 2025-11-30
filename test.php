<?php

require 'db_connect.php';


$conn = connectDB();

$is_connected = ($conn !== null);


$status_class = $is_connected ? 'success' : 'failure';
$status_message = $is_connected ? 'Database connected successfully!' : 'Database connection failed!';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Connection Test</title>
    <style>
        body { 
            font-family: 'Arial', sans-serif; 
            background-color: #1a1030; 
            color: #e0e0e0; /* Light text */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container { 
            max-width: 600px; 
            padding: 40px; 
            border-radius: 15px; 
            background: #251640; 
            box-shadow: 0 0 20px rgba(255, 0, 255, 0.4);
            text-align: center;
        }
        h1 { 
            color: #00ffaa; /* Neon green logo color */
            border-bottom: 2px solid rgba(255, 0, 255, 0.5); 
            padding-bottom: 10px; 
            margin-bottom: 30px;
        }
        .success { 
            color: #00ffaa; 
            font-weight: bold; 
            font-size: 1.5em;
        }
        .failure { 
            color: #ff5555; 
            font-weight: bold; 
            font-size: 1.5em;
        }
        p { margin-bottom: 15px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>EPIGTRADE Database Test Result</h1>
        
        <p class="<?= $status_class ?>"><?= $status_message ?></p>
        
        <?php if (!$is_connected): ?>
            <p><strong>Error Details (from PHP log):</strong></p>
            <p style="color: #ff5555; background: #333; padding: 10px; border-radius: 5px;">
                <?php 
                
                echo $conn ? htmlspecialchars($conn->connect_error) : "Check the PHP error log for full details."; 
                ?>
            </p>
            <p><strong>Action Required:</strong></p>
            <ol style="text-align: left; display: inline-block;">
                <li>Ensure **XAMPP/WAMP (Apache and MySQL)** are running.</li>
                <li>Check the values of `DB_USERNAME` and `DB_PASSWORD` in **`db_connect.php`**.</li>
                <li>Confirm the database named **`epigtrade`** exists in phpMyAdmin.</li>
            </ol>
        <?php else: ?>
            <p>Connection successful to database: <strong><?= DB_NAME ?></strong>.</p>
            <p>You can now proceed to test the login and registration functionality via `index.php`.</p>
            <?php
           
            $conn->close();
            ?>
        <?php endif; ?>
    </div>
</body>
</html>