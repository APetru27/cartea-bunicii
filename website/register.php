<?php

session_start();

require_once "config/database.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = $_POST['username'];
    $email = $_POST['email'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $sql = "
        INSERT INTO users
        (username, email, password)

        VALUES
        (:username, :email, :password)
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        'username' => $username,
        'email' => $email,
        'password' => $password
    ]);

    header("Location: login.php");

    exit;

}
?>

<!DOCTYPE html>
<html lang="ro">

<head>

    <meta charset="UTF-8">

    <title>Register</title>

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
                        Register
                    </h2>

                    <form method="POST">

                        <div class="mb-3">

                            <input
                                type="text"
                                name="username"
                                placeholder="Username"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <input
                                type="email"
                                name="email"
                                placeholder="Email"
                                class="form-control"
                                required>

                        </div>

                        <div class="mb-3">

                            <input
                                type="password"
                                name="password"
                                placeholder="Parolă"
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

                            Register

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