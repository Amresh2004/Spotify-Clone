<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $otp = $_POST['otp'];

    // Verify OTP
    $stmt = $pdo->prepare("SELECT otp, otp_expiry FROM userss WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || $user['otp'] != $otp || strtotime($user['otp_expiry']) < time()) {
        die("Invalid or expired OTP!");
    }

    // Redirect to reset password page
    header("Location: reset_password.php?email=" . urlencode($email));
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
    <link rel="icon" href="./assets/logo.png" />

    <style>
        /* Background */
        body {
            margin: 0;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, #191414 0%, #1db954 50%, #121212 100%);
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Container */
        .container {
            background: #181818;
            padding: 40px;
            border-radius: 16px;
            text-align: center;
            width: 360px;
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.8);
            animation: fadeIn 0.8s ease-in-out;
        }

        /* Title */
        .container h1 {
            margin-bottom: 20px;
            font-size: 22px;
            color: #1DB954;
        }

        /* Input group */
        .input-group {
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            background: #2a2a2a;
            border: 1px solid #333;
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
            outline: none;
            transition: border 0.3s ease, box-shadow 0.3s ease;
        }

        .input-group input:focus {
            border-color: cyan;
            box-shadow: 0 0 8px cyan;
        }

        /* Button */
        .btn {
            width: 100%;
            padding: 12px;
            background: #1DB954;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: bold;
            color: #fff;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
        }

        .btn:hover {
            background: #1ed760;
            transform: scale(1.05);
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Verify OTP</h1>
        <form action="verify_otp.php" method="POST">
            <div class="input-group">
                <input type="hidden" name="email" value="<?= htmlspecialchars($_GET['email']) ?>">
                <input type="text" name="otp" id="otp" placeholder="Enter OTP" required>
            </div>
            <button type="submit" class="btn">Verify</button>
        </form>
    </div>
</body>

</html>