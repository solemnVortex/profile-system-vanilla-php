<?php

use Ocd\Profilesystemocd\Controller\SessionController;

include_once "partials/header.partial.php" ?>
<main>
    <?php
    if ($employee) { ?>
        <div class="sidebar">
            <h2>Navigation</h2>
            <a href="" data-link-name="pds" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "pds" ? "active-link" : "" ?>">Personal Data Sheet [CSC Form 212 (2005)]</a>
            <a href="" data-link-name="appointments" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "appointments" ? "active-link" : "" ?>">Appointments [CSC Form 33 (1985)]</a>
            <a href="" data-link-name="assumption" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "assumption" ? "active-link" : "" ?>">Assumption to Duty</a>
            <a href="" data-link-name="leave-balances" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "leave-balances" ? "active-link" : "" ?>">Certification of Leave Balances (for transferees)</a>
            <a href="" data-link-name="property-and-money" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "property-and-money" ? "active-link" : "" ?>">Clearance from Property and Money Accountabilities (for transferees)</a>
            <a href="" data-link-name="services" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "services" ? "active-link" : "" ?>">Contracts of Services (if Applicable)</a>
            <a href="" data-link-name="eligibilities" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "eligibilities" ? "active-link" : "" ?>">Copies of Certificates of Eligibilities</a>
            <a href="" data-link-name="dca" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "dca" ? "active-link" : "" ?>">Copies of Diplomas, Commendations and Awards</a>
            <a href="" data-link-name="disciplinary" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "disciplinary" ? "active-link" : "" ?>">Copies of Disciplinary Action (if any)</a>
            <a href="" data-link-name="marriage-contract" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "marriage-contract" ? "active-link" : "" ?>">Copy of Marriage Contract (if applicable)</a>
            <a href="" data-link-name="designation" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "designation" ? "active-link" : "" ?>">Designations</a>
            <a href="" data-link-name="medcert" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "medcert" ? "active-link" : "" ?>">Medical Certificate [CSC Form 211 (1997)]</a>
            <a href="" data-link-name="nbi" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "nbi" ? "active-link" : "" ?>">NBI Clearance</a>
            <a href="" data-link-name="salary-adjustments" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "salary-adjustments" ? "active-link" : "" ?>">Notices of Salary Adjustments/Step Increments</a>
            <a href="" data-link-name="oaths-offices" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "oaths-offices" ? "active-link" : "" ?>">Oaths of Office</a>
            <a href="" data-link-name="position-desc" class="<?= isset($_GET["nav"]) && $_GET["nav"] === "position-desc" ? "active-link" : "" ?>">Position Description Forms</a>
        </div>
        <dialog id='loader-container'>
            <span class='loader'></span>
        </dialog>
        <div class="main-content">
            <?php include_once "partials/components/pds.partial.php" ?>
            <div id="navigation-pages">
                <?php
                switch ($_GET["nav"] ?? "") {
                    case "appointments":
                        include_once "partials/components/appointments.partial.php";
                        break;
                    case "assumption":
                        include_once "partials/components/assumption.partial.php";
                        break;
                    case "leave-balances":
                        include_once "partials/components/leave-balances.partial.php";
                        break;
                    case "property-and-money":
                        include_once "partials/components/property-and-money.partial.php";
                        break;
                    case "services":
                        include_once "partials/components/services.partial.php";
                        break;
                    case "eligibilities":
                        include_once "partials/components/eligibilities.partial.php";
                        break;
                    case "dca":
                        include_once "partials/components/dca.partial.php";
                        break;
                    case "disciplinary":
                        include_once "partials/components/disciplinary.partial.php";
                        break;
                    case "marriage-contract":
                        include_once "partials/components/marriage-contract.partial.php";
                        break;
                    case "designation":
                        include_once "partials/components/designation.partial.php";
                        break;
                    case "medcert":
                        include_once "partials/components/medcert.partial.php";
                        break;
                    case "nbi":
                        include_once "partials/components/nbi.partial.php";
                        break;
                    case "salary-adjustments":
                        include_once "partials/components/salary-adjustments.partial.php";
                        break;
                    case "oaths-offices":
                        include_once "partials/components/oaths-offices.partial.php";
                        break;
                    case "position-desc":
                        include_once "partials/components/position-desc.partial.php";
                        break;
                }

                echo "<div class='flash-message'>";
                if (SessionController::getFlashMessage("successMessages")) {
                    $successArr = explode("%%", SessionController::getFlashMessage("successMessages"));
                    foreach ($successArr as $message) {
                        echo "<p class='flash-success'>" . $message . "</p>";
                    }
                }

                if (SessionController::getFlashMessage("errorMessages")) {
                    $errorsArr = explode("%%", SessionController::getFlashMessage("errorMessages"));
                    foreach ($errorsArr as $message) {
                        echo "<p class='flash-error'>" . $message . "</p>";
                    }
                }
                echo "</div>";
                ?>
            </div>
        </div>
    <?php } else {
        echo "Employee Not Found";
    }
    ?>

</main>

<?php include_once "partials/footer.partial.php" ?>