<?php

    $name = "Marko";
    $password = "makarona";

    $baza = mysqli_connect("localhost", "root", "", "php27");
    // $baza->query("INSERT INTO users (username, password) VALUES ('$name', '$password') ");


    $pdo = new PDO('mysql:host=localhost;dbname=php27', "root", "");

    $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (:name, :password) ");

    //$stmt->bindParam(':name', $name);
    //$stmt->bindParam(':password', $password);
    //$stmt->execute();

    //$stmt->execute([
        //':name' => $name,
        //':password' => $password
    //]);

    $stmt2 = $pdo->prepare("SELECT * FROM users WHERE username=:name");
    $stmt2->bindParam(":name", $name);
    $stmt2->execute();

    if($stmt2->rowCount() < 5){
        echo "Imamo manje od 5 rezultata!";
    }

    $users = $stmt2->fetch();

    var_dump($users);

?>