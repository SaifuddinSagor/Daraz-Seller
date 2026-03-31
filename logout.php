<?php
// ১. সেশন শুরু করা
session_start();

// ২. সেশনের সব ভেরিয়েবল মুছে ফেলা
$_SESSION = array();

// ৩. সেশন সম্পূর্ণভাবে ধ্বংস করা
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// ৪. লগইন কুকি (যদি থাকে) মুছে ফেলা
if (isset($_COOKIE['seller_email'])) {
    setcookie("seller_email", "", time() - 3600, "/");
}

// ৫. লগইন পেজে রিডাইরেক্ট করা (PHP পদ্ধতি)
header("Location: login.php");

// যদি কোনো কারণে PHP রিডাইরেক্ট কাজ না করে, তাহলে জাভাস্ক্রিপ্ট দিয়ে রিডাইরেক্ট করবে
echo "<script>window.location.href='login.php';</script>";
exit();
?>