<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "daraz_clone";

// ডেটাবেস কানেকশন
$conn = mysqli_connect($host, $user, $pass, $dbname);

// কানেকশন চেক করা
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>