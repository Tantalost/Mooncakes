<?php
// Database connection
$host = 'localhost';
$dbname = 'portfolio_comments';
$username = 'root'; // Change to your database username
$password = ''; // Change to your database password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Could not connect to the database: " . $e->getMessage());
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['comment'])) {
    $name = htmlspecialchars(trim($_POST['name']));
    $comment = htmlspecialchars(trim($_POST['comment']));
    
    if (!empty($name) && !empty($comment)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO comments (name, comment) VALUES (:name, :comment)");
            $stmt->execute(['name' => $name, 'comment' => $comment]);
            
            // Redirect to prevent form resubmission
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit();
        } catch (PDOException $e) {
            $error = "Error saving comment: " . $e->getMessage();
        }
    } else {
        $error = "Name and comment are required.";
    }
}

// Get existing comments
try {
    $stmt = $pdo->query("SELECT * FROM comments ORDER BY created_at DESC");
    $comments = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $comments = [];
    $error = "Error loading comments: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Portfolio</title>
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Segoe UI', sans-serif;
    }

    body {
      margin: 0;
      padding: 40px;
      background-color: #03675b;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      width: 800px;
      border-radius: 10px;
      padding: 20px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 20px;
    }

    .header {
      grid-column: span 2;
      display: flex;
      align-items: center;
      background-color: #f8fffe;
      border-radius: 10px;
      padding: 20px 20px;
      padding-left: 25%;
    }

    .profile-pic {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      border: 3px solid #333;
      object-fit: cover;
      margin-right: 20px;
    }

    .name-info {
      display: flex;
      flex-direction: column;
    }

    .name-info h2 {
      margin: 0;
      font-weight: bold;
    }

    .name-info p {
      margin: 2px 0;
      font-style: italic;
      font-size: 14px;
    }

    .section {
      background-color: #f8fffe;
      padding: 20px;
      border-radius: 10px;
      min-height: 250px;
    }

    .section h3 {
      text-align: center;
      margin-top: 0;
      font-weight: bold;
      color: #03675b;
    }

    .bio p, .projects p {
      font-size: 14px;
      line-height: 1.5;
      text-align: justify;
    }

    .projects img {
      display: block;
      margin: 0 auto;
      width: 150px;
    }

    .projects a {
      display: block;
      text-align: center;
      font-weight: bold;
      margin-top: 10px;
      color: #03675b;
      text-decoration: none;
    }

    .projects a:hover {
      text-decoration: underline;
    }

    .comment-box {
      grid-column: span 2;
      background-color: #f8fffe;
      border-radius: 10px;
      padding: 20px;
    }

    .comment-box label {
      font-weight: bold;
      color: #03675b;
    }

    .comment-box input, 
    .comment-box textarea {
      width: 100%;
      padding: 10px;
      margin-top: 10px;
      margin-bottom: 20px;
      border-radius: 5px;
      border: 1px solid #03675b;
      font-size: 14px;
    }

    .comment-box button {
      background-color: #03675b;
      padding: 10px 20px;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
      color: #f8fffe;
      font-size: 14px;
    }

    .comment-box button:hover {
      background-color: #024c43;
    }

    .comment-list {
      margin-top: 20px;
      border-top: 1px solid #03675b;
      padding-top: 20px;
    }

    .comment {
      background-color: #e8f3f1;
      padding: 15px;
      border-radius: 5px;
      margin-bottom: 15px;
      border-left: 3px solid #03675b;
    }

    .comment-name {
      font-weight: bold;
      color: #03675b;
      margin-bottom: 5px;
    }

    .comment-text {
      font-size: 14px;
      line-height: 1.4;
    }

    .comment-date {
      font-size: 12px;
      color: #666;
      margin-top: 5px;
      text-align: right;
    }

    .error {
      color: #e74c3c;
      font-size: 14px;
      margin-bottom: 15px;
      text-align: center;
    }

    @media (max-width: 850px) {
      .container {
        width: 100%;
        grid-template-columns: 1fr;
      }
      
      .header, .comment-box {
        grid-column: span 1;
      }
    }

    @media (max-width: 500px) {
      body {
        padding: 20px;
      }
      
      .header {
        flex-direction: column;
        text-align: center;
      }
      
      .profile-pic {
        margin-right: 0;
        margin-bottom: 15px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <img src="jayna_profile.png" alt="Profile" class="profile-pic" />
      <div class="name-info">
        <h2>SAHIBUL, JAYNA L.</h2>
        <p>BS Information Technology</p>
        <p>Western Mindanao State University</p>
      </div>
    </div>

    <div class="section bio">
      <h3>BIO</h3>
      <p>Good day! I am a second-year Information Technology student at Western Mindanao State University.</p>
      <p>I have hands-on experience in developing web-based systems using HTML, CSS, JavaScript, PHP, and SQL. I am proficient in implementing CRUD functionalities to manage data efficiently and have a solid understanding of front-end and back-end development processes. My academic background and practical projects have equipped me with the skills and discipline necessary to contribute effectively to a professional development team.</p>
    </div>

    <div class="section projects">
      <h3>PROJECTS</h3>
      <img src="taskflow-logo.png" alt="Taskflow Logo"/>
      <a href="https://taskflow.x10.mx/" target="_blank">https://taskflow.x10.mx/</a>
      <p>This project is a collaborative effort to develop a freelancing platform that connects clients with skilled freelancers across various fields such as graphic design, writing, programming, and virtual assistance. The website allows users to create accounts, post job listings, submit proposals, and manage ongoing projects.</p>
    </div>

    <div class="comment-box">
      <form method="post">
        <?php if (isset($error)): ?>
          <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <label for="name"><strong>NAME</strong></label>
        <input type="text" id="name" name="name" placeholder="Enter your name" required>

        <label for="comment"><strong>COMMENT</strong></label>
        <textarea id="comment" name="comment" rows="4" placeholder="Leave a comment" required></textarea>

        <button type="submit">LEAVE A COMMENT</button>
      </form>

      <div class="comment-list">
        <h3>RECENT COMMENTS</h3>
        <?php if (!empty($comments)): ?>
          <?php foreach ($comments as $comment): ?>
            <div class="comment">
              <div class="comment-name"><?php echo htmlspecialchars($comment['name']); ?></div>
              <div class="comment-text"><?php echo htmlspecialchars($comment['comment']); ?></div>
              <div class="comment-date"><?php echo date('M j, Y g:i a', strtotime($comment['created_at'])); ?></div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p>No comments yet. Be the first to comment!</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>