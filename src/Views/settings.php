<?php

use Ocd\Profilesystemocd\Controller\SessionController;

include_once "partials/header.partial.php" ?>

<main>
    <h1>Account Settings</h1>
    <div id="settings-container">
        <form action="settings/update-account" method="POST">
            <h2>DETAILS</h2>
            <p class="settings-info">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                    <path d="M12 2c5.514 0 10 4.486 10 10s-4.486 10-10 10-10-4.486-10-10 4.486-10 10-10zm0-2c-6.627 0-12 5.373-12 12s5.373 12 12 12 12-5.373 12-12-5.373-12-12-12zm-2.033 16.01c.564-1.789 1.632-3.932 1.821-4.474.273-.787-.211-1.136-1.74.209l-.34-.64c1.744-1.897 5.335-2.326 4.113.613-.763 1.835-1.309 3.074-1.621 4.03-.455 1.393.694.828 1.819-.211.153.25.203.331.356.619-2.498 2.378-5.271 2.588-4.408-.146zm4.742-8.169c-.532.453-1.32.443-1.761-.022-.441-.465-.367-1.208.164-1.661.532-.453 1.32-.442 1.761.022.439.466.367 1.209-.164 1.661z" />
                </svg>
                <span>You can update your username and password on this page. The new details you submit will be used for your next login.</span>
            </p>
            <?php
            if (SessionController::getFlashMessage("status")) {
                echo "<p class='success'>" . SessionController::getFlashMessage("message") . "</p>";
            } else {
                echo "<p class='error'>" . SessionController::getFlashMessage("message") . "</p>";
            }
            ?>
            <input type="hidden" name="csrf_token" value="<?= SessionController::getCsrf() ?>">
            <input type="text" name="username" placeholder="New Username" value="<?= $username ?>" required>
            <input type="password" id="password" name="password" placeholder="New password" required>
            <input type="password" id="confirm-password" name="confirm-password" placeholder="Confirm new password" required>

            <input type="password" name="old-password" placeholder="Enter old password" required>
            <div>
                <button type="submit">Save</button>
                <a href="settings/security-questions">Security Questions</a>
            </div>
        </form>
    </div>
    </div>
</main>

<?php include_once "partials/footer.partial.php" ?>