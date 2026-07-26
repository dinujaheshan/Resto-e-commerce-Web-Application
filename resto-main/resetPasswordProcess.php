<?php

require "connection.php";

$email = $_POST["e"];
$new_pw = $_POST["np"];
$retyped_pw = $_POST["rnp"];
$v_code = $_POST["vc"];

if(empty($email)){
    echo ("Please enter your email address.");
}else if(empty($new_pw)){
    echo ("Please enter a New Password.");
}else if(strlen($new_pw)<5 || strlen($new_pw)>20){
    echo ("Invalid New Password.");
}else if(empty($retyped_pw)){
    echo ("Please Retype the New Password.");
}else if($new_pw != $retyped_pw){
    echo ("Password does not matched.");
}else if(empty($v_code)){
    echo ("Please enter your verification code.");
}else{

    $rs = Database::search_prep("SELECT * FROM `users` WHERE `email`=? AND `verification_code`=?", "ss", $email, $v_code);
    
    $n = $rs->num_rows;

    if($n == 1){

        $hashed_pw = password_hash($new_pw, PASSWORD_DEFAULT);

        Database::iud_prep("UPDATE `users` SET `password`=? WHERE `email`=? AND `verification_code`=?", "sss", $hashed_pw, $email, $v_code);

        echo ("success");

    }else{
        echo ("Invalid user details.");
    }

}

?>