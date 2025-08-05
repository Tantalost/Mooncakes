<?php
session_start();
include '../php/database.php';

  ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Orders Management</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      background: url('home.png') no-repeat center center fixed;
      background-size: cover;
      margin: 0;
    }

    .page-wrapper {
      padding: 0 30px 30px;
    }

    .nav-container {
      width: 100%;
      margin-bottom: 30px;
    }

    .top-nav {
      background-color: #7AB2B2;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      width: 100%;
    }

    .brand {
      font-size: 24px;
      font-weight: bold;
      color: white;
    }

    .search-wrapper {
      position: absolute;
      left: 50%;
      transform: translateX(-50%);
      width: 100%;
      max-width: 600px;
    }

    .search-container {
      position: relative;
      width: 100%;
    }

    .text {
      width: 100%;
      padding: 10px 40px 10px 15px;
      border: 2px solid #EEF7FF;
      border-radius: 25px;
      font-size: 14px;
      outline: none;
    }

    .search-button {
      position: absolute;
      right: 10px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      cursor: pointer;
    }

    .bottom-nav {
      background-color: #CDE8E5;
      width: 100%;
      overflow: hidden;
    }

    .bottom-nav-content {
      display: flex;
      align-items: center;
      width: 100%;
      margin: 0 auto;
      padding: 12px 30px;
    }

    .menu {
      display: flex;
      gap: 25px;
      list-style: none;
      padding: 0;
      margin: 0;
      white-space: nowrap;
    }

    .menu-item {
      color: #4D879C;
      text-decoration: none;
      font-size: 18px;
      transition: color 0.3s;
      padding: 5px 0;
    }

    .menu-item:hover {
      color: #7AB2B2;
    }

    h2 {
      color: #7AB2B2;
      margin: 30px 0 20px;
    }

    .filters {
      margin-bottom: 20px;
      display: flex;
      flex-wrap: wrap;
      gap: 15px;
    }

    select, input[type="text"], input[type="date"] {
      padding: 8px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 12px;
      overflow: hidden;
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
      border-bottom: 1px solid #eee;
    }

    th {
      background-color: #7AB2B2;
      color: white;
    }

    tr:hover {
      background-color: #f1f1f1;
    }

    .status-select {
      padding: 6px;
      border-radius: 6px;
    }

    @media (max-width: 768px) {
      .top-nav {
        flex-direction: column;
        align-items: flex-start;
        padding: 15px;
      }

      .search-wrapper {
        position: static;
        transform: none;
        max-width: 100%;
        margin-top: 10px;
      }

      .bottom-nav-content {
        padding: 12px 15px;
        overflow-x: auto;
      }

      .menu {
        gap: 15px;
      }
    }

    /* Add styles for order details */
    .order-items {
      margin-left: 20px;
      font-size: 0.9em;
      color: #666;
    }
    
    .expand-btn {
      background: none;
      border: none;
      color: #7AB2B2;
      cursor: pointer;
      padding: 5px;
    }

    .hidden {
      display: none;
    }
  </style>
