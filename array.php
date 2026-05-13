<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
   
    //   $fruits = [
    //     "Apple",  //0
    //     "Banana", //1
    //     "chery"  //2
    //   ];

     //remove element in array 
    // unset($fruits[0]);

     //$fruits[] = "Orange";
    //echo $fruits[3];

    $tasks = [
        "lundry" =>"Randitha",
       "trash" => "chanuka",
        "vacum" =>"kamal",
       "dishes" => "amal"
    ];
  $fruits = ["Apple","Banana","cherry"];
  $test = ["Mango","strawbery"];
  
  array_splice($fruits,2,0,$test);
  print_r($fruits);

  //array_push($fruits,"Mango");
    //sort($tasks);


 // print_r($fruits);
    ?>
</body>
</html>