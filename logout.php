<?php
session_start();
$_SESSION = [];

if (ini_get("session.use_cookies")) {
    $cookieParams = session_get_cookie_params();
    setcookie(
        session_name(),
        "",
        time() - 42000,
        $cookieParams["path"],
        $cookieParams["domain"],
        $cookieParams["secure"],
        $cookieParams["httponly"]
    );
}

session_destroy();
?>

<!DOCTYPE html>
<html>
<head>
    <title>TechHub - Logged Out</title>
</head>
<body>
<main>
        <h1>You have been logged out</h1>
        <p>Thanks for visiting TechHub.</p>
        <a href="index.php">Back to Home</a>
        <a href="login.php">Log In Again</a>
</main>
</body>
</html>
