<?php


 $cookie_name = "username"; // cookie ka nam 
     $cookie_value = "Areeb";   // cookie ki value 

     // setcookie( cookie ka nam   ,  cookie value    ,  time     ,      )

     setcookie(   $cookie_name ,  $cookie_value  ,  time() + 30  ,  "/");
  
     echo $_COOKIE[$cookie_name]; 


?>





