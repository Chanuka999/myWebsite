<?php

require_once 'includes/config_session.inc.php';
require_once 'includes/signup_view_inc.php';
require_once 'includes/login.view.inc.php';



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & SignUp</title>
    
    <style>
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            box-sizing: border-box;
        }

     
        form {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 350px;
            margin-bottom: 40px;
            display: flex;
            flex-direction: column;
            gap: 15px; 
        }

      
        h3 {
            margin: 0 0 5px 0;
            color: #333333;
            font-size: 24px;
            text-align: center;
            width: 100%;
            max-width: 350px;
        }

    
        input[type="text"], 
        input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 15px;
            background-color: #f9f9f9;
            box-sizing: border-box;
            transition: all 0.3s ease;
        }

    
        input[type="text"]:focus, 
        input[type="password"]:focus {
            border-color: #4a90e2;
            background-color: #ffffff;
            outline: none;
            box-shadow: 0 0 5px rgba(74, 144, 226, 0.2);
        }

     
        button {
            width: 100%;
            padding: 12px;
            background-color: #4a90e2;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        
        button:hover {
            background-color: #357abd;
        }
    </style>
    </head>
<body>

    <h3>
        <?php
          if(!isset($_SESSION["user_id"])){
            ?>
            <h3>Login</h3>
    <form action="./includes/login.inc.php" method="post">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="pwd" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
            <?php
          }

        ?>
    </h3>

    

    <?php
     check_login_errors();

    ?>

    <h3>SignUp</h3>
    <form action="./includes/signup.inc.php" method="post">
       <?php

            signup_inputs();
        ?>
        <button type="submit">SignUp</button>
    </form>

    <?php
     check_signup_errors();



    ?>

    <h3>Logout</h3>
    <form action="./includes/logout.inc.php" method="post">
      
        <button type="submit">Logout</button>
    </form>

</body>
</html>