<?php
session_start();
require "db.php";

$articles = $conn->query("SELECT title, content FROM articles ORDER BY id DESC");
if (!$articles) die("Could not load articles: " . $conn->error);
?>

<!DOCTYPE html>
<html>
<head>
    <title>TechHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar">
<div class="container">
    <a class="navbar-brand" href="index.php">TechHub</a>
    <div>
        <a href="index.php" class="text-dark me-3">Home</a>
        <?php if (isset($_SESSION["user_id"])): ?>
            <a href="publish.php" class="text-dark me-3">Publish Article</a>
            <a href="profile.php" class="text-dark me-3">Profile</a>
            <a href="logout.php" class="text-dark ms-3">Log Out</a>
        <?php else: ?>
            <a href="login.php" class="text-dark me-3">Login</a>
            <a href="signup.php" class="text-dark">Sign Up</a>
        <?php endif; ?>
    </div>
</div>
</nav>

<main class="container mt-5">
    <h1 class="text-center">Welcome to Tech News</h1>
    <p class="text-center">Read the latest technology news and be updated.</p>
    <div class="row row-cols-2 g-4 mt-4">
        
    <div class="col"><div class="card h-100">
            <img src="images/technology.jpg" class="card-img-top" alt="Technology circuit board">
            <div class="card-body"><h5>Latest Technology News</h5>
            <p>New laptops are becoming faster and more powerful, with lighter designs, stronger processors, and better battery life. Manufacturers are improving 
                AI features and cooling systems to make everyday work and gaming smoother. These upgrades are helping users get more performance from thinner and more portable devices.</p></div>
        </div></div>
        
        <div class="col"><div class="card h-100">
            <img src="images/iphone.jpg" class="card-img-top" alt="Smartphone">
            <div class="card-body"><h5>Latest iPhone News</h5>
            <p>New iPhones have improved cameras and battery life, giving users clearer photos and longer daily use. Apple continues to refine performance, display quality, 
                and connectivity for a more seamless experience. These updates make the latest models more appealing for photography, work, and entertainment.</p></div>
        </div></div>
        
        
        <?php while ($article = $articles->fetch_assoc()): ?>
            <div class="col-md-4"><div class="card h-100"><div class="card-body">
                <h5><?php echo htmlspecialchars($article["title"]); ?></h5>
                <p><?php echo nl2br(htmlspecialchars($article["content"])); ?></p>
            </div></div></div>
        
            <?php endwhile; ?>
    </div>
</main>
</body>
</html>