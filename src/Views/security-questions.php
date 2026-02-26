<?php

use Ocd\Profilesystemocd\Controller\SessionController;

include_once "partials/header.partial.php" ?>

<main>
    <?php
    if (SessionController::isEditSecurityQuestions()) { ?>
        <h1>Security Questions</h1>
        <p>These security questions are used when resetting your password.</p>

        <form action="security-questions/save-questions" method="POST">
            <input type="hidden" name="csrf_token" value="<?= SessionController::getCsrf() ?>">
            <input type="hidden" name="id" value="<?= $adminId ?>">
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
                <a href="">Cancel</a>
                <button type="submit">Save</button>
            </div>
        </form>
    <?php
    } else { ?>
        <div id="security-questions-login">
            <h2>Enter your Password</h2>
            <p>For security reasons, please enter your password to proceed.</p>
            <form action="security-questions/verify" method="POST">
                <p class="<?= SessionController::getFlashMessage("status") ? "success" : "error" ?>"><?= SessionController::getFlashMessage("message") ?></p>
                <p id="error-message"><?= SessionController::getFlashMessage("error") ?></p>
                <input type="hidden" name="csrf_token" value="<?= SessionController::getCsrf() ?>">
                <input type="password" name="password" placeholder="Enter Password" required>
                <button type="submit">Login</button>
            </form>
        </div>
    <?php
    }
    ?>

</main>

<?php include_once "partials/footer.partial.php" ?>