</head>
<body>

  <!-- NAVIGATION BAR -->
  <div class="nav-container">
    <div class="top-nav">
      <div class="brand">MoonCakes</div>
      <div class="search-wrapper">
        <div class="search-container">
          <input class="text" type="search" placeholder="Search Our Finest Cakes & Sweets">
          <button class="search-button">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="#4D879C" stroke-width="2" viewBox="0 0 24 24" width="20" height="20">
              <path d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z"/>
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div class="bottom-nav">
      <div class="bottom-nav-content">
        <ul class="menu">
          <li><a href="adminDashboard.html" class="menu-item">Dashboard</a></li>
          <li><a href="productManagement.html" class="menu-item">Product Management</a></li>
          <li><a href="ordersmanagement.html" class="menu-item">Orders Management</a></li>
          <li><a href="customerManagement.html" class="menu-item">Customer Management</a></li>
          <li><a href="Notifications.html" class="menu-item">Notifications</a></li>
          <li><a href="ReviewsAndFeedback.html" class="menu-item">Reviews & Feedback</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- PAGE CONTENT -->
  <div class="page-wrapper">
    <h2>Orders Management</h2>

    <!-- Filters -->
    <div class="filters">
      <input type="text" id="searchCustomer" placeholder="Search by username" oninput="filterOrders()">
      <select id="filterStatus" onchange="filterOrders()">
        <option value="">All Statuses</option>
        <option value="Pending">Pending</option>
        <option value="Preparing">Preparing</option>
        <option value="Delivered">Delivered</option>
        <option value="Cancelled">Cancelled</option>
      </select>
      <input type="date" id="filterDate" onchange="filterOrders()">
    </div>

    <!-- Orders Table -->
    <table id="ordersTable">
      <thead>
        <tr>
          <th>Order ID</th>
          <th>Username</th>
          <th>Order Date</th>
          <th>Status</th>
          <th>Total Amount (₱)</th>
          <th>Payment Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
          try {
            // Fetch all orders with user information and payment status
            $query = "
              SELECT 
                o.order_id,
                p.username,
                o.order_date,
                o.status,
                o.total_amount,
                pay.payment_status
              FROM Orders o
              JOIN profile p ON o.user_id = p.user_id
              LEFT JOIN Payments pay ON o.order_id = pay.order_id
              ORDER BY o.order_date DESC
            ";
            
            $result = mysqli_query($conn, $query);
            
            if (!$result) {
              throw new Exception(mysqli_error($conn));
            }

            while($order = mysqli_fetch_assoc($result)) {
              echo "<tr>";
              echo "<td>#" . htmlspecialchars($order['order_id']) . "</td>";
              echo "<td>" . htmlspecialchars($order['username']) . "</td>";
              echo "<td>" . date('Y-m-d H:i', strtotime($order['order_date'])) . "</td>";
              echo "<td>
                      <select class='status-select' onchange='updateStatus(this, " . $order['order_id'] . ")'>
                        <option " . ($order['status'] == 'Pending' ? 'selected' : '') . ">Pending</option>
                        <option " . ($order['status'] == 'Preparing' ? 'selected' : '') . ">Preparing</option>
                        <option " . ($order['status'] == 'Delivered' ? 'selected' : '') . ">Delivered</option>
                        <option " . ($order['status'] == 'Cancelled' ? 'selected' : '') . ">Cancelled</option>
                      </select>
                    </td>";
              echo "<td>" . number_format($order['total_amount'], 2) . "</td>";
              echo "<td>" . htmlspecialchars($order['payment_status'] ?? 'Pending') . "</td>";
              echo "<td>
                      <button class='expand-btn' onclick='toggleOrderDetails(" . $order['order_id'] . ")'>View Details</button>
                    </td>";
              echo "</tr>";
              
              // Add a row for order details (hidden by default)
              echo "<tr class='order-items hidden' id='details-" . $order['order_id'] . "'>";
              echo "<td colspan='7'>";
              
              // Fetch order items with product and flavor details
              $items_query = "
                SELECT 
                  oi.quantity,
                  oi.subtotal_price,
                  p.product_name,
                  f.flavor_name,
                  oi.customization_info
                FROM Order_Items oi
                JOIN products p ON oi.product_id = p.product_id
                LEFT JOIN flavors f ON oi.flavor_id = f.flavor_id
                WHERE oi.order_id = " . mysqli_real_escape_string($conn, $order['order_id']);
              
              $items_result = mysqli_query($conn, $items_query);
              
              if (!$items_result) {
                throw new Exception(mysqli_error($conn));
              }

              echo "<strong>Order Items:</strong><br>";
              while($item = mysqli_fetch_assoc($items_result)) {
                echo htmlspecialchars($item['quantity']) . "x " . 
                     htmlspecialchars($item['product_name']) . 
                     ($item['flavor_name'] ? " - " . htmlspecialchars($item['flavor_name']) : "") .
                     ($item['customization_info'] ? "<br>Custom: " . htmlspecialchars($item['customization_info']) : "") .
                     " (₱" . number_format($item['subtotal_price'], 2) . ")<br>";
              }
              
              mysqli_free_result($items_result);
              echo "</td></tr>";
            }
            mysqli_free_result($result);
          } catch(Exception $e) {
            echo "<tr><td colspan='7'>Error fetching orders: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
          }
        ?>
      </tbody>
    </table>
  </div>

  <script>
    function updateStatus(selectElement, orderId) {
      const newStatus = selectElement.value;
      
      // Send AJAX request to update status
      fetch('update_order_status.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `order_id=${orderId}&status=${newStatus}`
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          alert(`Status for Order #${orderId} updated to "${newStatus}"`);
        } else {
          alert('Error updating order status');
          selectElement.value = selectElement.getAttribute('data-previous-value');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Error updating order status');
        selectElement.value = selectElement.getAttribute('data-previous-value');
      });

      selectElement.setAttribute('data-previous-value', newStatus);
    }

    function toggleOrderDetails(orderId) {
      const detailsRow = document.getElementById(`details-${orderId}`);
      detailsRow.classList.toggle('hidden');
    }

    function filterOrders() {
      const customerFilter = document.getElementById("searchCustomer").value.toLowerCase();
      const statusFilter = document.getElementById("filterStatus").value;
      const dateFilter = document.getElementById("filterDate").value;

      const rows = document.querySelectorAll("#ordersTable tbody tr:not(.order-items)");

      rows.forEach(row => {
        const customer = row.cells[1].textContent.toLowerCase();
        const date = row.cells[2].textContent.split(' ')[0]; // Get just the date part
        const status = row.cells[3].querySelector("select").value;

        const matchesCustomer = customer.includes(customerFilter);
        const matchesStatus = !statusFilter || status === statusFilter;
        const matchesDate = !dateFilter || date === dateFilter;

        row.style.display = (matchesCustomer && matchesStatus && matchesDate) ? "" : "none";
        
        // Hide details row if main row is hidden
        const orderId = row.cells[0].textContent.substring(1); // Remove the # from the order ID
        const detailsRow = document.getElementById(`details-${orderId}`);
        if (detailsRow) {
          detailsRow.style.display = "none";
        }
      });
    }
  </script>

</body>
</html>