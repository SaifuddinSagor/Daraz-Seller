<?php
session_start();
include 'db.php';

if (isset($_COOKIE['seller_email'])) {
    $_SESSION['seller'] = $_COOKIE['seller_email'];
    header("Location: dashboard.php");
}

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = mysqli_query($conn, "SELECT * FROM sellers WHERE email='$email'");
    $seller = mysqli_fetch_assoc($result);

    if ($seller && password_verify($password, $seller['password'])) {
        $_SESSION['seller'] = $seller['email'];
        $_SESSION['seller_name'] = $seller['seller_name'];

        if (isset($_POST['remember'])) {
            setcookie("seller_email", $email, time() + (86400 * 30), "/"); 
        }
        header("Location: dashboard.php");
    } else {
        $error = "Invalid Email or Password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daraz Seller Center | Login</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #eff0f5; display: flex; justify-content: center; align-items: center; height: 100vh; }
        .login-container { background: #fff; width: 400px; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .logo { text-align: center; margin-bottom: 20px; }
        .logo h2 { color: #f85606; font-size: 28px; font-weight: bold; }
        h3 { color: #424242; margin-bottom: 25px; font-weight: 500; text-align: center; }
        .input-group { margin-bottom: 20px; }
        .input-group label { display: block; margin-bottom: 8px; color: #757575; font-size: 14px; }
        .input-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; outline: none; transition: 0.3s; }
        .input-group input:focus { border-color: #f85606; }
        .remember-me { display: flex; align-items: center; gap: 8px; font-size: 14px; color: #757575; margin-bottom: 20px; }
        .login-btn { width: 100%; background: #f85606; color: white; border: none; padding: 12px; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; }
        .login-btn:hover { background: #d34805; }
        .footer-text { text-align: center; margin-top: 20px; font-size: 14px; color: #757575; }
        .footer-text a { color: #f85606; text-decoration: none; font-weight: 500; }
        .error-msg { color: #d32f2f; background: #ffcdd2; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; text-align: center; }
    </style>
</head>
<body>

<div class="login-container">
    <div class="logo"><h2>daraz</h2></div>
    <h3>Seller Login</h3>

    <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>

    <form method="POST">
        <div class="input-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password" required>
        </div>
        <div class="remember-me">
            <input type="checkbox" name="remember" id="rem">
            <label for="rem">Remember Me</label>
        </div>
        <button type="submit" name="login" class="login-btn">LOGIN</button>
    </form>

    <div class="footer-text">
        New to Daraz? <a href="signup.php">Register as Seller</a>
    </div>
</div>

</body>
</html>