<?php

    require_once "DB.php";

    class User extends DB{
        
        public function userExists(string $username): bool
        {
            $stmt = $this->db->prepare("SELECT * FROM users WHERE username=:username");
            $stmt->bindParam(":username", $username);
            $stmt->execute();

            return $stmt->rowCount() >= 1;
        }

        public function userCreate(string $username, string $password): void
        {
            $stmt = $this->db->prepare(
            "INSERT INTO users (username, password) VALUES (:username, :password)"
        );

            $stmt->bindParam(':username', $username);
            $stmt->bindParam(':password', $password);
            $stmt->execute();
        }


    }

?>