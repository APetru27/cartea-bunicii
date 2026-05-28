<?php

session_start();
require_once "config/database.php";
require_once "classes/Recipe.php";
$recipeClass = new Recipe($pdo);
$ingredientsQuery = $pdo->query(
    "SELECT * FROM ingredients"
);

$ingredients = $ingredientsQuery->fetchAll(
    PDO::FETCH_ASSOC
);

$editMode = false;
$recipeToEdit = null;

if (isset($_POST['add_ingredient'])) {

    $ingredientName =
        trim($_POST['ingredient_name']);

    if (!empty($ingredientName)) {

        $sql = "
            INSERT INTO ingredients(name)
            VALUES(:name)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'name' => $ingredientName
        ]);

        header("Location: index.php");

        exit;

    }

}

if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    &&
    isset($_SESSION['user_id'])
){

    $title = $_POST['title'];
    $description = $_POST['description'];
    $youtubeLink = $_POST['youtube_link'];
    $imageName = null;

if (!empty($_FILES['image']['name'])) {

    $imageName = time() . "_" .
        $_FILES['image']['name'];

    move_uploaded_file(
        $_FILES['image']['tmp_name'],
        "uploads/" . $imageName
    );
    

}
$audioName = null;

if (!empty($_FILES['audio']['name'])) {

    $audioName = time() . "_" .
        $_FILES['audio']['name'];

    move_uploaded_file(
        $_FILES['audio']['tmp_name'],
        "media/" . $audioName
    );

}
$videoName = null;

if (!empty($_FILES['video']['name'])) {

    $videoName = time() . "_" .
        $_FILES['video']['name'];

    move_uploaded_file(
        $_FILES['video']['tmp_name'],
        "media/" . $videoName
    );

}

    if (isset($_POST['id'])) {

        $id = $_POST['id'];

        $sql = "
    UPDATE recipes

    SET
        title = :title,
        description = :description,
        image = :image,
        youtube_link = :youtube_link,
        audio = :audio,
        video = :video

    WHERE id = :id
";

        $stmt = $pdo->prepare($sql);

       $stmt->execute([
    'title' => $title,
    'description' => $description,
    'image' => $imageName,
    'youtube_link' => $youtubeLink,
    'audio' => $audioName,
    'video' => $videoName,
    'id' => $id
]);

    } else {

        $sql = "
            INSERT INTO recipes
(title, description, image, youtube_link, audio, video)

VALUES
(:title, :description, :image, :youtube_link, :audio, :video)
        ";

        $stmt = $pdo->prepare($sql);

      $stmt->execute([
    'title' => $title,
    'description' => $description,
    'image' => $imageName,
    'youtube_link' => $youtubeLink,
    'audio' => $audioName,
    'video' => $videoName
]);
        $recipeId = $pdo->lastInsertId();

if (isset($_POST['ingredients'])) {

    foreach($_POST['ingredients'] as $ingredientId) {

        $sql = "
            INSERT INTO recipe_ingredients
            (recipe_id, ingredient_id)
            VALUES (:recipe_id, :ingredient_id)
        ";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            'recipe_id' => $recipeId,
            'ingredient_id' => $ingredientId
        ]);

    }

}

    }

}

