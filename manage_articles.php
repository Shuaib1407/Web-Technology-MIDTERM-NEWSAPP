
<?php
session_start();
include "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Update article
if (isset($_POST["update"])) {
    $id = $_POST["id"];
    $title = $_POST["title"];
    $content = $_POST["content"];

    $sql = "UPDATE articles SET title='$title', content='$content'
            WHERE id='$id' AND user_id='$user_id'";

    if ($conn->query($sql)) {
        echo "Article updated successfully!";
    }
}

// Delete article
if (isset($_POST["delete"])) {
    $id = $_POST["id"];

    $sql = "DELETE FROM articles
            WHERE id='$id' AND user_id='$user_id'";

    if ($conn->query($sql)) {
        echo "Article deleted successfully!";
    }
}

// Display articles
$sql = "SELECT * FROM articles WHERE user_id='$user_id'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Articles</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <h2>Manage Your Articles</h2>

    <a href="publish.php">Publish Article</a> |
    <a href="index.php">Home</a>

    <hr>

    <?php
    if ($result->num_rows > 0) {

        while ($row = $result->fetch_assoc()) {
    ?>

        <form method="post" class="mb-4">

            <input type="hidden" name="id"
                   value="<?php echo $row['id']; ?>">

            <label>Title</label>

            <input type="text" name="title"
                   class="form-control mb-2"
                   value="<?php echo htmlspecialchars($row['title']); ?>"
                   required>

            <label>Article</label>

            <textarea name="content" class="form-control mb-2"
                      rows="4" required><?php
                echo htmlspecialchars($row['content']);
            ?></textarea>

            <button type="submit" name="update">
                Update
            </button>

            <button type="submit" name="delete"
                    onclick="return confirm('Delete this article?')">
                Delete
            </button>

        </form>

        <hr>

    <?php
        }

    } else {
        echo "No articles published yet.";
    }
    ?>

</div>

</body>
</html>

