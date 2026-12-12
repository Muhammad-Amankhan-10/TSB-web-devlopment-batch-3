<?php

/* Variable Scope ka matlab hai ke hum apne variable ko PHP code mein 
    kahan access ya use kar sakte hain.

PHP mein variables ki 3 main scopes hoti hain:
1. Local Scope
2. Global Scope
3. Static Scope   */



/*  LOCAL VARIABLE 

    Jo variable kisi function ke andar create hota hai,
     usay Local Variable kehte hain.

Is variable ko sirf usi function ke andar access kar sakte hain. */

function name(){
  $nam = "Name is Aman";
  echo $nam;
}
name();     //  1
echo '<br>';
name();     //  2

/* Global Scope

Jo variable function ke bahar create hota hai, 
usay Global Variable kehte hain.

Function ke andar global variable access karne ke liye 
global keyword use karte hain.

*/

echo "<br>";

$name = "mirzaa Aman baig nakhbandi chishti 
          ayubi sarwardi khandani sulemani damat barakatul alia";

function myareeb(){
  global $name;
  echo $name;
}

myareeb();


echo "<br>";
/* Static Scope
Static variable ki value function execute hone ke baad bhi preserve rehti hai.

Normal local variable dobara function call hone par dobara initialize hota hai, 
lekin static variable apni previous value remember rakhta hai.
*/


function counter() {
    static $ginti = 0;

    $ginti++;   // increment operator (++)

    echo $ginti;
}

counter();  // 1
counter();   // 2
counter();   // 3 

?>