<?php

use Ocd\Profilesystemocd\Controller\SessionController;
?>
<div>
    <h1>Clearance from Property and Money Accountabilities</h1>
    <button type="button" id="add-file-button">
        Add File
        <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path d="m11 11h-7.25c-.414 0-.75.336-.75.75s.336.75.75.75h7.25v7.25c0 .414.336.75.75.75s.75-.336.75-.75v-7.25h7.25c.414 0 .75-.336.75-.75s-.336-.75-.75-.75h-7.25v-7.25c0-.414-.336-.75-.75-.75s-.75.336-.75.75z" fill-rule="nonzero" />
        </svg>
    </button>
</div>
<div>
    <button type="button" id="sorting-button">
        Name
        <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
            class="<?= isset($_GET["order"]) && $_GET["order"] === "desc" ? "descending" : "" ?>">
            <path d="m16.843 10.211c.108-.141.157-.3.157-.456 0-.389-.306-.755-.749-.755h-8.501c-.445 0-.75.367-.75.755 0 .157.05.316.159.457 1.203 1.554 3.252 4.199 4.258 5.498.142.184.36.29.592.29.23 0 .449-.107.591-.291 1.002-1.299 3.044-3.945 4.243-5.498z" />
        </svg>
    </button>
    <?php
    if ($property_and_money) {
        if (isset($_GET["order"]) && $_GET["order"] === "desc") {
            rsort($property_and_money);
        }
        foreach ($property_and_money as $prop) {
            echo "<div class='pdf-file'>";
            echo "<img src='" . __PUBLIC__ . "img/pdf.png" . "' />";
            echo "<p>" . htmlspecialchars(basename($prop)) . "</p>";
            echo "</div>";
        }
    } else {
        echo "
            <h2 id='no-file-graphic'>
            <svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24'>
                <path d='M6 12h10v1h-10v-1zm7.816-3h-7.816v1h9.047c-.45-.283-.863-.618-1.231-1zm-7.816-2h6.5c-.134-.32-.237-.656-.319-1h-6.181v1zm13 3.975v2.568c0 4.107-6 2.457-6 2.457s1.518 6-2.638 6h-7.362v-20h9.5c.312-.749.763-1.424 1.316-2h-12.816v24h10.189c3.163 0 9.811-7.223 9.811-9.614v-3.886c-.623.26-1.297.421-2 .475zm-.5-10.975c-2.483 0-4.5 2.015-4.5 4.5s2.017 4.5 4.5 4.5 4.5-2.015 4.5-4.5-2.017-4.5-4.5-4.5zm2.122 3.086l-1.414 1.414 1.414 1.414-.708.707-1.414-1.414-1.414 1.414-.707-.707 1.414-1.414-1.414-1.414.707-.708 1.414 1.414 1.414-1.414.708.708z' />
            </svg>
            No files to show</h2>
            ";
    }
    ?>
</div>
<dialog id="file-dialog">
    <p><strong>SELECTED FILES</strong>
        <br>
        <em><strong>Notice:</strong> If you upload a file with the same name as an existing file in the system, the new file will replace the existing one. Please ensure you want to overwrite the current file before proceeding.</em>
    </p>
    <div id="files-selected">
    </div>
    <form action="" data-nav-name="property-and-money" id="add-file-form" method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" id="file_csrf" value="<?= SessionController::getCsrf() ?>">
        <input type="hidden" name="employee_id" id="file_emp_id" value="<?= $_GET["id"] ?? "" ?>">
        <input type="file" name="user-files[]" id="add-files-input" accept="application/pdf" multiple required>
        <div id="file-form-controls">
            <label for="add-files-input">
                Choose Files
            </label>
            <div>
                <button type="button" id="cancel-file">Cancel</button>
                <button type="submit" id="submit-file-form">Submit</button>
            </div>
        </div>
    </form>
</dialog>