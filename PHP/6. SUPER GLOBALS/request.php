<?php

// echo $_REQUEST['name'];



?>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_REQUEST['name'];

    if (empty($name)) {

        echo "Name is empty";

    } else {

        echo $name;
        
    }
}


?>