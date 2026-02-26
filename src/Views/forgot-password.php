<?php

use Ocd\Profilesystemocd\Controller\SessionController;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="<?= __PUBLIC__ . "styles/main.css" ?>">
    <link rel="stylesheet" href="<?= __PUBLIC__ . "styles/forgot-password.css" ?>">
    <title>Forgot Password</title>
</head>

<body>
    <header>
        <nav>
            <div class="logos">
                <img src="<?= __PUBLIC__ . "img/ocd.png" ?>" alt="Office of Civil Defense Logo">
                <h1>
                    Office of Civil Defense
                    <p><small>Cordillera Administrative Region</small></p>
                </h1>
            </div>
        </nav>
    </header>
    <main>
        <form action="forgot-password/verify-reset" method="POST">
            <input type="hidden" name="csrf_token" value="<?= SessionController::getCsrf() ?>">
            <h1>Forgot Password</h1>
            <p>Kindly answer the following questions thoroughly for verification purposes. Your detailed responses will help us confirm and validate the necessary information.</p>
            <p class="error"><?= SessionController::getFlashMessage("error") ?></p>
            <input type="text" name="username" placeholder="Enter Username" required>
            <ol>
                <div>
                    <li>What is your Mother's maiden name?</li>
                    <input type="text" name="security_question_1" required>
                </div>
                <div>
                    <li>What is your favorite food?</li>
                    <input type="text" name="security_question_2" required>
                </div>
                <div>
                    <li>What was the name of your high school?</li>
                    <input type="text" name="security_question_3" required>
                </div>
                <div>
                    <li>What is your favorite kind of weather?</li>
                    <input type="text" name="security_question_4" required>
                </div>
                <div>
                    <li>What was your favorite class in college?</li>
                    <input type="text" name="security_question_5" required>
                </div>
            </ol>

            <div>
                <button type="submit">Submit</button>
                <a href="/profilesystemocd/">Back to Login</a>
            </div>
        </form>
    </main>
</body>

</html>