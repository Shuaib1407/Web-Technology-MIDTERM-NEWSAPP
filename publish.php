<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$message = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require "db.php";
    $title = $_POST["title"];
    $content = $_POST["content"];
    $user_id = $_SESSION["user_id"];
    $stmt = $conn->prepare("INSERT INTO articles (user_id, title, content) VALUES (?, ?, ?)");
    $stmt->bind_param("iss", $user_id, $title, $content);
    if ($stmt->execute()) {
        header("Location: index.php");
        exit;
    }
    $message = $stmt->error;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>TechHub - Publish Article</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h1 class="text-center">Publish an Article</h1>
    <p class="text-center"><a href="manage_articles.php">Edit or delete your published articles</a></p>
    <form class="col-md-6 mx-auto mt-4" action="publish.php" method="post">
        <label>Title</label>
        <input name="title" type="text" class="form-control mb-3" required>
        <label>Article</label>
        <textarea name="content" class="form-control mb-3" rows="6" required></textarea>
        <button class="btn border rounded">Publish</button>
        <p class="mt-3"><?php echo htmlspecialchars($message); ?></p>
    </form>
</div>
</body>
</html>
