<?php
session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require "db.php";
    $email = $_POST["email"];
    $password = $_POST["password"];
    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($id, $name, $hash);
    if ($stmt->fetch() && password_verify($password, $hash)) {
        $_SESSION["user_id"] = $id;
        $_SESSION["user_name"] = $name;
        header("Location: index.php");
        exit;
    }
    $message = "Email or password is incorrect.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>TechHub - Login</title>
</head>
<body>
<main>
        <h1>Login</h1>
        <?php if ($message !== ""): ?><p><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
        <form action="login.php" method="post">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required>
            <br>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
            <br>
            <button type="submit">Login</button>
            <p>Don't have an account? <a href="signup.php">Sign Up</a></p>
        </form>
</main>
</body>
</html>
