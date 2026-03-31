<?php
// ১. ডেটাবেস কানেকশন ফাইলটি ইমপোর্ট করা (অবশ্যই থাকতে হবে)
require_once 'db.php'; 

$message = ""; // সাকসেস বা এরর মেসেজ দেখানোর জন্য

if (isset($_POST['signup'])) {
    // ২. ইনপুট ডেটা নেওয়া এবং সিকিউর করা (SQL Injection ঠেকানোর জন্য)
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $shop = mysqli_real_escape_string($conn, $_POST['shop']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // পাসওয়ার্ড এনক্রিপ্ট করা

    // ৩. চেক করা যে এই ইমেইল দিয়ে আগে অ্যাকাউন্ট খোলা হয়েছে কি না
    $checkEmail = mysqli_query($conn, "SELECT * FROM sellers WHERE email='$email'");
    
    if (mysqli_num_rows($checkEmail) > 0) {
        $message = "<div class='error-msg'>Error: Email already registered!</div>";
    } else {
        // ৪. ডেটাবেসে ডেটা ইনসার্ট করা
        $query = "INSERT INTO sellers (seller_name, shop_name, email, password) VALUES ('$name', '$shop', '$email', '$password')";
        
        if (mysqli_query($conn, $query)) {
            // ৫. সফল হলে লগইন পেজে পাঠিয়ে দেওয়া
            header("Location: login.php?signup_success=1");
            exit();
        } else {
            $message = "<div class='error-msg'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daraz Seller Center | Sign Up</title>
    <style>
        /* প্রফেশনাল CSS ডিজাইন */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #eff0f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 20px; }
        .signup-container { background: #fff; width: 450px; padding: 40px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .logo { text-align: center; margin-bottom: 10px; }
        .logo h2 { color: #f85606; font-size: 32px; font-weight: bold; }
        h3 { color: #424242; margin-bottom: 25px; font-weight: 500; text-align: center; }
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; margin-bottom: 5px; color: #757575; font-size: 14px; }
        .input-group input { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; outline: none; transition: 0.3s; font-size: 14px; }
        .input-group input:focus { border-color: #f85606; }
        .signup-btn { width: 100%; background: #f85606; color: white; border: none; padding: 12px; border-radius: 4px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; margin-top: 10px; }
        .signup-btn:hover { background: #d34805; }
        .footer-text { text-align: center; margin-top: 20px; font-size: 14px; color: #757575; }
        .footer-text a { color: #f85606; text-decoration: none; font-weight: 500; }
        .error-msg { color: #d32f2f; background: #ffcdd2; padding: 10px; border-radius: 4px; margin-bottom: 15px; font-size: 14px; text-align: center; }
    </style>
</head>
<body>

<div class="signup-container">
    <div class="logo"><h2>daraz</h2></div>
    <h3>Create Seller Account</h3>

    <!-- সাকসেস বা এরর মেসেজ প্রদর্শন -->
    <?php echo $message; ?>

    <form method="POST" action="">
        <div class="input-group">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Enter your full name" required>
        </div>
        <div class="input-group">
            <label>Shop Name</label>
            <input type="text" name="shop" placeholder="Enter your shop name" required>
        </div>
        <div class="input-group">
            <label>Email Address</label>
            <input type="email" name="email" placeholder="Enter your email" required>
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Create a strong password" required>
        </div>
        
        <button type="submit" name="signup" class="signup-btn">CREATE ACCOUNT</button>
    </form>

    <div class="footer-text">
        Already have an account? <a href="login.php">Login here</a>
    </div>
</div>

</body>
</html>