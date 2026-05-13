<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

     $string = "Hello world";
    // echo strpos($string,"o");
    echo strtolower($string);
    echo "<br>";
    echo substr($string,2,2);
    print_r(explode(" ", $string));
     echo "<br>";
    echo rand(1,100);
    echo date("Y-m-d H:i:s");

    ?> 
</body>
</html>