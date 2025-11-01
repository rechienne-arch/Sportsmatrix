<?php
include "conn.php";
session_start();

$message = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $error = "Please enter your email.";
    } else {
        // Check if user exists
        $check = $con->prepare("SELECT user_id FROM tbl_user WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Generate temporary password
            $temp_password = substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789'), 0, 8);
            $hashed = password_hash($temp_password, PASSWORD_DEFAULT);

            // Update DB
            $update = $con->prepare("UPDATE tbl_user SET password = ?, is_temp = 1 WHERE user_id = ?");
            $update->bind_param("si", $hashed, $user['user_id']);

            if ($update->execute()) {
                $message = "✅ Temporary password generated successfully!";
                $temp_display = "Your temporary password is: <strong>$temp_password</strong><br>Use this to log in, then change your password.";
            } else {
                $error = "Error updating password.";
            }
        } else {
            $error = "No account found with that email.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<style>
body {
    background: url('chmsubg.jpg') no-repeat center center fixed;
    background-size: cover;
    font-family: Arial, sans-serif;
}
.container {
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    background-color: rgba(0,0,0,0.3);
}
.box {
    backdrop-filter: blur(25px);
    padding: 3em 2em;
    border: 2px solid #b5afaf;
    border-radius: 15px;
    width: 400px;
    color: #fff;
    box-shadow: 0 0 10px rgba(255,255,255,0.2);
}
h2 { text-align: center; margin-bottom: 1em; }
input[type=text], input[type=submit] {
    width: 100%; padding: 10px; margin: 10px 0;
    border-radius: 25px; border: 2px solid #b5afaf;
    outline: none; font-size: 16px;
}
input[type=submit] {
    background: #fff6f6; color: #000; cursor: pointer; font-weight: 600;
}
input[type=submit]:hover { background: #b9b9b9; }
.message { color: lime; text-align:center; font-weight:bold; }
.error { color: red; text-align:center; font-weight:bold; }
.back-btn {
    background-color: #b5afaf;
    border-radius: 7px;
    font-size: 15px;
    padding: 3px 10px;
    font-weight: bold;
    position: absolute;
    top: 10px;
    left: 10px;
    cursor: pointer;
}
</style>
</head>
<body>
<div class="container">
    <div class="box">
        <button class="back-btn" onclick="window.location.href='login.php'"><<</button>
        <h2>Forgot Password</h2>
        <form method="POST">
            <input type="text" name="email" placeholder="Enter your email" required>
            <input type="submit" value="Reset Password">
        </form>
        <?php if (!empty($message)) echo "<div class='message'>$message<br>$temp_display</div>"; ?>
        <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>
    </div>
</div>
</body>
</html>
