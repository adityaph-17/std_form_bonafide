<?php
if (isset($_POST['login'])) {
    $username = htmlspecialchars($_POST['username']);
    $password = htmlspecialchars($_POST['password']);

    // Fixed login credentials
    $correctUsername = "admin";
    $correctPassword = "admin@123";

    // Check credentials
    if ($username === $correctUsername && $password === $correctPassword) {
        //echo "<h3>✅ Login successful! Welcome, admin.</h3>";
        header("Location: dashboard.php");
        exit;
    } else {
        echo "<h3 align= 'center'>❌ Invalid username or password.</h3>";
    }
}
