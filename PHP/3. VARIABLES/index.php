<?php

        // VARIABLES AND DATATYPES 

$name = "ali";   // string
$num = "34";   // string

$age = 18;       // integer  -- whole number 
$price = 500.50;   // float

$a = true;         // boolean

$bikes = ["kawasaki","honda", "ducati"];  //Array
print_r($bikes);

$x = null;  // null

echo $price; // 500.50 
echo "<br>";
echo $name;   
echo "<br>";
echo $a; 
echo "<br>";
echo $x;


/* Variable ka naam $ sign se start hona chahiye.
   Variable name letter ya underscore _ se start ho sakta hai.
   Variable name number se start nahi ho sakta.
   Variable name mein spaces allowed nahi hain.
   Variable names mein letters, numbers aur underscore use kar sakte hain.
   PHP variable names case-sensitive hote hain. `                       */

$name = "ali";  // valid variable name

$Name = "Ali";   // valid variable name
echo $Name;  // Ali

$name1 = "ali";  // valid variable name

$_name1 = "ali";  // valid variable name

$_name_1 = "ali";  // valid variable name

$student_name = "ali";  // valid variable name
