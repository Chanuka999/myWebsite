<?php

declare(strict_types=1);

function check_login_errors()
{
    if(isset($_SESSION["errors_login"])){
        $errors = $_SESSION["errors_login"];

        echo "<br>";

        foreach($errors as $error){
            echo '<p class="form-error">' .$error .'</p>';
        }

        unset($_SESSION['errors_login']);
    }
    else if(isset($_GET['login']) && $_GET['login'] === "success"){
        $username = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : '';
        echo '<p class="form-success">Login success! ' . ($username ? "Welcome, $username!" : "") . '</p>';
    }
}

?>