<?php
session_start();
require 'db.php';

if (isset($_SESSION["login"])) {
    header("Location: index.php");
    exit;
}

if (isset($_POST["login"])) {
    $username = mysqli_real_escape_string($conn, $_POST["username"]);
    $password = md5($_POST["password"]); 

    $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' AND password = '$password'");

    if (mysqli_num_rows($result) === 1) {
        $_SESSION["login"] = true;
        header("Location: index.php");
        exit;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Wishlist App</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div id="login-screen">
        <div class="login-box floating-element">
            <h2 class="mb-4" style="color: var(--dark-blue);">
                <i class="fa-solid fa-gift"></i> Wishlist App
            </h2>
            
            <?php if(isset($error)) : ?>
                <div class="alert alert-danger py-2">Username / Password salah!</div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="mb-3">
                    <input type="text" name="username" class="form-control rounded-pill" placeholder="Username" required autofocus>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control rounded-pill" placeholder="Password" required>
                </div>
                <button type="submit" name="login" class="btn btn-fancy w-100 mt-2">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>