if (isset($_GET['delete'])) {

    $id = $_GET['delete'];

  $recipeClass->deleteRecipe($id);
   

}
if (
    isset($_GET['like'])
    &&
    isset($_SESSION['user_id'])
) {

    $recipeId = $_GET['like'];

    $userId = $_SESSION['user_id'];

    $sql = "
        INSERT IGNORE INTO likes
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


if (isset($_GET['edit'])) {

    $editMode = true;

    $id = $_GET['edit'];

    $recipeToEdit =
        $recipeClass->getRecipeById($id);

}

if (isset($_GET['search_ingredients'])) {

    $ingredientIds = $_GET['search_ingredients'];

    $placeholders = implode(',', array_fill(
        0,
        count($ingredientIds),
        '?'
    ));

    $sql = "
        SELECT DISTINCT recipes.*
        FROM recipes

        JOIN recipe_ingredients
        ON recipes.id = recipe_ingredients.recipe_id

        WHERE recipe_ingredients.ingredient_id
        IN ($placeholders)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute($ingredientIds);

    $recipes = $stmt->fetchAll(PDO::FETCH_ASSOC);

} else {

    $recipes = $recipeClass
    ->getAllRecipes();

    

}

?>

<!DOCTYPE html>
<html lang="ro">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Cartea Bunicii</title>

    <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet">

<link
    rel="stylesheet"
    href="css/style.css">

</head>

<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark">

    <div class="container">

        <a class="navbar-brand" href="index.php">

    Cartea Bunicii

    <svg
        width="50"
        height="50"
        viewBox="0 0 100 100"
        class="ms-2">

        <circle
            cx="50"
            cy="50"
            r="45"
            fill="#f59e0b" />

        <ellipse
            cx="50"
            cy="50"
            rx="22"
            ry="16"
            fill="white" />

        <circle
            cx="50"
            cy="50"
            r="8"
            fill="#facc15" />

    </svg>

</a>

        <div>

            <?php if(isset($_SESSION['user_id'])): ?>

                <span class="text-white me-3">

                    Salut,
                    <?= $_SESSION['username']; ?>

                </span>

                <a
                    href="logout.php"
                    class="btn btn-outline-light">

                    Logout

                </a>

            <?php else: ?>

                <a
                    href="login.php"
                    class="btn btn-outline-light me-2">

                    Login

                </a>

                <a
                    href="register.php"
                    class="btn btn-warning">

                    Register

                </a>

            <?php endif; ?>

        </div>

    </div>

</nav>

    <div class="container py-5">

    <h1 class="mb-5 text-center">
        <canvas
    id="recipeCanvas"
    width="500"
    height="120"
    class="rounded shadow-sm mb-5">
</canvas>
    </h1>

    
    
<?php if(isset($_SESSION['user_id'])): ?>
    <div class="card mb-5">

    <div class="card-body">

        <h3 class="mb-4">
            Adaugă o rețetă (adăugați înainte ingredientele necesare)
        </h3>

        <form method="POST" enctype="multipart/form-data">

    <?php if($editMode): ?>

        <input
            type="hidden"
            name="id"
            value="<?= $recipeToEdit['id']; ?>">

    <?php endif; ?>
    
            <div class="mb-3">

                <label class="form-label">
                    Titlu
                </label>

                <input
    type="text"
    name="title"
    class="form-control"
    required

    value="<?= $editMode
        ? $recipeToEdit['title']
        : ''; ?>">

            </div>

            <div class="mb-3">

                <label class="form-label">
                    Descriere
                </label>

                <textarea
    name="description"
    class="form-control"
    rows="4"
    required><?= $editMode
        ? $recipeToEdit['description']
        : ''; ?></textarea>
        <div class="mb-3">

    <label class="form-label">
        Imagine rețetă
    </label>

    <input
        type="file"
        name="image"
        class="form-control">
    <img
    id="imagePreview"
    class="img-fluid mt-3 rounded"
    style="max-height: 300px;
           display: none;">
        

</div>



<div class="mb-3">

    <label class="form-label">
        Link YouTube
    </label>

    <input
        type="text"
        name="youtube_link"
        class="form-control"
        placeholder="https://youtube.com/...">

</div>
<div class="mb-3">

    <label class="form-label">
        Video MP4
    </label>

    <input
        type="file"
        name="video"
        class="form-control"
        accept="video/mp4">

</div>
<div class="mb-3">

    <label class="form-label">
        Audio MP3
    </label>

    <input
        type="file"
        name="audio"
        class="form-control">

</div>

<div class="card mb-4">

    <div class="card-body">

        <h4 class="mb-3">
            Adaugă ingredient
        </h4>

        

            <div class="mb-3">

                <input
                    type="text"
                    name="ingredient_name"
                    class="form-control"
                    placeholder="Ex: ardei">

            </div>

            <button
    type="submit"
    name="add_ingredient"
    formnovalidate
    class="btn btn-success">

    Adaugă ingredient

</button>

       

    </div>

</div>

</div>
    <div class="mb-3">

    <label class="form-label">
        Ingrediente
    </label>

    <div class="row">

<?php foreach($ingredients as $ingredient): ?>

    <div class="col-md-4">

        <div class="form-check mb-2">

            <input
                class="form-check-input"
                type="checkbox"
                name="ingredients[]"
                value="<?= $ingredient['id']; ?>">

            <label class="form-check-label">

                <?= $ingredient['name']; ?>

            </label>

        </div>

    </div>

<?php endforeach; ?>

</div>
            </div>

            <button
                type="submit"
                class="btn btn-dark">

                Adaugă rețeta

            </button>

        </form>

    </div>

</div>
<?php endif; ?>
<div class="card mb-5">

    <div class="card-body">

        <h3 class="mb-4">
            Caută rețete după ingrediente 🔍
        </h3>

        <form method="GET">

            <div class="row">

<?php foreach($ingredients as $ingredient): ?>

    <div class="col-md-4">

        <div class="form-check mb-2">

            <input
                class="form-check-input"
                type="checkbox"
                name="ingredients[]"
                value="<?= $ingredient['id']; ?>">

            <label class="form-check-label">

                <?= $ingredient['name']; ?>

            </label>

        </div>

    </div>

<?php endforeach; ?>

</div>

            <button
                type="submit"
                class="btn btn-primary mt-3">

                Caută rețete

            </button>

        </form>

    </div>

</div>

    <?php foreach($recipes as $recipe): ?>

    <div class="card mb-4 shadow-sm">

    <?php if($recipe['image']): ?>

    <img
        src="uploads/<?= $recipe['image']; ?>"
        class="card-img-top"
        style="height: 250px;
               object-fit: cover;">

<?php endif; ?>

<?php if(!empty($recipe['youtube_link'])): ?>

    <?php if(!empty($recipe['youtube_link'])): ?>

    <?php

        parse_str(
            parse_url(
                $recipe['youtube_link'],
                PHP_URL_QUERY
            ),
            $youtubeParams
        );

        $videoId =
            $youtubeParams['v'] ?? null;

    ?>

    <?php if($videoId): ?>

        <div class="ratio ratio-16x9 mb-3">

            <iframe
                src="https://www.youtube.com/embed/<?= $videoId; ?>"
                allowfullscreen>
            </iframe>

        </div>

    <?php endif; ?>

<?php endif; ?>

<?php elseif($recipe['video']): ?>

    <video
        controls
        class="w-100 mb-3">

        <source
            src="media/<?= $recipe['video']; ?>"
            type="video/mp4">

    </video>
<?php endif; ?>

<?php if($recipe['audio']): ?>

    <div class="mt-3">

        <audio controls class="w-100">

            <source
                src="media/<?= $recipe['audio']; ?>"
                type="audio/mpeg">

        </audio>

    </div>

<?php endif; ?>


        <div class="card-body">

        <h2 class="card-title">
            <?= $recipe['title']; ?>
        </h2>

        <p class="card-text">
    <?= $recipe['description']; ?>
</p>

<?php

$sql = "
    SELECT ingredients.name
    FROM ingredients

    INNER JOIN recipe_ingredients
    ON ingredients.id =
    recipe_ingredients.ingredient_id

    WHERE recipe_ingredients.recipe_id = :recipe_id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'recipe_id' => $recipe['id']
]);

