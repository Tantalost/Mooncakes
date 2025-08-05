<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Product Management</title>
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

    .content-wrapper {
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

    h2 {
      color: #7AB2B2;
      margin-bottom: 15px;
    }

    form,
    .category-management {
      background: #ffffff;
      padding: 20px;
      border-radius: 12px;
      margin-bottom: 30px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }

    input[type="text"],
    input[type="number"],
    select,
    textarea {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border-radius: 8px;
      border: 1px solid #ccc;
    }

    input[type="file"] {
      margin-top: 5px;
    }

    .form-group {
      margin-bottom: 15px;
    }

    .button-group {
      margin-top: 15px;
    }

    button {
      padding: 10px 16px;
      background-color: #7AB2B2;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      margin-right: 10px;
    }

    .category-list {
      margin-top: 10px;
    }

    .category-item {
      background: #e1f4f4;
      padding: 8px;
      border-radius: 8px;
      display: inline-block;
      margin: 4px;
    }

    .category-item button {
      background: transparent;
      border: none;
      color: red;
      margin-left: 6px;
      cursor: pointer;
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

  <!-- MAIN CONTENT -->
  <div class="content-wrapper">
    <h2>Product Management</h2>
    <form id="cakeForm" enctype="multipart/form-data">
      <div class="form-group">
        <label for="name">Cake Name</label>
        <input type="text" id="name" required>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" rows="3"></textarea>
      </div>

      <div class="form-group">
        <label for="category">Category</label>
        <select id="category">
          <option value="birthday">Birthday</option>
          <option value="wedding">Wedding</option>
          <option value="custom">Custom</option>
        </select>
      </div>

      <div class="form-group">
        <label for="price">Price ($)</label>
        <input type="number" id="price" min="0" required>
      </div>

      <div class="form-group">
        <label for="quantity">Quantity</label>
        <input type="number" id="quantity" min="0">
      </div>

      <div class="form-group">
        <label for="status">Status</label>
        <select id="status">
          <option value="available">Available</option>
          <option value="out_of_stock">Out of Stock</option>
        </select>
      </div>

      <div class="form-group">
        <label for="image">Image Upload</label>
        <input type="file" id="image">
      </div>

      <div class="form-group">
        <label for="flavors">Flavors (comma-separated)</label>
        <input type="text" id="flavors" placeholder="e.g. Chocolate, Vanilla, Red Velvet">
      </div>

      <div class="form-group">
        <label for="sizes">Sizes (comma-separated)</label>
        <input type="text" id="sizes" placeholder="e.g. Small, Medium, Large">
      </div>

      <div class="form-group">
        <label for="customizations">Customization Options</label>
        <textarea id="customizations" rows="2" placeholder="e.g. Text on cake, color theme"></textarea>
      </div>

      <div class="button-group">
        <button type="submit">Save Cake</button>
        <button type="button" onclick="clearForm()">Clear</button>
      </div>
    </form>

    <h2>Manage Categories</h2>
    <div class="category-management">
      <input type="text" id="newCategory" placeholder="New category name">
      <button onclick="addCategory()">Add Category</button>
      <div class="category-list" id="categoryList"></div>
    </div>
  </div>

  <script>
    function clearForm() {
      document.getElementById("cakeForm").reset();
    }

    function addCategory() {
      const newCat = document.getElementById("newCategory").value.trim();
      if (newCat) {
        const list = document.getElementById("categoryList");
        const item = document.createElement("div");
        item.className = "category-item";
        item.innerHTML = `${newCat} <button onclick="removeCategory(this)">x</button>`;
        list.appendChild(item);
        document.getElementById("newCategory").value = "";
      }
    }

    function removeCategory(btn) {
      btn.parentElement.remove();
    }

    document.getElementById("cakeForm").addEventListener("submit", async function(e) {        e.preventDefault();                try {            const formData = new FormData(this);                        // Basic validation            if (!formData.get('name').trim()) {                throw new Error('Product name is required');            }            if (!formData.get('category')) {                throw new Error('Category is required');            }            if (!formData.get('price') || formData.get('price') <= 0) {                throw new Error('Valid price is required');            }            const response = await fetch('../php/add_product.php', {                method: 'POST',                body: formData            });            if (!response.ok) {                throw new Error(`HTTP error! status: ${response.status}`);            }            const data = await response.json();                        if (data.status === 'success') {                alert('Product added successfully!');                clearForm();                // Optionally reload the page to show the new product                window.location.reload();            } else {                throw new Error(data.message || 'Unknown error occurred');            }        } catch (error) {            console.error('Error:', error);            alert('Error: ' + error.message);        }    });
  </script>

</body>
</html>