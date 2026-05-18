<?php

$pwdSignUp = "chanuka";

$options = [
    'cost' =>12
];

$hashedPwd = password_hash($pwdSignUp,PASSWORD_BCRYPT,$options);

$pwdLogin = "chanuka2";

if(password_verify($pwdLogin,$hashedPwd)){
    echo "They are the same";
}else{
    echo "They are not the same";
}
?>