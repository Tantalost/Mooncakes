<?php
session_start();
include '../php/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../php/logIN.php");
    exit;
}

// Get user profile data
$user_id = $_SESSION['user_id'];
$query = "SELECT username, email, phone, profile_photo FROM profile WHERE user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header("Location: ../php/logIN.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="../css/profile.css">
    <link rel="stylesheet" href="../css/index.css">
</head>
<body>
    <header>
        <div class="nav-container">
            <div class="top-nav">
                <a href="#" class="logo">MOONCAKES</a>
                <div class="search-container">
                    <input class="text" type="search" placeholder="Search Our Finest Cakes & Sweets">
                    
                    <button class="search-button">
                        <svg fill="#666" width="20px" height="20px" viewBox="0 -0.24 28.423 28.423" xmlns="http://www.w3.org/2000/svg">
                            <path d="M14.953,2.547A12.643,12.643,0,1,0,27.6,15.19,12.649,12.649,0,0,0,14.953,2.547Zm0,2A10.643,10.643,0,1,1,4.31,15.19,10.648,10.648,0,0,1,14.953,4.547Z"/>
                            <path d="M30.441,28.789l-6.276-6.276a1,1,0,1,0-1.414,1.414L29.027,30.2a1,1,0,1,0,1.414-1.414Z"/>
                        </svg>
                    </button>
                </div>
                
                <div class="icons-container">
                    <header class="profile">
                        <div class="dropdown" id="profile-dropdown">
                            <div class="icon-wrapper">
                                <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                                    <circle cx="12" cy="8" r="4"/>
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                </svg>
                            </div>
                            <div class="dropdown-content">
                                <a href="../html/profile.html" class="dropdown-item">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="8" r="4"/>
                                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    </svg>
                                    My Profile
                                </a>
                                <div class="dropdown-divider"></div>
                                <a href="http://localhost:3000/php/logIN.php" class="dropdown-item">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                        <polyline points="16 17 21 12 16 7"></polyline>
                                        <line x1="21" y1="12" x2="9" y2="12"></line>
                                    </svg>
                                    Log Out
                                </a>
                            </div>
                        </div>

                    <div class="icon-wrapper"><a href="../html/cart.php">
                        <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2">
                            <path d="M4 4h2l2 11h10l2-7H8"/>
                            <circle cx="10" cy="19" r="1"/>
                            <circle cx="18" cy="19" r="1"/>
                        </svg>
                        <span class="cart-badge"></span>
                    </a>
                    </div>
                </div>
            </div>
            <div class="bottom-nav">
                <ul class="menu">
                    <li><a href="../html/index.php" class="menu-item">Home</a></li>
                    <ul class="navbar-menu">
                        <li class="dropdown">
                            <a href="../html/products.php" class="menu-item">Categories <i class="dropdown-arrow"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="products.html#bday">Birthday Cakes</a></li>
                                <li><a href="products.html#wedding">Wedding Cakes</a></li>
                                <li><a href="products.html#graduation">Graduation Cakes</a></li>
                                <li><a href="products.html#christening">Christening Cakes</a></li>
                                <li><a href="products.html#cupcakes">Cupcakes and Minis</a></li>
                                <li><a href="products.html#cheesecakes">Cheesecakes</a></li>
                                <li><a href="products.html#icecream">Ice Cream Cakes</a></li>
                                <li><a href="products.html#mousse">Mousse Cakes</a></li>
                            </ul>
                        </li>
                    
                        <li class="dropdown">
                            <a href="../html/flavours.php" class="menu-item">Flavours <i class="dropdown-arrow"></i></a>
                            <ul class="dropdown-menu">
                                <li><a href="flavours.html#chocolate">Classic Chocolate</a></li>
                                <li><a href="flavours.html#vannila">Classic Vanilla</a></li>
                                <li><a href="flavours.html#strawberry">Strawberry</a></li>
                                <li><a href="flavours.html#matcha">Matcha</a></li>
                                <li><a href="flavours.html#mocha">Mocha</a></li>
                                <li><a href="flavours.html#cookiescream">Cookies and Cream</a></li>
                                <li><a href="flavours.html#caramel">Salted Caramel</a></li>
                                <li><a href="flavours.html#pistachio">Pistachio</a></li>
                                <li><a href="flavours.html#hazlenut">Hazlenut</a></li>
                                <li><a href="flavours.html#ube">Ube</a></li>
                                <li><a href="flavours.html#velvet">Red Velvet</a></li>
                                <li><a href="flavours.html#blueberry">Blueberry</a></li>
                            </ul>
                        </li>
                    </ul>
                    
                    <li><a href="#best-cakes" class="menu-item">Best Sellers</a></li>
                    <li><a href="../html/aboutUS.html" class="menu-item">About Us</a></li>
                </ul>
            </div>
        </div>
    </header>

    <script src="../js/icon.js"></script>

    <main>
        <header class="header">
            <a href="#" class="back-button">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 12H5M12 19l-7-7 7-7"/>
                </svg>
            </a>
            <h1>My Profile</h1>
        </header>

        <div class="main-content">
            <section class="profile-section">
                <div class="profile-image">
                    <img src="<?php echo isset($user['profile_photo']) ? '../' . htmlspecialchars($user['profile_photo']) : '../img/hg.jpg'; ?>" alt="Profile Picture" id="profile-image">
                </div>
                <div class="profile-details">
                    <h2 id="profile-name"><?php echo htmlspecialchars($user['username']); ?></h2>
                    <p class="profile-info">Email: <span id="profile-email"><?php echo htmlspecialchars($user['email']); ?></span></p>
                    <p class="profile-info">Contact: <span id="profile-contact"><?php echo htmlspecialchars($user['phone']); ?></span></p>
                </div>
                <button class="edit-profile-btn" id="edit-profile-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                    Edit Profile
                </button>
            </section>

            <div class="tab-navigation">
                <button class="tab-button active" data-tab="all">All</button>
                <button class="tab-button" data-tab="to-pay">To Pay</button>
                <button class="tab-button" data-tab="processing">Processing</button>
                <button class="tab-button" data-tab="to-receive">To Receive</button>
                <button class="tab-button" data-tab="completed">Completed</button>
                <button class="tab-button" data-tab="cancelled">Cancelled</button>
            </div>

            <div class="tab-content">
                <div class="tab-pane active" id="all">
                    <div class="order-grid" id="order-container">
                        <!-- Orders will be loaded here dynamically -->
                    </div>
                </div>

                <div class="tab-pane" id="to-pay">
                    <div class="order-grid" id="to-pay-container">
                        <!-- To Pay orders will be loaded here -->
                    </div>
                </div>

                <div class="tab-pane" id="processing">
                    <div class="order-grid" id="processing-container">
                        <!-- Processing orders will be loaded here -->
                    </div>
                </div>

                <div class="tab-pane" id="to-receive">
                    <div class="order-grid" id="to-receive-container">
                        <!-- To Receive orders will be loaded here -->
                    </div>
                </div>

                <div class="tab-pane" id="completed">
                    <div class="order-grid" id="completed-container">
                        <!-- Completed orders will be loaded here -->
                    </div>
                </div>

                <div class="tab-pane" id="cancelled">
                    <div class="order-grid" id="cancelled-container">
                        <!-- Cancelled orders will be loaded here -->
                    </div>
                </div>
            </div>
        </div>


        <!-- Edit Profile Modal -->
        <div class="modal-overlay" id="edit-profile-modal">
            <div class="modal">
                <div class="modal-header">
                    <h3 class="modal-title">Edit Profile</h3>
                    <button class="modal-close" id="close-modal">&times;</button>
                </div>
                <div class="modal-body">
                    <form id="edit-profile-form">
                        <div class="form-group file-upload">
                            <div class="file-upload-preview">
                                <img id="profile-preview" src="" alt="Profile Preview">
                            </div>
                            <label for="profile-upload" class="file-upload-label">
                                Upload Photo
                            </label>
                            <input type="file" id="profile-upload" class="file-upload-input" accept="image/*">
                        </div>
                        <div class="form-group">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" id="name" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="contact" class="form-label">Contact Number</label>
                            <input type="tel" id="contact" class="form-control" value="<?php echo htmlspecialchars($user['phone']); ?>" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button class="btn-secondary" id="cancel-edit">Cancel</button>
                    <button class="btn-primary" id="save-profile">Save Changes</button>
                </div>
            </div>
        </div>

        <!-- Order Details Modal -->
        <div class="modal-overlay" id="order-details-modal">
            <div class="modal">
                <div class="modal-header">
                    <h3 class="modal-title">Order Details</h3>
                    <button class="modal-close" id="close-order-details">&times;</button>
                </div>
                <div class="order-details-content">
                    <div class="order-details-header">
                        <img id="order-details-image" src="../img/placeholder.jpg" alt="Product Image">
                    </div>
                    <div class="order-details-body">
                        <h2 class="order-details-title" id="order-details-title"></h2>
                        <div class="order-details-meta">
                            <div class="order-details-price" id="order-details-price"></div>
                            <div class="order-details-status" id="order-details-status"></div>
                        </div>
                        <div class="order-details-info" id="order-details-info">
                            <!-- Order info will be populated here -->
                        </div>
                        <div class="order-details-description">
                            <p>This delicious cake is made with the finest ingredients. Perfect for birthdays, anniversaries, or any special occasion.</p>
                        </div>
                        <div class="order-details-actions">
                            <button class="edit-btn" id="order-details-action"></button>
                            <button class="modal-close-btn" onclick="document.getElementById('order-details-modal').style.display='none'">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Method Modal -->
        <div class="modal-overlay" id="payment-method-modal">
            <div class="modal">
                <div class="modal-header">
                    <h3 class="modal-title">Select Payment Method</h3>
                    <button class="modal-close" onclick="document.getElementById('payment-method-modal').style.display='none'">&times;</button>
                </div>
                <div class="payment-method-content">
                    <!-- Payment methods will be populated here -->
                </div>
            </div>
        </div>
    </main>

    <!-- Load JavaScript files -->
        <script src="../js/profile.js"></script>    <script>        // Global functions for handling orders and payments        function showOrderDetails(orderId) {            console.log('showOrderDetails called with order ID:', orderId);            fetch(`../php/get_order_details.php?order_id=${orderId}`)                .then(response => response.json())                .then(data => {                    console.log('Order details received:', data);                    if (data.status === 'success') {                        const order = data.order;                        const modal = document.getElementById('order-details-modal');                        console.log('Updating modal with order:', order);                                                // Update modal content                        document.getElementById('order-details-image').src = `../img/products/${order.product_id}.jpg`;                        document.getElementById('order-details-image').onerror = function() {                            this.src = '../img/placeholder.jpg';                        };                        document.getElementById('order-details-title').textContent = order.product_name;                        document.getElementById('order-details-price').textContent = `₱${parseFloat(order.total_amount).toFixed(2)}`;                        document.getElementById('order-details-status').textContent = order.status;                        document.getElementById('order-details-status').className = `order-details-status status-${order.status.toLowerCase()}`;                                                // Update order info                        const orderInfo = document.getElementById('order-details-info');                        orderInfo.innerHTML = `                            <div class="order-details-info-item">                                <div class="order-details-info-label">Order ID</div>                                <div class="order-details-info-value">${order.order_id}</div>                            </div>                            <div class="order-details-info-item">                                <div class="order-details-info-label">Order Date</div>                                <div class="order-details-info-value">${order.order_date}</div>                            </div>                            <div class="order-details-info-item">                                <div class="order-details-info-label">Quantity</div>                                <div class="order-details-info-value">${order.quantity}</div>                            </div>                            <div class="order-details-info-item">                                <div class="order-details-info-label">Flavor</div>                                <div class="order-details-info-value">${order.flavor_name || 'N/A'}</div>                            </div>                            <div class="order-details-info-item">                                <div class="order-details-info-label">Payment Method</div>                                <div class="order-details-info-value">${order.payment_method || 'Not paid yet'}</div>                            </div>                            <div class="order-details-info-item">                                <div class="order-details-info-label">Payment Status</div>                                <div class="order-details-info-value">${order.payment_status || 'Pending'}</div>                            </div>                            ${order.transaction_date ? `                            <div class="order-details-info-item">                                <div class="order-details-info-label">Transaction Date</div>                                <div class="order-details-info-value">${order.transaction_date}</div>                            </div>                            ` : ''}                        `;                        // Update action button                        const actionButton = document.getElementById('order-details-action');                        actionButton.textContent = getActionButtonText(order.status);                        handleOrderAction(order);                                                // Show modal                        modal.style.display = 'block';                    } else {                        alert(data.message);                    }                })                .catch(error => {                    console.error('Error:', error);                    alert('Error fetching order details');                });        }        // Global functions for handling payments and orders
        function handlePayment(orderId) {
            console.log('handlePayment called with order ID:', orderId);
            const paymentMethods = ['Credit Card', 'Debit Card', 'GCash', 'Maya'];
            const paymentMethodHtml = paymentMethods.map(method => 
                `<button class="payment-method-btn" onclick="processPayment('${orderId}', '${method}')">${method}</button>`
            ).join('');

            console.log('Setting up payment modal');
            const modal = document.getElementById('payment-method-modal');
            const modalContent = modal.querySelector('.payment-method-content');
            modalContent.innerHTML = `
                <div class="payment-methods">
                    ${paymentMethodHtml}
                </div>
            `;

            // Hide order details modal and show payment modal
            document.getElementById('order-details-modal').style.display = 'none';
            modal.style.display = 'block';
        }

        function handleOrderAction(order) {
            console.log('handleOrderAction called with order:', order);
            const actionButton = document.getElementById('order-details-action');
            console.log('Action button found:', actionButton);
            
            // First update the button text
            actionButton.textContent = getActionButtonText(order.status);
            
            // Then set up the click handler
            switch(order.status.toLowerCase()) {
                case 'to-pay':
                    console.log('Setting up PAY NOW handler for order ID:', order.order_id);
                    actionButton.onclick = function() {
                        console.log('PAY NOW button clicked for order ID:', order.order_id);
                        handlePayment(order.order_id);
                    };
                    break;
                case 'processing':
                    actionButton.onclick = function() { trackOrder(order.order_id); };
                    break;
                case 'completed':
                    actionButton.onclick = function() { reviewOrder(order.order_id); };
                    break;
            }
        }

        function processPayment(orderId, paymentMethod) {
            fetch('../php/process_payment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: `order_id=${orderId}&payment_method=${encodeURIComponent(paymentMethod)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Close the payment modal
                    document.getElementById('payment-method-modal').style.display = 'none';
                    
                    // Show success message
                    alert('Payment processed successfully!');
                    
                    // Update the order status in the UI without reloading
                    const orderElements = document.querySelectorAll(`.order-item[data-order-id="${orderId}"]`);
                    orderElements.forEach(orderElement => {
                        // Update status label
                        const statusSpan = orderElement.querySelector('.order-status');
                        statusSpan.textContent = 'Processing';
                        statusSpan.className = 'order-status status-processing';
                        
                        // Update action button
                        const actionButtons = orderElement.querySelector('.order-buttons');
                        actionButtons.innerHTML = `
                            <button class="edit-btn" onclick="trackOrder('${orderId}')">TRACK</button>
                            <button class="view-btn" onclick="showOrderDetails('${orderId}')">VIEW DETAILS</button>
                        `;
                    });
                    
                    // Move the order to the processing container
                    const processingContainer = document.getElementById('processing-container');
                    orderElements.forEach(orderElement => {
                        const clone = orderElement.cloneNode(true);
                        processingContainer.appendChild(clone);
                        orderElement.remove();
                    });
                } else {
                    throw new Error(data.message || 'Error processing payment');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error: ' + error.message);
            });
        }

        // Load orders when the page loads
        (function() {
            document.addEventListener('DOMContentLoaded', function() {
                const urlParams = new URLSearchParams(window.location.search);
                const newOrderId = urlParams.get('new_order');
                
                if (newOrderId) {
                    // If we have a new order, implement retry mechanism
                    let attempts = 0;
                    const maxAttempts = 3;
                    const retryInterval = 1000; // 1 second

                    function loadOrdersWithRetry() {
                        loadOrders().then(success => {
                            if (!success && attempts < maxAttempts) {
                                attempts++;
                                setTimeout(loadOrdersWithRetry, retryInterval);
                            }
                        });
                    }

                    loadOrdersWithRetry();
                } else {
                    loadOrders();
                }
            });

            async function loadOrders() {        
                try {            
                    const response = await fetch('../php/get_user_orders.php');            
                    if (!response.ok) {                
                        throw new Error(`HTTP error! status: ${response.status}`);            
                    }            
                    const data = await response.json();
                    console.log('Orders data received:', data);
                            
                    if (data.status === 'success') {                
                        if (!data.orders || data.orders.length === 0) {                    
                            displayNoOrders();                
                        } else {                    
                            displayOrders(data.orders);                
                        }
                        return true;
                    } else {                
                        throw new Error(data.message || 'Failed to load orders');            
                    }        
                } catch (error) {            
                    console.error('Error loading orders:', error);            
                    displayError(error.message);
                    return false;
                }    
            }

            function displayError(message) {
                document.querySelectorAll('.order-grid').forEach(container => {
                    container.innerHTML = `
                        <div class="error-message">
                            <p>Error: ${message}</p>
                            <button class="edit-btn" onclick="loadOrders()">Try Again</button>
                        </div>`;
                });
            }

            function displayNoOrders() {
                document.querySelectorAll('.order-grid').forEach(container => {
                    container.innerHTML = `
                        <div class="no-orders">
                            <p>No orders found.</p>
                            <button class="edit-btn" onclick="window.location.href='../html/index.php'">BROWSE PRODUCTS</button>
                        </div>`;
                });
            }

            function displayOrders(orders) {
                document.querySelectorAll('.order-grid').forEach(container => {
                    container.innerHTML = '';
                });

                if (orders.length === 0) {
                    displayNoOrders();
                    return;
                }

                orders.forEach(order => {
                    const orderElement = createOrderElement(order);
                    
                    // Add to All orders
                    document.getElementById('order-container').appendChild(orderElement.cloneNode(true));
                    
                    // Add to specific status container
                    const status = order.status.toLowerCase().replace(' ', '-');
                    const statusContainer = document.getElementById(`${status}-container`);
                    if (statusContainer) {
                        statusContainer.appendChild(orderElement);
                    }
                });
            }

            function createOrderElement(order) {
                const orderDiv = document.createElement('div');
                orderDiv.className = 'order-item';
                orderDiv.setAttribute('data-order-id', order.order_id);
                
                const orderDate = new Date(order.order_date).toLocaleDateString('en-US', {
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit'
                });
                
                orderDiv.innerHTML = `
                    <div class="order-image">
                        <img src="../img/products/${order.product_id}.jpg" alt="${order.product_name}" onerror="this.src='../img/placeholder.jpg'">
                    </div>
                    <div class="order-content">
                        <h3 class="order-title">${order.product_name}</h3>
                        <p class="order-id">Order ID: ${order.order_id}</p>
                        <p class="order-date">Ordered on: ${orderDate}</p>
                        <p class="order-details">
                            Quantity: ${order.quantity}<br>
                            ${order.flavor_name ? `Flavor: ${order.flavor_name}<br>` : ''}
                            ${order.customization_info ? `Size: ${order.customization_info.size}<br>
                            Decoration: ${order.customization_info.decoration}` : ''}
                        </p>
                        <p class="order-price">₱${parseFloat(order.total_amount).toFixed(2)}</p>
                        <div class="order-actions">
                            <span class="order-status status-${order.status.toLowerCase()}">${order.status}</span>
                            <div class="order-buttons">
                                ${getActionButton(order)}
                                <button class="view-btn" onclick="showOrderDetails('${order.order_id}')">VIEW DETAILS</button>
                            </div>
                        </div>
                    </div>`;
                return orderDiv;
            }

            function getActionButton(order) {
                switch(order.status.toLowerCase()) {
                    case 'to-pay':
                        return `<button class="edit-btn" onclick="handlePayment('${order.order_id}')">PAY NOW</button>`;
                    case 'processing':
                        return `<button class="edit-btn" onclick="trackOrder('${order.order_id}')">TRACK</button>`;
                    case 'completed':
                        return `<button class="edit-btn" onclick="reviewOrder('${order.order_id}')">REVIEW</button>`;
                    default:
                        return '';
                }
            }

            function showOrderDetails(orderId) {
                console.log('showOrderDetails called with order ID:', orderId);
                fetch(`../php/get_order_details.php?order_id=${orderId}`)
                    .then(response => response.json())
                    .then(data => {
                        console.log('Order details received:', data);
                        if (data.status === 'success') {
                            const order = data.order;
                            const modal = document.getElementById('order-details-modal');
                            console.log('Updating modal with order:', order);
                            
                            // Update modal content
                            document.getElementById('order-details-image').src = `../img/products/${order.product_id}.jpg`;
                            document.getElementById('order-details-image').onerror = function() {
                                this.src = '../img/placeholder.jpg';
                            };
                            document.getElementById('order-details-title').textContent = order.product_name;
                            document.getElementById('order-details-price').textContent = `₱${parseFloat(order.total_amount).toFixed(2)}`;
                            document.getElementById('order-details-status').textContent = order.status;
                            document.getElementById('order-details-status').className = `order-details-status status-${order.status.toLowerCase()}`;
                            document.getElementById('order-details-id').textContent = order.order_id;
                            
                            // Update order info
                            const orderInfo = document.querySelector('.order-details-info');
                            orderInfo.innerHTML = `
                                <div class="order-details-info-item">
                                    <div class="order-details-info-label">Order ID</div>
                                    <div class="order-details-info-value">${order.order_id}</div>
                                </div>
                                <div class="order-details-info-item">
                                    <div class="order-details-info-label">Order Date</div>
                                    <div class="order-details-info-value">${order.order_date}</div>
                                </div>
                                <div class="order-details-info-item">
                                    <div class="order-details-info-label">Quantity</div>
                                    <div class="order-details-info-value">${order.quantity}</div>
                                </div>
                                <div class="order-details-info-item">
                                    <div class="order-details-info-label">Flavor</div>
                                    <div class="order-details-info-value">${order.flavor_name || 'N/A'}</div>
                                </div>
                                <div class="order-details-info-item">
                                    <div class="order-details-info-label">Payment Method</div>
                                    <div class="order-details-info-value">${order.payment_method || 'Not paid yet'}</div>
                                </div>
                                <div class="order-details-info-item">
                                    <div class="order-details-info-label">Payment Status</div>
                                    <div class="order-details-info-value">${order.payment_status || 'Pending'}</div>
                                </div>
                                ${order.transaction_date ? `
                                <div class="order-details-info-item">
                                    <div class="order-details-info-label">Transaction Date</div>
                                    <div class="order-details-info-value">${order.transaction_date}</div>
                                </div>
                                ` : ''}
                            `;

                            // Update action button
                            const actionButton = document.getElementById('order-details-action');
                            actionButton.textContent = getActionButtonText(order.status);
                            actionButton.onclick = () => handleOrderAction(order);
                            
                            // Show modal
                            modal.style.display = 'block';
                        } else {
                            alert(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error fetching order details');
                    });
            }

            function getActionButtonText(status) {
                switch(status.toLowerCase()) {
                    case 'to-pay':
                        return 'PAY NOW';
                    case 'processing':
                        return 'TRACK ORDER';
                    case 'completed':
                        return 'REVIEW';
                    default:
                        return '';
                }
            }

            function trackOrder(orderId) {
                fetch(`../php/track_order.php?order_id=${orderId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            showTrackingModal(data.tracking);
                        } else {
                            alert(data.message || 'Error tracking order');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('Error tracking order');
                    });
            }

            function showTrackingModal(tracking) {
                const modal = document.getElementById('order-details-modal');
                const modalContent = modal.querySelector('.order-details-content');
                
                let stagesHtml = '';
                Object.entries(tracking.stages).forEach(([key, stage]) => {
                    const statusClass = stage.current ? 'current' : (stage.completed ? 'completed' : '');
                    stagesHtml += `
                        <div class="tracking-stage ${statusClass}">
                            <div class="stage-indicator"></div>
                            <div class="stage-content">
                                <h4>${stage.title}</h4>
                                <p>${stage.description}</p>
                                ${stage.date ? `<small>${stage.date}</small>` : ''}
                            </div>
                        </div>
                    `;
                });

                modalContent.innerHTML = `
                    <div class="tracking-section">
                        <h3>Order #${tracking.order_id} Status</h3>
                        <div class="tracking-timeline">
                            ${stagesHtml}
                        </div>
                    </div>
                `;
                modal.style.display = 'block';
            }

            function reviewOrder(orderId) {
                const modal = document.getElementById('order-details-modal');
                const modalContent = modal.querySelector('.order-details-content');
                
                modalContent.innerHTML = `
                    <div class="review-section">
                        <h3>Write a Review</h3>
                        <div class="rating-container">
                            <div class="stars">
                                ${Array(5).fill(0).map((_, i) => 
                                    `<span class="star" data-rating="${i + 1}">★</span>`
                                ).join('')}
                            </div>
                        </div>
                        <textarea id="review-text" placeholder="Write your review here..." rows="4"></textarea>
                        <button class="submit-review-btn" onclick="submitReview('${orderId}')">Submit Review</button>
                    </div>
                `;

                // Add star rating functionality
                const stars = modalContent.querySelectorAll('.star');
                stars.forEach(star => {
                    star.addEventListener('click', function() {
                        const rating = this.dataset.rating;
                        stars.forEach(s => s.classList.remove('selected'));
                        for (let i = 0; i < rating; i++) {
                            stars[i].classList.add('selected');
                        }
                        this.dataset.selectedRating = rating;
                    });
                });

                modal.style.display = 'block';
            }

            function submitReview(orderId) {
                const selectedStar = document.querySelector('.star.selected');
                const rating = selectedStar ? selectedStar.dataset.rating : 0;
                const reviewText = document.getElementById('review-text').value.trim();

                if (!rating) {
                    alert('Please select a rating');
                    return;
                }

                if (!reviewText) {
                    alert('Please write a review');
                    return;
                }

                fetch('../php/submit_review.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `order_id=${orderId}&rating=${rating}&review=${encodeURIComponent(reviewText)}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        alert('Review submitted successfully!');
                        location.reload(); // Refresh to show updated status
                    } else {
                        alert(data.message || 'Error submitting review');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error submitting review');
                });
            }

            // Profile photo upload handling
            document.getElementById('profile-upload').addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (!file) return;

                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profile-preview').src = e.target.result;
                    document.getElementById('profile-image').src = e.target.result;
                };
                reader.readAsDataURL(file);

                // Create FormData and append file
                const formData = new FormData();
                formData.append('profile_photo', file);

                // Upload file
                fetch('../php/update_profile_photo.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        // Update profile image with new photo
                        const profileImage = document.getElementById('profile-image');
                        profileImage.src = '../' + data.photo_url;
                    } else {
                        alert(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while uploading the photo');
                });
            });

            // Make necessary functions globally accessible
            window.showOrderDetails = showOrderDetails;
            window.handlePayment = handlePayment;
            window.processPayment = processPayment;
            window.trackOrder = trackOrder;
            window.reviewOrder = reviewOrder;
        })();
    </script>
</body>
</html>