<?php
require 'db_connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $new_password = password_hash($_POST['new_password'], PASSWORD_BCRYPT);

    // Update password in the database
    $stmt = $pdo->prepare("UPDATE userss SET password = ?, otp = NULL, otp_expiry = NULL WHERE email = ?");
    $stmt->execute([$new_password, $email]);

    echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Password Reset Successful</title>
    <link rel='icon' href='./assets/logo.png' />

    <style>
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

.container {
    background-color: #181818;
    width: 400px;
    border-radius: 8px;
    padding: 40px;
    text-align: center;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.8);
}

h1 {
    color: #1DB954; /* Spotify green */
    margin-bottom: 25px;
    font-size: 28px;
}

.input-group {
    margin-bottom: 20px;
    text-align: left;
    position: relative;
}

.input-group input {
    width: 100%;
    padding: 12px 40px 12px 12px;
    border: none;
    border-radius: 4px;
    font-size: 14px;
    background: #282828;
    color: #fff;
    transition: all 0.2s ease-in-out;
}

.input-group input:focus {
    outline: none;
    border: 1px solid #1DB954;
    box-shadow: 0 0 5px #1DB954;
}

.password-toggle {
    cursor: pointer;
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
    color: #aaa;
    transition: color 0.2s;
}

.password-toggle:hover {
    color: #1DB954;
}

.btn {
    background-color: #1DB954;
    color: #fff;
    border: none;
    padding: 12px;
    width: 100%;
    border-radius: 25px;
    font-size: 16px;
    cursor: pointer;
    margin-top: 10px;
    transition: background-color 0.3s, transform 0.2s;
}

.btn:hover {
    background-color: #1ed760;
    transform: scale(1.02);
}

a {
    display: inline-block;
    margin-top: 20px;
    color: #1DB954;
    text-decoration: none;
    font-size: 14px;
}

a:hover {
    text-decoration: underline;
}

    </style>
</head>
<body>
   <div class='container'>
    <div class='success-message'>
        Password reset successfully!
    </div>
    <a href='login.html' class='btn'>Go to Login</a>
</div>

</body>
</html>";
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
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
            width: 380px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 625);
            animation: fadeIn 0.8s ease-in-out;
        }

        /* Title */
        .container h1 {
            margin-bottom: 25px;
            font-size: 24px;
            color: #1DB954;
        }

        /* Input group */
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group input {
            width: 90%;
            padding: 12px 40px 12px 15px;
            background: #2a2a2a;
            border: 1px solid #333;
            border-radius: 8px;
            color: #fff;
            font-size: 14px;
            outline: none;
            transition: border 0.3s ease;
        }

        .input-group input:focus {
            border: 1px solid #1DB954;
            background: #1f1f1f;
        }

        /* Password toggle (eye icon) */
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #aaa;
            font-size: 16px;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: #1DB954;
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

        /* Fade-in animation */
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
        <h1>Reset Password</h1>
        <form action="reset_password.php" method="POST">
            <div class="input-group">
                <input type="hidden" name="email" value="<?= htmlspecialchars($_GET['email']) ?>">
                <input type="password" name="new_password" id="new_password" placeholder="Enter New Password" required>
                <span class="password-toggle" onclick="togglePassword('new_password')">👁</span>
            </div>
            <div class="input-group">
                <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm New Password" required>
                <span class="password-toggle" onclick="togglePassword('confirm_password')">👁</span>
            </div>
            <button type="submit" class="btn">Reset Password</button>
        </form>
    </div>
    <script>
        // Function to toggle the password visibility
        function togglePassword(fieldId) {
            const passwordField = document.getElementById(fieldId);
            if (passwordField.type === "password") {
                passwordField.type = "text";
            } else {
                passwordField.type = "password";
            }
        }
    </script>
</body>

</html>