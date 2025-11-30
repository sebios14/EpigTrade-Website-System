<?php


if(isset($_GET['logout'])){
    session_destroy();
    header("Location: index.php"); 
    exit;
}

$initial_tab = isset($_GET['tab']) ? $_GET: 'cart';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EPIGTRADE Checkout</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        
        :root {
            --primary-color: #895129; 
            --secondary-color: #FFFFFF;
            --dark-bg: #FBF8F4; 
            --light-text: #292524; 
            --logo-color: #BCAAA4; 
            --form-bg: #FFFFFF; 
            --warn-color: #FFC107; 
            --success-color: #15803d; 
        }
        body {
            background-color: var(--dark-bg);
            color: var(--light-text);
            font-family: 'Inter', sans-serif;
            overflow-x: hidden;
        }
        h1, h2, h3, h4, h5, h6, p, label, span {
            color: var(--light-text) !important;
        }

    
        .text-3xl.font-extrabold {
            color: var(--primary-color) !important; 
        }
        
        
        .card {
            background-color: var(--form-bg);
            border: 1px solid var(--logo-color); 
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05); 
        }

        
        .tab-title {
            padding: 0.75rem 1.5rem;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            color: var(--light-text) !important;
            font-weight: 600;
            border-bottom: 3px solid transparent;
            margin-bottom: -1px;
        }
        .tab-title:hover {
            color: var(--primary-color) !important;
        }
        .tab-title.active {
            color: var(--primary-color) !important;
            border-bottom-color: var(--primary-color) !important;
        }
        
    
        .border-b {
            border-bottom-color: var(--logo-color) !important; 
        }

        
        .btn-primary {
            background-color: var(--primary-color);
            color: white !important; 
            font-weight: bold;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            transition: background-color 0.2s, transform 0.1s;
            border: 1px solid var(--primary-color);
        }
        .btn-primary:hover {
            background-color: #754522; 
            transform: translateY(-1px);
        }
        .btn-primary:active {
            transform: translateY(0);
        }
        
        
        #logout-btn, .remove-item-btn {
            color: var(--primary-color) !important;
        }

        
        input[type="text"], input[type="number"], input[type="email"], select {
            background-color: var(--form-bg);
            border: 1px solid var(--logo-color); 
            color: var(--light-text);
            padding: 0.5rem;
            border-radius: 0.375rem;
            width: 100%;
        }
      
        input:focus, select:focus {
            outline: none;
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 3px rgba(137, 81, 41, 0.3); 
        }

       
        .custom-radio {
            border: 2px solid var(--logo-color);
            background-color: var(--form-bg);
            color: var(--primary-color);
        }
        .custom-radio:checked {
            border-color: var(--primary-color);
            background-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(137, 81, 41, 0.3);
        }
        .has-[:checked]:border-primary-color {
            border-color: var(--primary-color) !important;
        }

       
        #total-due {
            color: var(--primary-color) !important;
            font-weight: 700;
        }

       
        .text-red-400, .text-danger { 
            color: var(--primary-color) !important; 
        }
       
        .text-green-400 { 
            color: var(--success-color) !important; 
        }
       
        .text-yellow-400 { 
            color: var(--warn-color) !important; 
        }
        
        
        .cart-item-container {
            border: 1px solid var(--logo-color);
            background-color: var(--form-bg);
        }
        
     
        .modal-card h3 {
            color: var(--primary-color) !important;
        }
        
        
        .placeholder-image {
             background-color: var(--logo-color);
             color: var(--light-text);
            
             width: 60px;
             height: 60px;
        }
       
    </style>
</head>
<body>

<div class="w-full py-5 mb-10 border-b" style="border-bottom-color: var(--logo-color) !important;">
    <div class="container-fluid mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center">
    
        <h1 class="text-3xl font-extrabold tracking-tighter">EPIGTRADE Checkout</h1>
        
        <button id="logout-btn" class="text-danger hover:underline font-semibold p-2 rounded-lg transition duration-200">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </button>
    </div>
</div>

