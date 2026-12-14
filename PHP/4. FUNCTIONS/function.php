<?php

// decleration
function welcome(){
    // jo kam hamne function se karwana ha wo {...} idher karna ha 
    echo "Aman is website dev";
}

// call
welcome();



echo "<br>";

// FUNCTION WITH PARAMETER 

function add($a , $b){       //===> $a and $b is parameter 
     echo $a + $b;
}

//call
add(5 , 5);    //===>  5 and 5 is the placevalue of parameter and this is argument 

echo "<br>";

// FUNCTION RETURN VALUE 

function multiply($x , $y){
     return $x * $y ;        // returning the value 
}

$result = multiply(4 , 5);      // $result = 20;
echo $result; 

echo "<br>";

// DEFAULT PARAMETER 

function greet($name = "guest"){
     echo "hello, $name..!";
}

   
greet();  // "hello, guest..!"

echo "<br>";

greet("Ali");  // "hello, Ali..!"

echo "<br>";
echo "<br>";
echo "<br>";


 function Orderpizza($size = "small" , $topping = "cheese" , $quantity = 1){
     echo "Order is:  $quantity and $size pizza with $topping  ";
 }

Orderpizza(); // default 

echo "<br>";

Orderpizza("LARGE", "olive" , 7); // apki choice 

echo "<br>";
echo "<br>";
echo "<br>";

// Pre-defined Function

$name = "aMaN KhAn";

echo strlen($name); // output 9

echo "<br>";

echo strtoupper($name); // AMAN KHAN

echo "<br>";

echo strtolower($name);  // aman khan

echo "<br>";
echo "<br>";
echo "<br>";
echo "<br>";
 
$fruits = ["banana", "apple","grapes","mango"];

echo count($fruits);

echo "<br>";
echo "<br>";

echo date("d 👌 M 😒 Y 🙄 D");




?>


