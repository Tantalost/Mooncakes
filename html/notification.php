<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>MoonCakes Notifications</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      color: #333;
      background-image: url('home.png');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      background-repeat: no-repeat;
      min-height: 100vh;
    }

    /* Navigation Styles */
    .nav-container {
      width: 100%;
      position: fixed;
      top: 0;
      z-index: 100;
    }

    .top-nav {
      background-color: rgba(122, 178, 178, 0.95);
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
      white-space: nowrap;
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
      background-color: rgba(255, 255, 255, 0.9);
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
      background-color: rgba(205, 232, 229, 0.95);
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
      font-weight: 500;
    }

    .menu-item:hover {
      color: #7AB2B2;
    }

    .menu-item.active {
      color: #7AB2B2;
      border-bottom: 2px solid #7AB2B2;
    }

    /* Main Content */
    .content {
      margin-top: 120px;
      padding: 20px;
    }

    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      padding-bottom: 15px;
      border-bottom: 1px solid rgba(122, 178, 178, 0.3);
      background-color: rgba(255, 255, 255, 0.7);
      padding: 15px;
      border-radius: 8px;
    }

    .page-title {
      font-size: 24px;
      color: #7AB2B2;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }

    /* Facebook-style Notifications */
    .notifications-container {
      background-color: rgba(255, 255, 255, 0.85);
      border-radius: 8px;
      box-shadow: 0 1px 10px rgba(0,0,0,0.1);
      overflow: hidden;
    }

    .notification-header {
      padding: 15px;
      border-bottom: 1px solid rgba(122, 178, 178, 0.2);
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: rgba(255, 255, 255, 0.6);
    }

    .notification-title {
      font-size: 18px;
      font-weight: bold;
      color: #4D879C;
    }

    .notification-actions {
      display: flex;
      gap: 10px;
    }

    .notification-action {
      color: #7AB2B2;
      cursor: pointer;
      font-size: 14px;
      font-weight: 500;
      padding: 5px 10px;
      border-radius: 4px;
    }

    .notification-action.active {
      background-color: rgba(122, 178, 178, 0.1);
    }

    .notification-list {
      max-height: 600px;
      overflow-y: auto;
    }

    .notification-item {
      padding: 15px;
      border-bottom: 1px solid rgba(122, 178, 178, 0.1);
      display: flex;
      align-items: flex-start;
      cursor: pointer;
      transition: all 0.3s ease;
      background-color: rgba(255, 255, 255, 0.6);
    }

    .notification-item:hover {
      background-color: rgba(122, 178, 178, 0.1);
    }

    .notification-item.unread {
      background-color: rgba(122, 178, 178, 0.15);
    }

    .notification-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: #7AB2B2;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      flex-shrink: 0;
      box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .notification-content {
      flex: 1;
    }

    .notification-message {
      font-size: 14px;
      margin-bottom: 5px;
      line-height: 1.4;
    }

    .notification-time {
      font-size: 12px;
      color: #777;
    }

    .notification-type {
      display: inline-block;
      padding: 2px 8px;
      border-radius: 4px;
      font-size: 12px;
      margin-top: 5px;
      font-weight: 500;
    }

    .type-new-order {
      background-color: #ffddc1;
      color: #d35400;
    }

    .type-low-stock {
      background-color: #fff3b0;
      color: #f39c12;
    }

    .type-custom-request {
      background-color: #c3e6cb;
      color: #28a745;
    }

    button {
      background-color: #7AB2B2;
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 4px;
      cursor: pointer;
      transition: background-color 0.3s;
      font-weight: 500;
    }

    button:hover {
      background-color: #5d9c9c;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .top-nav {
        flex-direction: column;
        align-items: flex-start;
        padding: 15px;
      }

      .brand {
        margin-bottom: 15px;
      }

      .search-wrapper {
        position: static;
        transform: none;
        max-width: 100%;
        margin: 0;
      }

      .bottom-nav-content {
        padding: 12px 15px;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
      }

      .menu {
        gap: 15px;
      }

      .menu-item {
        font-size: 16px;
      }

      .content {
        margin-top: 160px;
      }
    }

    @media (max-width: 480px) {
      .menu {
        gap: 12px;
      }
      
      .notification-avatar {
        width: 35px;
        height: 35px;
        font-size: 14px;
      }
      
      .notification-message {
        font-size: 13px;
      }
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
          <li><a href="Notifications.html" class="menu-item active">Notifications</a></li>
          <li><a href="ReviewsAndFeedback.html" class="menu-item">Reviews & Feedback</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Content Area -->
  <div class="content">
    <div class="page-header">
      <h1 class="page-title">Notifications</h1>
      <div>
        <button id="markAllRead">Mark All as Read</button>
      </div>
    </div>

    <div class="notifications-container">
      <div class="notification-header">
        <div class="notification-title">Recent Notifications</div>
        <div class="notification-actions">
          <span class="notification-action active">All</span>
          <span class="notification-action">Unread</span>
        </div>
      </div>

      <div class="notification-list" id="notificationList">
        <!-- Notification Items -->
        <div class="notification-item unread">
          <div class="notification-avatar">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <div class="notification-content">
            <div class="notification-message">
              <strong>John Doe</strong> placed a new order (#ORD-1001) for Chocolate Fudge Cake
            </div>
            <div class="notification-time">10 minutes ago</div>
            <span class="notification-type type-new-order">New Order</span>
          </div>
        </div>

        <div class="notification-item unread">
          <div class="notification-avatar">
            <i class="fas fa-exclamation-triangle"></i>
          </div>
          <div class="notification-content">
            <div class="notification-message">
              <strong>Low stock</strong> alert for Red Velvet Cake (only 2 left)
            </div>
            <div class="notification-time">1 hour ago</div>
            <span class="notification-type type-low-stock">Low Stock</span>
          </div>
        </div>

        <div class="notification-item">
          <div class="notification-avatar">
            <i class="fas fa-birthday-cake"></i>
          </div>
          <div class="notification-content">
            <div class="notification-message">
              <strong>Sarah Johnson</strong> requested a custom cake for her anniversary
            </div>
            <div class="notification-time">3 hours ago</div>
            <span class="notification-type type-custom-request">Custom Request</span>
          </div>
        </div>

        <div class="notification-item">
          <div class="notification-avatar">
            <i class="fas fa-shopping-cart"></i>
          </div>
          <div class="notification-content">
            <div class="notification-message">
              <strong>Michael Brown</strong> placed a new order (#ORD-1000) for Cupcake Set
            </div>
            <div class="notification-time">Yesterday</div>
            <span class="notification-type type-new-order">New Order</span>
          </div>
        </div>

        <div class="notification-item">
          <div class="notification-avatar">
            <i class="fas fa-star"></i>
          </div>
          <div class="notification-content">
            <div class="notification-message">
              <strong>Emily Wilson</strong> left a 5-star review for your Chocolate Cake
            </div>
            <div class="notification-time">2 days ago</div>
            <span class="notification-type type-custom-request">Review</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Font Awesome for icons -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
  
  <script>
    // Mark all notifications as read
    document.getElementById('markAllRead').addEventListener('click', function() {
      const unreadNotifications = document.querySelectorAll('.notification-item.unread');
      unreadNotifications.forEach(notification => {
        notification.classList.remove('unread');
      });
      alert('All notifications marked as read');
    });
    
    // Filter notifications
    const notificationActions = document.querySelectorAll('.notification-action');
    notificationActions.forEach(action => {
      action.addEventListener('click', function() {
        notificationActions.forEach(a => a.classList.remove('active'));
        this.classList.add('active');
        
        const filter = this.textContent.trim();
        const notifications = document.querySelectorAll('.notification-item');
        
        notifications.forEach(notification => {
          if (filter === 'All') {
            notification.style.display = 'flex';
          } else if (filter === 'Unread') {
            if (notification.classList.contains('unread')) {
              notification.style.display = 'flex';
            } else {
              notification.style.display = 'none';
            }
          }
        });
      });
    });
  </script>
</body>
</html>