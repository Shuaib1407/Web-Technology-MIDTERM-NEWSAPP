<?php
session_start();
$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    require "db.php";
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];

    if ($password !== $_POST["confirm_password"]) {
        $message = "Passwords do not match.";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt->bind_param("sss", $name, $email, $hash);
        if ($stmt->execute()) {
            $_SESSION["user_id"] = $stmt->insert_id;
            $_SESSION["user_name"] = $name;
            header("Location: index.php");
            exit;
        }
        $message = $stmt->errno === 1062 ? "Email already registered." : $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>TechHub - Sign Up</title>
</head>
<body>
<main>
        <h1>Sign Up</h1>
        <?php if ($message !== ""): ?><p><?php echo htmlspecialchars($message); ?></p><?php endif; ?>
        <form action="signup.php" method="post">
            <label for="name">Name</label>
            <input id="name" name="name" type="text" required>
            <br>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required>
            <br>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
            <br>
            <label for="confirm_password">Confirm Password</label>
            <input id="confirm_password" name="confirm_password" type="password" required>
            <br>
            <button type="submit">Sign Up</button>
            <p>Already have an account? <a href="login.php">Login</a></p>
        </form>
</main>
</body>
</html>
