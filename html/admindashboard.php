<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Cake Admin Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
      min-height: 100vh;
      background-color: #f0fdfd;
    }

    .container {
      padding: 30px;
    }

    h1 {
      font-size: 32px;
      font-weight: bold;
      color: #7AB2B2;
      margin-bottom: 30px;
      text-shadow: 1px 1px 3px #00000020;
    }

    .dashboard-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      margin-bottom: 40px;
    }

    .card {
      background-color: rgba(255, 255, 255, 0.9);
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      text-align: center;
    }

    .charts-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 20px;
    }

    .chart-container {
      background-color: rgba(255, 255, 255, 0.9);
      padding: 20px;
      border-radius: 16px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }

    /* NAVBAR */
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

    /* Responsive adjustments */
    @media (max-width: 1024px) {
      .menu {
        gap: 20px;
      }
    }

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
    }

    @media (max-width: 480px) {
      .menu {
        gap: 12px;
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
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" stroke="#4D879C" stroke-width="2" viewBox="0 0 24 24">
              <path d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15z"/>
            </svg>
          </button>
        </div>
      </div>
    </div>

    <div class="bottom-nav">
      <div class="bottom-nav-content">
        <ul class="menu">
          <li><a href="admindashboard.php" class="menu-item">Dashboard</a></li>
          <li><a href="product_management.php" class="menu-item">Product Management</a></li>
          <li><a href="order_management.php" class="menu-item">Orders Management</a></li>
          <li><a href="#.php" class="menu-item">Customer Management</a></li>
          <li><a href="notifications.php" class="menu-item">Notifications</a></li>
          <li><a href="review_feedback.php" class="menu-item">Reviews & Feedback</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- DASHBOARD CONTENT -->
  <div class="container">
    <h1>Admin Dashboard</h1>
    <div class="dashboard-grid">
      <div class="card"><p>Total Orders</p><h2>1,245</h2></div>
      <div class="card"><p>Revenue</p><h2>₱25,430</h2></div>
      <div class="card"><p>Pending Orders</p><h2>32</h2></div>
      <div class="card"><p>Top-Selling Cake</p><h2>Chocolate Fudge</h2></div>
    </div>

    <div class="charts-grid">
      <div class="chart-container">
        <h3>Sales Over Time</h3>
        <canvas id="salesChart"></canvas>
      </div>
      <div class="chart-container">
        <h3>Popular Cake Types</h3>
        <canvas id="cakeChart"></canvas>
      </div>
    </div>
  </div>

  <!-- CHART.JS SCRIPT -->
  <script>
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    new Chart(salesCtx, {
      type: 'line',
      data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
        datasets: [{
          label: 'Monthly Sales',
          data: [500, 700, 800, 600, 950, 1100],
          backgroundColor: 'rgba(122, 178, 178, 0.2)',
          borderColor: '#7AB2B2',
          borderWidth: 2,
          fill: true,
          tension: 0.4
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: { beginAtZero: true }
        }
      }
    });

    const cakeCtx = document.getElementById('cakeChart').getContext('2d');
    new Chart(cakeCtx, {
      type: 'pie',
      data: {
        labels: ['Chocolate Fudge', 'Red Velvet', 'Vanilla Cream', 'Strawberry Shortcake'],
        datasets: [{
          data: [45, 25, 15, 15],
          backgroundColor: ['#7AB2B2', '#FFC3A1', '#FFD6EC', '#F7B267']
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: {
            position: 'bottom'
          }
        }
      }
    });
  </script>

</body>
</html>