<main class="container-fluid mx-auto px-4 sm:px-6 lg:px-8">

    
    <div class="flex border-b mb-8" style="border-bottom-color: var(--logo-color) !important;">
        
        <a href="buyer_dashboard.php" class="tab-title">
            <i class="fas fa-arrow-left mr-2"></i> Back to Shopping
        </a>
        
    
        <a href="#" data-tab="cart" class="tab-title <?php echo ($initial_tab !== 'history' ? 'active' : ''); ?>" id="cart-tab">
            Shopping Cart & Checkout
        </a>
        
        
        <a href="#" data-tab="history" class="tab-title <?php echo ($initial_tab === 'history' ? 'active' : ''); ?>" id="history-tab">
            Order History (Reports)
        </a>
    </div>

    
    <div id="cart-content" class="tab-content">
        <div class="lg:flex lg:space-x-8">
            
            
            <div class="lg:w-2/3 space-y-8">
                
                
                <div class="card p-6">
                    <h2 class="text-xl font-semibold mb-4 border-b pb-2" style="border-bottom-color: var(--logo-color);">1. Cart Items</h2>
                    
                    <div id="cart-items" class="space-y-4">
                        
                        <div id="empty-cart-message" class="text-center p-10 hidden">
                           
                            <p class="text-xl font-medium" style="color: var(--primary-color) !important;">Your cart is empty. Time to buy some livestock!</p>
                        </div>

                      

                    </div>
                    
                </div>

                
                <div class="card p-6">
                    <h2 class="text-xl font-semibold mb-4 border-b pb-2" style="border-bottom-color: var(--logo-color);">2. Customer & Delivery Details</h2>
                    <form id="delivery-form" class="space-y-4">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label for="full_name" class="block text-sm font-medium mb-1">Full Name *</label>
                                <input type="text" id="full_name" required>
                            </div>
                            <div>
                                <label for="contact_number" class="block text-sm font-medium mb-1">Contact Number *</label>
                                <input type="text" id="contact_number" required>
                            </div>
                        </div>

                        <div class="pt-4">
                            <label class="block text-sm font-medium mb-2">Delivery Option</label>
                            <div class="flex flex-wrap gap-4">
                               
                                <label class="inline-flex items-center p-3 card cursor-pointer transition duration-150 has-[:checked]:border-primary-color border-2">
                                    <input type="radio" name="delivery_option" value="pickup" class="custom-radio mr-2" checked>
                                    <div>
                                        <p class="font-bold">Store Pickup</p>
                                        <p class="text-sm text-green-400">(Free)</p>
                                    </div>
                                </label>

                                
                                <label class="inline-flex items-center p-3 card cursor-pointer transition duration-150 has-[:checked]:border-primary-color border-2">
                                    <input type="radio" name="delivery_option" value="cod" class="custom-radio mr-2">
                                    <div>
                                        <p class="font-bold">Cash on Delivery</p>
                                        <p class="text-sm text-yellow-400">(+₱300.00 Shipping)</p>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </form>
                </div>
                
                
                <div class="hidden lg:block">
                    <button id="checkout-btn-lg" class="btn-primary w-full text-center">
                        Proceed to Payment
                    </button>
                </div>
            </div>

           
            <div class="lg:w-1/3 mt-8 lg:mt-0 sticky top-4 h-fit">
                <div class="card p-6">
                    <h2 class="text-xl font-semibold mb-4 border-b pb-2" style="border-bottom-color: var(--logo-color);">3. Order Summary</h2>
                    
                    <div class="space-y-2 text-md">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span id="subtotal" class="font-medium">₱0.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Shipping Fee:</span>
                           
                            <span id="shipping-fee" class="font-medium text-red-400">₱0.00</span>
                        </div>
                        <div class="border-t pt-2 mt-2" style="border-top-color: var(--logo-color);">
                            <div class="flex justify-between text-2xl font-bold mt-2">
                                <span>Total Due:</span>
                                
                                <span id="total-due" class="text-primary-color">₱0.00</span>
                            </div>
                        </div>
                    </div>

                   
                    <div class="lg:hidden mt-6">
                        <button id="checkout-btn-sm" class="btn-primary w-full text-center">
                            Proceed to Payment
                        </button>
                    </div>
                </div>
            </div>
            
        </div>
    </div>

   
    <div id="history-content" class="tab-content p-6 card">
        <h2 class="text-2xl font-bold mb-4">Your Order History</h2>
        
        <p class="text-lg" style="color: var(--logo-color) !important;">Your past orders and reports will be displayed here.</p>
        <div id="order-history-list" class="mt-6 space-y-4">
           
            <div class="p-4 border rounded-lg cart-item-container">
                <p class="font-bold">Order #1001</p>
               
                <p class="text-sm" style="color: var(--light-text);">Date: 2025-10-25 | Total: ₱12,500.00</p>
               
                <p class="text-sm text-yellow-400">Status: Pending</p>
            </div>
            <div class="p-4 border rounded-lg cart-item-container">
                <p class="font-bold">Order #1000</p>
                <p class="text-sm" style="color: var(--light-text);">Date: 2025-10-15 | Total: ₱8,000.00</p>
               
                <p class="text-sm text-green-400">Status: Delivered</p>
            </div>
        </div>
    </div>
    
   
    <div id="order-confirmed-modal" class="fixed inset-0 bg-black bg-opacity-70 flex items-center justify-center z-50 hidden">
        <div class="bg-gray-800 modal-card w-full max-w-sm p-6 text-center border-2" style="border-color: var(--primary-color) !important; border-radius: 1rem; background-color: var(--form-bg) !important;">
            <!-- Title is now Primary Color -->
            <h3 class="text-3xl font-bold text-primary-color mb-4">Order Confirmed!</h3>
            
            <div class="text-left space-y-2 mb-6">
               
                <p class="text-sm"><span class="font-semibold">Order ID:</span> <span id="modal-order-id">#TBD-001</span></p>
                <p class="text-sm"><span class="font-semibold">Total Paid:</span> <span id="modal-total-paid">₱4,000.00</span></p>
                <!-- Delivery Text is now Dark Green/Success Color -->
                <p class="text-sm"><span class="font-semibold">Delivery:</span> <span id="modal-delivery" class="text-green-400">Store Pickup (Free)</span></p>
                <p class="text-sm"><span class="font-semibold">Recipient:</span> <span id="modal-recipient">John Doe</span></p>
            </div>
            
            <p class="text-sm mb-6">Thank you for your order! You can track the status in your Order History.</p>
            
            
            <button id="view-orders-btn" class="btn-primary w-full text-center">
                View My Orders
            </button>
        </div>
    </div>

