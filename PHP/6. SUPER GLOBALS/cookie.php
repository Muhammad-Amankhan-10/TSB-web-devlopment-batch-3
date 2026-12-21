<?php


     $cookie_name = "username";
     $cookie_value = "Areeb";

    setcookie(   $cookie_name ,  $cookie_value  ,  time() + 30  ,  "/");
  
   echo $_COOKIE[$cookie_name];
?>