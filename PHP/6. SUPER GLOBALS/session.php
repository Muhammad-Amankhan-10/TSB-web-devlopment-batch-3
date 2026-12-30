<?php

session_start();   // session start karne ka function

$_SESSION['username'] = "Aman"; // session variable set karne ka function

$_SESSION['age'] = 20;

echo "Session Created Successfully";

echo "<br>";

session_start();   // new session start karne ka function


$_SESSION["username"] = "Aman";

$_SESSION["class"] = 12;

$_SESSION["city"] = "karachi";

echo $_SESSION["username"];   // Aman

echo "<br>";

echo $_SESSION["class"];     // 12

echo "<br>";

echo $_SESSION["city"];      // karachi 

echo "<br>";

?>
 