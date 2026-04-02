<?php
session_start();
include 'db_connection.php'; // PDO connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $dob = $_POST['dob'];
    $country = trim($_POST['country']);

    // Check if email exists
    $stmt = $pdo->prepare("SELECT * FROM userss WHERE email = :email");
    $stmt->execute(['email' => $email]);

    if ($stmt->rowCount() > 0) {
        echo "<script>alert('Email already registered!'); window.history.back();</script>";
        exit();
    }

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Insert into DB
    $stmt = $pdo->prepare("INSERT INTO userss (name, email, password, date_of_birth, country) 
                           VALUES (:name, :email, :password, :dob, :country)");
    $stmt->execute([
        'name' => $name,
        'email' => $email,
        'password' => $hashedPassword,
        'dob' => $dob,
        'country' => $country
    ]);

    echo "<script>alert('Signup successful! Please login.'); window.location.href='login.html';</script>";
}
