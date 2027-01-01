<?php
session_start();

// User login hone ke baad
$_SESSION['username'] = "Aman";

$_SESSION['email'] = "aman@gmail.com";

echo "Login Successful!";
?>