$recipeIngredients =
    $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<?php if($recipeIngredients): ?>

    <div class="mb-3">

        <strong>
            Ingrediente:
        </strong>

        <?php foreach($recipeIngredients as $ingredient): ?>

            <span class="badge bg-success">

                <?= $ingredient['name']; ?>

            </span>

        <?php endforeach; ?>

    </div>

<?php endif; ?>

    
    <a
    
    href="?delete=<?= $recipe['id']; ?>"
    class="btn btn-danger"

    onclick="
        return confirm(
            'Sigur vrei să ștergi rețeta?'
        );
    ">

    Șterge

</a>

<a
    href="?edit=<?= $recipe['id']; ?>"
    class="btn btn-warning">

    Editează

</a>

<div class="mt-3">
<?php

$sql = "
    SELECT COUNT(*) as total
    FROM likes
    WHERE recipe_id = :recipe_id
";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'recipe_id' => $recipe['id']
]);

$likes =
    $stmt->fetch(PDO::FETCH_ASSOC);

?>
<button
    class="btn btn-primary like-btn"
    data-id="<?= $recipe['id']; ?>">

    👍
    <span>

        <?= $likes['total']; ?>

    </span>

</button>
    <button
    class="btn btn-info text-white"

    onclick="
        navigator.clipboard.writeText(
            window.location.href
        );

        alert('Link copiat!');
    ">

    📤 Share

</button>

</div>

    </div>

</div>

    <?php endforeach; ?>
    
</div>
<script>

document
    .querySelector('input[name="image"]')
    .addEventListener('change', function(event) {

        const file = event.target.files[0];

        if (file) {

            const reader = new FileReader();

            reader.onload = function(e) {

                const preview =
                    document.getElementById(
                        'imagePreview'
                    );

                preview.src = e.target.result;

                preview.style.display = 'block';

            };

            reader.readAsDataURL(file);

        }

    });
</script>
<script>

window.onload = function() {

    const canvas =
        document.getElementById(
            'recipeCanvas'
        );

    const ctx =
        canvas.getContext('2d');

    ctx.fillStyle = '#fff8e1';

    ctx.fillRect(0, 0, 500, 120);

    ctx.beginPath();

    ctx.arc(60, 60, 35, 0, 2 * Math.PI);

    ctx.fillStyle = '#f59e0b';

    ctx.fill();

    ctx.beginPath();

    ctx.arc(60, 60, 15, 0, 2 * Math.PI);

    ctx.fillStyle = '#facc15';

    ctx.fill();

    ctx.font = 'bold 32px Georgia';

    ctx.fillStyle = '#333';

    ctx.fillText(
        'Cartea Bunicii',
        120,
        70
    );

};

</script>

<script>

document
    .querySelectorAll('.like-btn')
    .forEach(button => {

        button.addEventListener(
            'click',
            async function() {

                const recipeId =
                    this.dataset.id;

                const formData =
                    new FormData();

                formData.append(
                    'recipe_id',
                    recipeId
                );

                const response =
                    await fetch(
                        'like.php',
                        {
                            method: 'POST',
                            body: formData
                        }
                    );

                const totalLikes =
                    await response.text();

                this.querySelector(
                    'span'
                ).innerText =
                    totalLikes;

            }
        );

    });

</script>

<div class="container mb-5">

    <div class="card shadow-sm">

        <div class="card-body">

            <h3 class="mb-4">
                Ne găsești la UAIC 📍
            </h3>

            <div class="ratio ratio-16x9">

                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6277.224881087984!2d27.57072993324696!3d47.174569098417095!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x40cafb61ea185835%3A0xdaef2ee301e031c3!2sUAIC%20Corp%20B%2C%20Ia%C8%99i!5e0!3m2!1sro!2sro!4v1780007338139!5m2!1sro!2sro" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

            </div>

        </div>

    </div>

</div>

</body>
</html>