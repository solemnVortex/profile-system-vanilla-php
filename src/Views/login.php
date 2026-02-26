<?php

use Ocd\Profilesystemocd\Controller\SessionController;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="<?= __PUBLIC__ . "img/ocd.png" ?>">
    <link rel="stylesheet" href="<?= __PUBLIC__ . "styles/main.css" ?>">
    <link rel="stylesheet" href="<?= __PUBLIC__ . "styles/login.css" ?>">
    <title>Login</title>
</head>

<body>
    <main>
        <h1>Office of Civil Defense</h1>
        <p>Profile System</p>
        <form action="login" method="post">
            <img src="<?= __PUBLIC__ . "img/ocd.png" ?>" alt="OCD Logo">
            <p id="error"><?= SessionController::getFlashMessage("error") ?></p>
            <input type="hidden" name="csrf_token" value="<?= SessionController::getCsrf() ?>">
            <input type="text" name="username" id="username" placeholder="Username" value="<?= SessionController::getFlashMessage("username") ?>">
            <input type="password" name="password" id="password" placeholder="Password">

            <a href="forgot-password" class="forgot-password">Forgot Password</a>
            <button type="submit">Login</button>
        </form>
    </main>
</body>

</html>