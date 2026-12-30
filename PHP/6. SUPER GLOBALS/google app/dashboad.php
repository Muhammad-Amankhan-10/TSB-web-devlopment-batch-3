<?php
session_start();

echo "Welcome " . $_SESSION['username'];
echo "<br>";
echo $_SESSION['email'];
?>