<?php

session_start();
require "connection.php";

$email = $_POST["e"];
$password = $_POST["p"];
$rememberme = $_POST["r"];

if(empty($email)){
    echo ("Please enter your Email Address.");
}else if(strlen($email) > 100){
    echo ("Incorrect Email Address.");
}else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    echo("Not a valid Email Address.");
}else if(empty($password)){
    echo ("Please enter your Password.");
}else if(strlen($password) < 5 || strlen($password) > 20){
    echo ("Incorrect password.");
}else{

    // We only search by email now, since password needs to be verified in PHP
    $rs = Database::search_prep("SELECT * FROM `users` WHERE `email`=?", "s", $email);

    $n = $rs->num_rows;

    if($n == 1){

        $d = $rs->fetch_assoc();

        // Verify the hashed password
        if (password_verify($password, $d['password'])) {
            echo ("success");
            $_SESSION["u"] = $d;

            if($rememberme == "true"){
                // Storing only email securely, storing password in cookie is removed
                setcookie("email", $email, time()+(60*60*24*365));
            }else{
                setcookie("email", "", -1);
            }
        } else {
            echo ("Invalid Email Address or Password");
        }

    }else{
        echo ("Invalid Email Address or Password");
    }

}

?>