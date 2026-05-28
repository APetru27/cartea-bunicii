<?php

class User {

    private $pdo;

    public function __construct($pdo) {

        $this->pdo = $pdo;

    }

    public function getUserByUsername($username) {

        $sql = "
            SELECT * FROM users
            WHERE username = :username
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'username' => $username
        ]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );

    }

}