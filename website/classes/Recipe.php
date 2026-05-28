<?php

class Recipe {

    private $pdo;

    public function __construct($pdo) {

        $this->pdo = $pdo;

    }

    public function getAllRecipes() {

        $query = $this->pdo->query(
            "SELECT * FROM recipes"
        );

        return $query->fetchAll(
            PDO::FETCH_ASSOC
        );

    }

    public function deleteRecipe($id) {

        $sql = "
            DELETE FROM recipes
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id' => $id
        ]);

    }

    public function getRecipeById($id) {

        $sql = "
            SELECT * FROM recipes
            WHERE id = :id
        ";

        $stmt = $this->pdo->prepare($sql);

        $stmt->execute([
            'id' => $id
        ]);

        return $stmt->fetch(
            PDO::FETCH_ASSOC
        );

    }

}