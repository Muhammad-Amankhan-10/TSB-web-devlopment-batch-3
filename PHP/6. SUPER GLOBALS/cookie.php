<?php


/* $cookie_name = "username"; // cookie ka nam 
     $cookie_value = "Areeb";   // cookie ki value 

     // setcookie( cookie ka nam   ,  cookie value    ,  time     ,      )

     setcookie(   $cookie_name ,  $cookie_value  ,  time() + 30  ,  "/");
  
     echo $_COOKIE[$cookie_name]; */


?>




<?php
// Form submit hone par cookie set hogi
if ($_SERVER["REQUEST_METHOD"] == "POST") {

   $name = $_POST["name"];

   // Cookie 1 hour ke liye save hogi
   setcookie("username", $name, time() + 3600, "/");

   // Page refresh
   header("Location: index.php");
   exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>PHP Cookies Form</title>
</head>

<body>

   <h2>PHP Cookie Example</h2>

   <form method="POST" action="cookie.php">

      <label>Enter Your Name:</label>
      <input type="text" name="name" required>

      <button type="submit">Submit</button>

   </form>

   <hr>
</body>

</html>