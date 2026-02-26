<?php include_once "partials/header.partial.php" ?>

<main>
    <div id="search-box">
        <form action="/profilesystemocd/home" method="GET">
            <input type="search" name="search-employee" placeholder="Search Employee">
            <button><img src="<?= __PUBLIC__ . "img/search.png" ?>" alt="Search"></button>
            <?php
            if (isset($_GET["search-employee"])) {
                echo "<a href='/profilesystemocd/home'>Clear Search</a>";
            }
            ?>
        </form>
    </div>
    <?php
    if (!$employees) {
        echo "<div id='no-data'>";
        echo "<h1>No Data to Display</h1>";
        echo "<p>This can happen if:</p>";
        echo "<ul>";
        echo "<li>There are no employees in the database.</li>";
        echo "<li>Your search query did not match any records.</li>";
        echo "</ul>";
        echo "</div>";
    } else {
        echo "<div id='employees-container'>";
        foreach ($employees as $employee) {
            echo "<div class='employee-card' data-employee-id='" . htmlspecialchars($employee["id"]) . "'>";
            echo "<svg xmlns='http://www.w3.org/2000/svg' height='24px' viewBox='0 -960 960 960' width='24px' fill='#e3e3e3'><path d='M160-80q-33 0-56.5-23.5T80-160v-440q0-33 23.5-56.5T160-680h200v-120q0-33 23.5-56.5T440-880h80q33 0 56.5 23.5T600-800v120h200q33 0 56.5 23.5T880-600v440q0 33-23.5 56.5T800-80H160Zm0-80h640v-440H600q0 33-23.5 56.5T520-520h-80q-33 0-56.5-23.5T360-600H160v440Zm80-80h240v-18q0-17-9.5-31.5T444-312q-20-9-40.5-13.5T360-330q-23 0-43.5 4.5T276-312q-17 8-26.5 22.5T240-258v18Zm320-60h160v-60H560v60Zm-200-60q25 0 42.5-17.5T420-420q0-25-17.5-42.5T360-480q-25 0-42.5 17.5T300-420q0 25 17.5 42.5T360-360Zm200-60h160v-60H560v60ZM440-600h80v-200h-80v200Zm40 220Z'/></svg>";
            echo "<div>";
            echo "<p>" . htmlspecialchars($employee["surname"]) . ", " . htmlspecialchars($employee["firstname"]) . " " . htmlspecialchars($employee["middlename"]) . " " . htmlspecialchars($employee["extensionName"]) . "</p>";
            if ($employee["email"] !== "") {
                echo "<p class='email'>" . htmlspecialchars($employee["email"]) . "</p>";
            } else {
                echo "<p>No Email</p>";
            }
            echo "</div>";
            echo "</div>";
        }
        echo "</div>";
    }
    ?>

</main>

<?php include_once "partials/footer.partial.php" ?>