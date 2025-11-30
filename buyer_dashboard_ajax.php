<?php

session_start();
header('Content-Type: application/json');


require_once "connect.php"; 


if(!isset($_SESSION['id']) || $_SESSION['role'] !== 'buyer'){
    echo json_encode(["success" => false, "message" => "Unauthorized access."]);
    exit;
}

if (!isset($conn) || $conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection error."]);
    exit;
}

$action = $_REQUEST['action'] ?? ''; 
$userId = $_SESSION['id'];



if ($action === 'place_order') {
    $conn->begin_transaction();
}

try {
    switch ($action) {
        
        
        case 'inventory':
            $products = [];
            $res = $conn->query("SELECT id, pig_name, breed, weight_kg, price, image_path FROM products ORDER BY id DESC");
            if ($res) {
                while($row = $res->fetch_assoc()){
                    $products[] = [
                        'id' => $row['id'],
                        'name' => htmlspecialchars($row['pig_name']),
                        'breed' => htmlspecialchars($row['breed']),
                        'weight' => floatval($row['weight_kg']),
                        'price' => floatval($row['price']),
                        'image' => (file_exists($row['image_path'] ?? '') && !empty($row['image_path'])) 
                                   ? $row['image_path'] 
                                   : 'https://placehold.co/400x300/e8d8c2/4a4a4a?text=Pig+Image'
                    ];
                }
            }
            echo json_encode($products);
            break;

       
        case 'add_to_cart':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['pig_id'])) {
                echo json_encode(["success" => false, "message" => "Invalid request."]);
                break;
            }
            $pig_id = intval($_POST['pig_id']);

            $stmt = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id=? AND product_id=?");
            $stmt->bind_param("ii", $userId, $pig_id);
            $stmt->execute();
            $res = $stmt->get_result();
            
            if($res->num_rows > 0){
                $row = $res->fetch_assoc();
                $new_qty = $row['quantity'] + 1;
                $stmt->close(); 
                $upd = $conn->prepare("UPDATE cart SET quantity=?, updated_at=NOW() WHERE id=?");
                $upd->bind_param("ii", $new_qty, $row['id']);
                $upd->execute();
                echo json_encode(['success' => true, 'message' => 'Quantity updated!']);
            } else {
                $stmt->close();
                $ins = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity, created_at, updated_at) VALUES (?, ?, 1, NOW(), NOW())");
                $ins->bind_param("ii", $userId, $pig_id);
                $ins->execute();
                echo json_encode(['success' => true, 'message' => 'Added to cart!']);
            }
            break;

       
        case 'cart':
            $items = [];
            $sql = "SELECT c.id as cart_id, c.product_id, p.pig_name as name, p.breed, p.price, c.quantity, p.image_path as image
                    FROM cart c 
                    JOIN products p ON c.product_id=p.id 
                    WHERE c.user_id=?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $res = $stmt->get_result();
            
            while($row = $res->fetch_assoc()){
                $row['price'] = floatval($row['price']);
                $row['quantity'] = intval($row['quantity']);
                $row['subtotal'] = $row['price'] * $row['quantity']; 
                $row['image'] = (file_exists($row['image'] ?? '') && !empty($row['image'])) ? $row['image'] : 'https://placehold.co/40x40/e8d8c2/4a4a4a?text=P';
                $items[] = $row;
            }
            echo json_encode($items);
            break;

        
        case 'remove_from_cart':
            $cart_id = intval($_POST['cart_id'] ?? 0);
            $stmt = $conn->prepare("DELETE FROM cart WHERE id=? AND user_id=?");
            $stmt->bind_param("ii", $cart_id, $userId);
            $stmt->execute();
            echo json_encode(['success'=>true,'message'=>'Item removed.']);
            break;

        
        case 'place_order':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode(["success" => false, "message" => "Invalid request method."]);
                break;
            }
            
           
            $customerName    = filter_input(INPUT_POST, 'customer_name', FILTER_SANITIZE_STRING);
            $contactNumber   = filter_input(INPUT_POST, 'contact_number', FILTER_SANITIZE_STRING);
            $deliveryOption  = filter_input(INPUT_POST, 'delivery_option', FILTER_SANITIZE_STRING); 
            $deliveryAddress = filter_input(INPUT_POST, 'delivery_address', FILTER_SANITIZE_STRING);
            $selectedCartIds = filter_input(INPUT_POST, 'selected_cart_items', FILTER_SANITIZE_STRING); 

            if (empty($customerName) || empty($contactNumber) || empty($selectedCartIds)) {
                echo json_encode(["success" => false, "message" => "Missing details."]);
                $conn->rollback();
                break;
            }

           
            $cartIdsArray = array_map('intval', explode(',', $selectedCartIds));
            $cleanCartIds = array_filter($cartIdsArray, fn($id) => $id > 0);
            if (empty($cleanCartIds)) {
                 echo json_encode(["success" => false, "message" => "No items selected."]);
                $conn->rollback();
                break;
            }
            $inClause = implode(',', $cleanCartIds);
            
            
            $items = [];
            $calculatedSubtotal = 0.00;
            
            $cartSql = "SELECT c.id as cart_id, c.product_id, p.pig_name, p.breed, p.price, c.quantity
                        FROM cart c 
                        JOIN products p ON c.product_id=p.id 
                        WHERE c.user_id = ? AND c.id IN ({$inClause})";
            
            $stmt = $conn->prepare($cartSql);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $res = $stmt->get_result();
            
            while($row = $res->fetch_assoc()){
                $row['price'] = floatval($row['price']); // Ensure it's a number
                $row['quantity'] = intval($row['quantity']);
                
                
                $calculatedSubtotal += ($row['price'] * $row['quantity']);
                $items[] = $row;
            }
            $stmt->close();
            
            if (empty($items)) {
                echo json_encode(["success" => false, "message" => "Cart is empty or items not found."]);
                $conn->rollback();
                break;
            }

            $shippingFee = ($deliveryOption === 'COD') ? 300.00 : 0.00;
            $finalTotal = $calculatedSubtotal + $shippingFee;
            $finalAddress = ($deliveryOption === 'COD') ? $deliveryAddress : 'STORE PICKUP';

            
            $status = 'Pending';
            $createdAt = date("Y-m-d H:i:s");

            $orderSql = "INSERT INTO orders (user_id, total, status, delivery_option, customer_name, contact_number, delivery_address, shipping_fee, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($orderSql);
            // d = double (for money)
            $stmt->bind_param("idssssssd", $userId, $finalTotal, $status, $deliveryOption, $customerName, $contactNumber, $finalAddress, $shippingFee, $createdAt);
            $stmt->execute();
            $orderId = $conn->insert_id;
            $stmt->close();

            
            $orderItemsSql = "INSERT INTO order_items (order_id, product_id, price_at_sale, quantity) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($orderItemsSql);
            
            foreach ($items as $item) {
                $stmt->bind_param("iidi", $orderId, $item['product_id'], $item['price'], $item['quantity']);
                $stmt->execute();
            }
            $stmt->close();

            
            $conn->query("DELETE FROM cart WHERE user_id=$userId AND id IN ($inClause)");

            $conn->commit();

            
            echo json_encode([
                "success" => true, 
                "message" => "Order #{$orderId} placed!", 
                "order_id" => $orderId, 
                "final_total" => $finalTotal, 
                "payment_method" => $deliveryOption 
            ]);
            break;
        
       
        case 'order_history': 
            $orders = [];
            $sql = "SELECT id as order_id, total as final_total, status, delivery_option as payment_method, created_at as order_date
                    FROM orders
                    WHERE user_id = ?
                    ORDER BY created_at DESC";
            
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $res = $stmt->get_result();

            while($row = $res->fetch_assoc()){
                $row['final_total'] = floatval($row['final_total']);
                $orders[] = $row;
            }
            
            echo json_encode($orders);
            break;
            
        default:
            echo json_encode(["success" => false, "message" => "Action not defined: " . $action]);
            break;
    }
} catch (Exception $e) {
    if ($action === 'place_order') {
        $conn->rollback();
    }
    echo json_encode(["success" => false, "message" => "Error: " . $e->getMessage()]);
}

if (isset($conn)) $conn->close();
?>