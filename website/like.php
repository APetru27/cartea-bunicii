<?php

session_start();

require_once "config/database.php";

if (
    !isset($_SESSION['user_id'])
    ||
    !isset($_POST['recipe_id'])
) {

    exit;

}

$userId = $_SESSION['user_id'];

$recipeId = $_POST['recipe_id'];

$sql = "
    SELECT *
    FROM likes
    WHERE user_id = :user_id
    AND recipe_id = :recipe_id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'user_id' => $userId,
    'recipe_id' => $recipeId
]);

$existingLike = $stmt->fetch();

if ($existingLike) {

    $sql = "
        DELETE FROM likes
        WHERE user_id = :user_id
        AND recipe_id = :recipe_id
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'user_id' => $userId,
        'recipe_id' => $recipeId
    ]);

} else {

    $sql = "
        INSERT INTO likes
        (user_id, recipe_id)

        VALUES
        (:user_id, :recipe_id)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'user_id' => $userId,
        'recipe_id' => $recipeId
    ]);

}

$sql = "
    SELECT COUNT(*) as total
    FROM likes
    WHERE recipe_id = :recipe_id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'recipe_id' => $recipeId
]);

$totalLikes =
    $stmt->fetch(PDO::FETCH_ASSOC);

echo $totalLikes['total'];