</main>

<script>
    
    let cartItems = [];

    
    const updateSummary = () => {
        const subtotal = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        
        
        const deliveryOption = document.querySelector('input[name="delivery_option"]:checked')?.value || 'pickup';
        const shippingFee = deliveryOption === 'cod' ? 300.00 : 0.00;
        const totalDue = subtotal + shippingFee;

        document.getElementById('subtotal').textContent = `₱${subtotal.toLocaleString('en-US', { minimumFractionDigits: 2 })}`;
        
        const shippingFeeSpan = document.getElementById('shipping-fee');
        shippingFeeSpan.textContent = `₱${shippingFee.toLocaleString('en-US', { minimumFractionDigits: 2 })}`;
       
        if (shippingFee > 0) {
            shippingFeeSpan.style.color = 'var(--primary-color)';
        } else {
           
            shippingFeeSpan.style.color = 'var(--success-color)';
        }

        document.getElementById('total-due').textContent = `₱${totalDue.toLocaleString('en-US', { minimumFractionDigits: 2 })}`;
    };

    const renderCart = () => {
        const cartContainer = document.getElementById('cart-items');
        const emptyMessage = document.getElementById('empty-cart-message');

        
        cartContainer.innerHTML = '';
        cartContainer.appendChild(emptyMessage);
        
        if (cartItems.length === 0) {
            emptyMessage.classList.remove('hidden');
        } else {
            emptyMessage.classList.add('hidden');
            
            cartItems.forEach(item => {
               
                const itemHtml = `
                    <div data-id="${item.id}" class="card flex items-center p-3 border rounded-lg !p-3 cart-item-container">
                        <input type="checkbox" checked class="custom-radio mr-4">
                        <img src="${item.imageUrl}" onerror="this.onerror=null;this.src='https://placehold.co/60x60/BCAAA4/292524?text=Pig'" alt="${item.name}" class="w-16 h-16 object-cover rounded mr-4">
                        <div class="flex-grow">
                            <p class="font-bold">${item.name} <span class="text-xs">(${item.breed})</span></p>
                            <p class="text-sm">Qty: ${item.quantity} | Unit Price: ₱${item.price.toLocaleString('en-US', { minimumFractionDigits: 2 })}</p>
                        </div>
                        <!-- Price is set to Primary Color -->
                        <p class="font-bold text-lg mr-6" style="color: var(--primary-color) !important;">₱${(item.price * item.quantity).toLocaleString('en-US', { minimumFractionDigits: 2 })}</p>
                        <button class="remove-item-btn text-danger text-sm hover:underline" data-id="${item.id}">Remove</button>
                    </div>
                `;
                cartContainer.insertAdjacentHTML('beforeend', itemHtml);
            });
            
           
            document.querySelectorAll('.remove-item-btn').forEach(button => {
                button.addEventListener('click', removeItemFromCart);
            });
        }
        
        updateSummary();
    };


    const addToCart = (item) => {
        const existing = cartItems.find(i => i.id === item.id);
        if (existing) {
            existing.quantity += item.quantity;
        } else {
            cartItems.push(item);
        }
        renderCart();
    };

    
    const removeItemFromCart = (e) => {
        const itemId = parseInt(e.target.getAttribute('data-id'));
        cartItems = cartItems.filter(item => item.id !== itemId);
        renderCart();
    };


    document.addEventListener('DOMContentLoaded', () => {
        const urlParams = new URLSearchParams(window.location.search);
        let activeTab = urlParams.get('tab') || 'cart';

        const tabTitles = document.querySelectorAll('.tab-title[data-tab]');
        const tabContents = document.querySelectorAll('.tab-content');
        const orderConfirmedModal = document.getElementById('order-confirmed-modal');
        const viewOrdersBtn = document.getElementById('view-orders-btn');
        const checkoutBtns = [
            document.getElementById('checkout-btn-lg'),
            document.getElementById('checkout-btn-sm')
        ].filter(el => el);
         
        addToCart({
            id: 1,
            name: 'Kurobuta',
            breed: 'Berkshire',
            price: 4000.00,
            quantity: 1,
            imageUrl: 'https://placehold.co/60x60/BCAAA4/292524?text=PigA' 
        });
        addToCart({
            id: 2,
            name: 'Cordi Pig',
            breed: 'Native Strain',
            price: 2500.00,
            quantity: 2,
            imageUrl: 'https://placehold.co/60x60/BCAAA4/292524?text=PigB'
        });
       
        document.querySelectorAll('input[name="delivery_option"]').forEach(radio => {
            radio.addEventListener('change', updateSummary);
        });


        const simulateCheckout = () => {
            if (cartItems.length === 0) {
               
                showNotification('Your cart is empty! Cannot proceed to checkout.', 'danger');
                return;
            }
            
            
            document.getElementById('modal-order-id').textContent = '#TBD-' + Math.floor(Math.random() * 900 + 100);
            document.getElementById('modal-total-paid').textContent = document.getElementById('total-due').textContent;
            
            const deliveryOption = document.querySelector('input[name="delivery_option"]:checked')?.value;
            const deliveryText = deliveryOption === 'cod' 
                ? 'Cash on Delivery (+₱300.00 Shipping)' 
                : 'Store Pickup (Free)';
            
            const modalDeliverySpan = document.getElementById('modal-delivery');
            modalDeliverySpan.textContent = deliveryText;
            // Set text color for delivery status in modal
            modalDeliverySpan.style.color = deliveryOption === 'cod' ? 'var(--warn-color)' : 'var(--success-color)';

            document.getElementById('modal-recipient').textContent = document.getElementById('full_name').value || 'John Doe (Guest)';

           
            orderConfirmedModal.classList.remove('hidden');
            
            // Clear cart items after confirmation
            cartItems = [];
        };
        
       
        const switchTab = (tabName) => {
            // 1. Deactivate all tabs and hide all content
            tabTitles.forEach(title => title.classList.remove('active'));
            tabContents.forEach(content => content.style.display = 'none');

           
            const newActiveTab = document.querySelector(`.tab-title[data-tab="${tabName}"]`);
            const newActiveContent = document.getElementById(`${tabName}-content`);
            
           
            if (newActiveTab) newActiveTab.classList.add('active');
            if (newActiveContent) newActiveContent.style.display = 'block';
            
            activeTab = tabName;
            
            if (tabName === 'cart') {
                renderCart(); 
            }
        };

        
        const showNotification = (message, type = 'success') => {
            const notification = document.createElement('div');
            notification.textContent = message;
            notification.className = 'fixed top-5 right-5 p-4 rounded-lg shadow-xl z-50 text-sm font-semibold transition-opacity duration-300 opacity-0';
            
            if (type === 'success') {
                notification.style.backgroundColor = 'var(--success-color)';
                notification.style.color = 'white';
            } else if (type === 'danger') {
                notification.style.backgroundColor = 'var(--primary-color)';
                notification.style.color = 'white';
            }
            
            document.body.appendChild(notification);
            
            
            setTimeout(() => notification.classList.remove('opacity-0'), 10);
            
            
            setTimeout(() => {
                notification.classList.add('opacity-0');
                setTimeout(() => notification.remove(), 500);
            }, 3000);
        };
       
        tabTitles.forEach(title => {
            title.addEventListener('click', (e) => {
                e.preventDefault();
                const tabName = title.getAttribute('data-tab');
                if (tabName) {
                    switchTab(tabName);
                }
            });
        });
        
       
        checkoutBtns.forEach(btn => {
            btn.addEventListener('click', simulateCheckout);
        });

       
        viewOrdersBtn.addEventListener('click', () => {
            orderConfirmedModal.classList.add('hidden'); 
            switchTab('history'); 
        });
        
       
        document.getElementById('logout-btn').addEventListener('click', () => {
            console.log('Logging out...');
            showNotification('Logout simulated successfully!', 'success');
        });
        
        
        switchTab(activeTab);

    });
</script>

</body>
</html>