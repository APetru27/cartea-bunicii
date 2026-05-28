<?php

session_start();
if (
    !isset($_SESSION['user_id'])
    &&
    isset($_COOKIE['user_id'])
) {

    $_SESSION['user_id'] =
        $_COOKIE['user_id'];

    $_SESSION['username'] =
        $_COOKIE['username'];

}

require_once "config/database.php";

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "
        SELECT * FROM users
        WHERE email = :email
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'email' => $email
    ]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify(
        $password,
        $user['password']
    )) {

        $_SESSION['user_id'] = $user['id'];

        $_SESSION['username'] = $user['username'];
        if (isset($_POST['remember'])) {

    setcookie(
        "user_id",
        $user['id'],
        time() + (86400 * 7),
        "/"
    );

    setcookie(
        "username",
        $user['username'],
        time() + (86400 * 7),
        "/"
    );

}

        header("Location: index.php");

        exit;

    } else {

        $error = "Email sau parola greșită.";

    }

}
?>

<!DOCTYPE html>
<html lang="ro">

<head>

    <meta charset="UTF-8">

    <title>Login</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

</head>

<body class="bg-light">

<div class="container py-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card">

                <div class="card-body">

                    <h2 class="mb-4">
                        Login
                    </h2>

                    <?php if($error): ?>

                        <div class="alert alert-danger">

                            <?= $error; ?>

                        </div>

                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">

                            <label class="form-label">
                                Email
                            </label>

                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label">
                                Parolă
                            </label>

                            <input
                                type="password"
                                name="password"
                                class="form-control"
                                required>

                        </div>
                        <div
    class="g-recaptcha"
    data-sitekey="6LeIxAcTAAAAAJcZVRqyHh71UMIEGNQ_MXjiZKhI">
</div>
                        <button
                            type="submit"
                            class="btn btn-dark">


    <div class="form-check mb-3">

    <input
        type="checkbox"
        name="remember"
        class="form-check-input">

    <label class="form-check-label">
        Remember me
    </label>

</div>                        Login

                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>
<script
    src="https://www.google.com/recaptcha/api.js"
    async
    defer>
</script>
</body>
</html>