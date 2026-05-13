<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/style.css"></link>
</head>
<body>
   <?php
   $bool = true;
   $a = 1;
   $b = 4;

   $result = match ($a) {
     1,3,5 => "Variable a is eual to one",
     2 => "Variable a is equal to two!"
     
   };

   echo $result;


    // switch($a){
    //     case 1:
    //         echo "The first case is correct";
    //         beak;
    //     case 2:
    //         echo "The second case is corect";
    //         break;
    //      case 3:
    //         echo "The third case is corect";
    //         break;
        
    //     default:
    //         echo "Non of the conditions are true!";
    // }


    // if($a < $b && !$bool){
    //    echo "first condition is true";
    // }
    // elseif($a < $b && !$bool){
    //      echo "second condition is true";
    // }
    
   ?>
   
</body>
</html>