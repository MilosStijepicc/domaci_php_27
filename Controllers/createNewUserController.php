<?php

    if(!isset($_POST['username']) or empty($_POST['username'])){
        die("Niste unijeli username!");
    }
    if(!isset($_POST['password']) or empty($_POST['password'])){
        die("Niste unijeli sifru!");
    }

    require_once "../Models/User.php";

    $user = new User();
    
    if($user->userExists($_POST['username'])){
        die("Ovaj korisnik vec postoji!");
    }

    $user->userCreate($_POST['username'], $_POST['password']);

?>