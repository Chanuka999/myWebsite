<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
   $test = "chanuka";

   function myFunction(){
    global $test;
    $localvar = "Hello world";

    return $test;
   }

   function my(){
    $x =10;
    echo $x;
   }

  // my();

   function counter() {
    static $count = 0;
    $count++;
    echo $count . "<br>";
}

  // counter();
  // counter();
  // counter();

   //echo myFunction();

   function greet($name) {
    echo "Hello " . $name;
    }

//greet("John");

  define("PI",3.14);
  define("Name","chanuka");
  define("IS_ADMIN",true);

  function test(){
    echo PI;
  }

  test();

?>
</body>
</html>