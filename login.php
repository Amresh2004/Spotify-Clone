<?php
session_start();
include 'db_connection.php';

// Admin credentials (optional)
$admin_email = "amreshwarad1234@gmail.com";
$admin_password = "@Amresh1234@";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Admin check
    if ($email == $admin_email && $password == $admin_password) {
        $_SESSION['admin'] = true;
        echo "<script>alert('Admin login successful!'); window.location.href='admin_dashboard.php';</script>";
        exit();
    }

    // Check user
    $stmt = $pdo->prepare("SELECT * FROM userss WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];

        echo "<script>alert('Login successful!'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Invalid email or password'); window.history.back();</script>";
    }
}
