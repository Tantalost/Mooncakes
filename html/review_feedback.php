<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Customer Reviews & Feedback</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: Arial, sans-serif;
      background-image: url('home.png');
      background-size: cover;
      background-position: center;
      background-attachment: fixed;
      background-repeat: no-repeat;
      min-height: 100vh;
      position: relative;
    }

    body::before {
      content: "";
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: rgba(244, 247, 250, 0.5);
      z-index: -1;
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
      padding: 30px;
      position: relative;
    }

    h2 {
      color: #7AB2B2;
      margin-bottom: 20px;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
    }

    .review-container {
      margin-bottom: 30px;
    }

    .review {
      background-color: rgba(255, 255, 255, 0.85);
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      padding: 20px;
      margin-bottom: 15px;
      opacity: 1;
      animation: fadeIn 0.5s forwards;
      backdrop-filter: blur(2px);
    }

    .review-header {
      display: flex;
      justify-content: space-between;
      margin-bottom: 10px;
    }

    .review-header h4 {
      margin: 0;
      font-size: 16px;
      color: #333;
    }

    .review-body p {
      color: #555;
      font-size: 14px;
      margin-bottom: 10px;
    }

    .review-footer {
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .review-footer button {
      padding: 8px 15px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.3s;
    }

    .approve-btn {
      background-color: #4ecca3;
      color: white;
    }

    .approve-btn:hover {
      background-color: #3db38d;
    }

    .hide-btn {
      background-color: #ff6b6b;
      color: white;
    }

    .hide-btn:hover {
      background-color: #e05555;
    }

    .reply-btn {
      background-color: #007bff;
      color: white;
    }

    .reply-btn:hover {
      background-color: #0069d9;
    }

    .reply-section {
      margin-top: 10px;
      display: none;
    }

    .reply-section textarea {
      width: 100%;
      padding: 8px;
      border-radius: 6px;
      border: 1px solid #ddd;
      font-size: 14px;
      margin-bottom: 8px;
    }

    @keyframes fadeIn {
      0% {
        opacity: 0;
      }
      100% {
        opacity: 1;
      }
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

      .content {
        margin-top: 160px;
        padding: 20px;
      }
    }

    @media (max-width: 480px) {
      .menu {
        gap: 12px;
      }
      
      .review-footer {
        flex-direction: column;
        gap: 10px;
      }
      
      .review-footer button {
        width: 100%;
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
          <li><a href="Notifications.html" class="menu-item">Notifications</a></li>
          <li><a href="ReviewsAndFeedback.html" class="menu-item active">Reviews & Feedback</a></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Main Content -->
  <div class="content">
    <h2>Customer Reviews & Feedback</h2>

    <div class="review-container" id="reviewContainer">
      <!-- Example Review -->
      <div class="review" id="review1">
        <div class="review-header">
          <h4>John Doe - 5 stars</h4>
          <span>2025-04-30</span>
        </div>
        <div class="review-body">
          <p>The Chocolate Fudge cake was absolutely delicious! I highly recommend it!</p>
        </div>
        <div class="review-footer">
          <button class="approve-btn" onclick="approveReview('review1')">Approve</button>
          <button class="hide-btn" onclick="hideReview('review1')">Hide</button>
          <button class="reply-btn" onclick="toggleReplySection('review1')">Reply</button>
        </div>
        <div class="reply-section" id="replySection-review1">
          <textarea placeholder="Write your reply here..." rows="4"></textarea><br>
          <button class="approve-btn" onclick="submitReply('review1')">Submit Reply</button>
        </div>
      </div>

      <div class="review" id="review2">
        <div class="review-header">
          <h4>Jane Smith - 3 stars</h4>
          <span>2025-04-29</span>
        </div>
        <div class="review-body">
          <p>The cake was good, but it took too long to arrive. Could be improved.</p>
        </div>
        <div class="review-footer">
          <button class="approve-btn" onclick="approveReview('review2')">Approve</button>
          <button class="hide-btn" onclick="hideReview('review2')">Hide</button>
          <button class="reply-btn" onclick="toggleReplySection('review2')">Reply</button>
        </div>
        <div class="reply-section" id="replySection-review2">
          <textarea placeholder="Write your reply here..." rows="4"></textarea><br>
          <button class="approve-btn" onclick="submitReply('review2')">Submit Reply</button>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Function to approve review
    function approveReview(reviewId) {
      const review = document.getElementById(reviewId);
      review.style.borderLeft = "5px solid #28a745";
      alert("Review approved!");
    }

    // Function to hide review
    function hideReview(reviewId) {
      const review = document.getElementById(reviewId);
      review.style.display = "none";
      alert("Review hidden!");
    }

    // Function to toggle the reply section
    function toggleReplySection(reviewId) {
      const replySection = document.getElementById(`replySection-${reviewId}`);
      replySection.style.display = replySection.style.display === "none" ? "block" : "none";
    }

    // Function to submit a reply to a review
    function submitReply(reviewId) {
      const replyText = document.querySelector(`#replySection-${reviewId} textarea`).value;
      if (replyText.trim() !== "") {
        alert("Reply submitted: " + replyText);
        document.querySelector(`#replySection-${reviewId} textarea`).value = "";
        document.getElementById(`replySection-${reviewId}`).style.display = "none";
      } else {
        alert("Please write a reply before submitting.");
      }
    }
  </script>

</body>
</html>