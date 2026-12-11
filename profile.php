<?php
session_start();
require "db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_SESSION["user_id"];
$message = "";

if (isset($_POST["update"])) {
    $name = $_POST["name"];
    $email = $_POST["email"];

    $sql = $conn->prepare("UPDATE users SET name=?, email=? WHERE id=?");
    $sql->bind_param("ssi", $name, $email, $id);

    if ($sql->execute()) {
        $_SESSION["user_name"] = $name;
        $message = "Profile updated successfully!";
    } else {
        $message = "Error updating profile.";
    }
}

$sql = $conn->prepare("SELECT name, email FROM users WHERE id=?");
$sql->bind_param("i", $id);
$sql->execute();
$sql->bind_result($name, $email);
$sql->fetch();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile - TechHub</title>
</head>
<body>
<nav><a href="index.php">Home</a> | <a href="publish.php">Publish Article</a> | <a href="profile.php">Profile</a> | <a href="logout.php">Log Out</a></nav>
<main>
        <h1>My Profile</h1>
        <?php if ($message !== ""): ?><p><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
        <form method="post">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
            <br>
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            <br>
            <button type="submit" name="update">Update Profile</button>
        </form>
</main>
</body>
</html>