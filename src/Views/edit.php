<?php

use Ocd\Profilesystemocd\Controller\SessionController;

?>

<?php include_once "partials/header.partial.php" ?>
<main>

    <h1 class="page-title">Update Record</h1>
    <?php
    if (SessionController::getFlashMessage("status")) {
        echo "<p class='creation-status success'>" . SessionController::getFlashMessage("message") . "</p>";
    }
    if (SessionController::getFlashMessage("status") === false) {
        echo "<p class='creation-status error'>" . SessionController::getFlashMessage("message") . "</p>";
    }
    ?>
    <form action="/profilesystemocd/update-employee" id="main-form" enctype="multipart/form-data" method="POST">
        <input type="hidden" name="csrf_token" value="<?= SessionController::getCsrf() ?>">
        <input type="hidden" name="id" value="<?= $_GET["id"] ?>">
        <fieldset id="personal-info">
            <legend>Personal Information</legend>
            <div class="profile-image-container">
                <label for="profile-image" tabindex="1">
                    <span>Add Profile Image</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                        <path d="M5 8.5c0-.828.672-1.5 1.5-1.5s1.5.672 1.5 1.5c0 .829-.672 1.5-1.5 1.5s-1.5-.671-1.5-1.5zm9 .5l-2.519 4-2.481-1.96-4 5.96h14l-5-8zm8-4v14h-20v-14h20zm2-2h-24v18h24v-18z" />
                    </svg>
                </label>
                <input type="file" name="profile-image" id="profile-image" accept="image/png, image/jpeg">
            </div>
            <div class="input-flex">
                <input type="text" name="surname" value="<?= htmlspecialchars($employee["surname"]) ?>" placeholder="Surname" tabindex="2">
                <input type="text" name="firstname" value="<?= htmlspecialchars($employee["firstname"]) ?>" placeholder="First Name" tabindex="3">
                <input type="text" name="middlename" value="<?= htmlspecialchars($employee["middlename"]) ?>" placeholder="Middle Name" tabindex="4">
                <input type="text" name="extension-name" value="<?= htmlspecialchars($employee["extensionName"]) ?>" placeholder="Extension Name" tabindex="5">
            </div>
            <div class="input-flex">
                <div>
                    <label for="dateOfBirth">Date of Birth</label>
                    <input type="date" name="date-of-birth" value="<?= htmlspecialchars($employee["dateOfBirth"]) ?>" id="dateOfBirth" tabindex="6">
                </div>
                <div>
                    <input type="text" name="place-of-birth" value="<?= htmlspecialchars($employee["placeOfBirth"]) ?>" placeholder="Place of Birth" tabindex="7" id="placeOfBirth">
                </div>
                <div>
                    <input type="text" name="citizenship" value="<?= htmlspecialchars($employee["citizenship"]) ?>" placeholder="Citizenship" tabindex="8">
                </div>
                <div>
                    <input type="radio" name="sex" id="male" value="Male" tabindex="9" <?= $employee["sex"] == "Male" ? "checked" : "" ?>>
                    <label for="male">Male</label>
                    <input type="radio" name="sex" id="female" value="Female" <?= $employee["sex"] == "Female" ? "checked" : "" ?>>
                    <label for="female">Female</label>
                </div>
            </div>
            <div class="input-flex">
                <input type="number" name="height" value="<?= htmlspecialchars($employee["height"]) ?>" placeholder="Height" step="0.01" tabindex="10">
                <input type="number" name="weight" value="<?= htmlspecialchars($employee["weight"]) ?>" placeholder="Weight" step="0.01" tabindex="11">
                <input type="text" name="blood-type" value="<?= htmlspecialchars($employee["bloodType"]) ?>" placeholder="Blood Type" tabindex="12">
                <input type="text" name="civil-status" value="<?= htmlspecialchars($employee["civilStatus"]) ?>" placeholder="Civil Status" tabindex="13">
            </div>
            <div class="input-flex">
                <input type="text" name="residential-address" value="<?= htmlspecialchars($employee["residentialAddress"]) ?>" placeholder="Residential Address" tabindex="14">
                <input type="text" name="permanent-address" value="<?= htmlspecialchars($employee["permanentAddress"]) ?>" placeholder="Permanent Address" tabindex="15">
            </div>
            <div class="input-flex">
                <input type="text" name="mobile-number" value="<?= htmlspecialchars($employee["mobileNumber"]) ?>" placeholder="Mobile Number" tabindex="16">
                <input type="text" name="telephone" value="<?= htmlspecialchars($employee["telephone"]) ?>" placeholder="Telephone Number" tabindex="17">
                <input type="email" name="email" value="<?= htmlspecialchars($employee["email"]) ?>" placeholder="Email Address" tabindex="18">
            </div>
            <div class="input-flex">
                <input type="text" name="gsis" value="<?= htmlspecialchars($employee["gsis"]) ?>" placeholder="GSIS ID No." tabindex="19">
                <input type="text" name="pagibig" value="<?= htmlspecialchars($employee["pagibig"]) ?>" placeholder="Pagibig No." tabindex="20">
                <input type="text" name="philhealth" value="<?= htmlspecialchars($employee["philhealth"]) ?>" placeholder="Philhealth No." tabindex="21">
            </div>
            <div class="input-flex">
                <input type="text" name="sss" value="<?= htmlspecialchars($employee["sss"]) ?>" placeholder="SSS No." tabindex="22">
                <input type="text" name="tin" value="<?= htmlspecialchars($employee["tin"]) ?>" placeholder="TIN No." tabindex="23">
                <input type="text" name="agency-emp-number" value="<?= htmlspecialchars($employee["agencyEmployeeNumber"]) ?>" placeholder="Agency Employee Number" tabindex="24">
            </div>
        </fieldset>
        <fieldset>
            <legend>Family Background</legend>
            <h3 class="fieldset-section-title">Spouse</h3>
            <div class="input-flex">
                <input type="text" name="spouse-surname" value="<?= htmlspecialchars($employee["spouseSurname"]) ?>" placeholder="Surname" tabindex="25">
                <input type="text" name="spouse-firstname" value="<?= htmlspecialchars($employee["spouseFirstname"]) ?>" placeholder="First Name" tabindex="26">
                <input type="text" name="spouse-middlename" value="<?= htmlspecialchars($employee["spouseMiddlename"]) ?>" placeholder="Middle Name" tabindex="27">
                <input type="text" name="spouse-extension-name" value="<?= htmlspecialchars($employee["spouseExtensionName"]) ?>" placeholder="Extension Name" tabindex="28">
            </div>
            <div class="input-flex">
                <input type="text" name="spouse-occupation" value="<?= htmlspecialchars($employee["spouseOccupation"]) ?>" placeholder="Occupation" tabindex="29">
                <input type="text" name="employer-business-name" value="<?= htmlspecialchars($employee["employerOrBusinessName"]) ?>" placeholder="Employer/Business Name" tabindex="30">
            </div>
            <div class="input-flex">
                <input type="text" name="business-address" value="<?= htmlspecialchars($employee["businessAddress"]) ?>" placeholder="Business Address" tabindex="31">
                <input type="text" name="spouse-telephone" value="<?= htmlspecialchars($employee["spouseTelephone"]) ?>" placeholder="Telephone" tabindex="32">
            </div>
            <div id="children">
                <h3 class="subsection">Children</h3>
                <div id="children-container">
                    <?php
                    if (is_array(json_decode($employee["children"], true))) {
                        foreach (json_decode($employee["children"], true) as $key => $child) {
                            $keySanitized = htmlspecialchars($key);

                            echo "<div class='input-flex'>";
                            echo "<input type='text' name='children[$keySanitized][name]' value='" . htmlspecialchars($child["name"]) . "' placeholder='Full Name'>
                            <div>
                                <label for='children-bdate-{$keySanitized}'>Birthdate</label>
                                <input type='date' name='children[$keySanitized][bdate]' value='" . htmlspecialchars($child["bdate"]) . "' id='children-bdate-{$keySanitized}'>
                            </div>
                            <button class='disown edit-disown' type='button'>
                            <svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z' fill-rule='nonzero'></path></svg></button>";
                            echo "</div>";
                        }
                    }
                    ?>
                </div>

                <button type="button" class="add-btn" id="add-children" tabindex="33">Add</button>
            </div>
            <h3 class="fieldset-section-title">Father</h3>
            <div class="input-flex">
                <input type="text" name="father-surname" value="<?= htmlspecialchars($employee["fatherSurname"]) ?>" placeholder="Surname" tabindex="34">
                <input type="text" name="father-firstname" value="<?= htmlspecialchars($employee["fatherFirstname"]) ?>" placeholder="First Name" tabindex="35">
                <input type="text" name="father-middlename" value="<?= htmlspecialchars($employee["fatherMiddlename"]) ?>" placeholder="Middle Name" tabindex="36">
                <input type="text" name="father-extension-name" value="<?= htmlspecialchars($employee["fatherExtensionName"]) ?>" placeholder="Extension Name" tabindex="37">
            </div>
            <h3 class="fieldset-section-title">Mother (Maiden)</h3>
            <div class="input-flex">
                <input type="text" name="mother-surname" value="<?= htmlspecialchars($employee["motherSurname"]) ?>" placeholder="Surname" tabindex="38">
                <input type="text" name="mother-firstname" value="<?= htmlspecialchars($employee["motherFirstname"]) ?>" placeholder="First Name" tabindex="39">
                <input type="text" name="mother-middlename" value="<?= htmlspecialchars($employee["motherMiddlename"]) ?>" placeholder="Middle Name" tabindex="40">
            </div>
        </fieldset>
        <fieldset id="educ-bg">
            <legend>Educational Background</legend>
            <h3 class="fieldset-section-title">Elementary</h3>
            <div class="input-flex">
                <input type="text" name="elementary-school-name" value="<?= htmlspecialchars($employee["elementarySchoolName"]) ?>" placeholder="Name of School" tabindex="41">
                <input type="text" name="elementary-basic-education" value="<?= htmlspecialchars($employee["elementaryEducationalLevel"]) ?>" placeholder="Basic Education/Degree/Course" tabindex="42">
                <input type="text" name="elementary-highest-level" value="<?= htmlspecialchars($employee["elementaryHighestLevel"]) ?>" placeholder="Highest Level/Units Earned (If not Graduated)" tabindex="43">
            </div>
            <div class="input-flex">
                <div>
                    <label for="elementary-from">From</label>
                    <input type="date" name="elementary-from" value="<?= htmlspecialchars($employee["elementaryFrom"]) ?>" id="elementary-from" tabindex="44">
                </div>
                <div>
                    <label for="elementary-to">To</label>
                    <input type="date" name="elementary-to" value="<?= htmlspecialchars($employee["elementaryTo"]) ?>" id="elementary-to" tabindex="45">
                </div>
                <div>
                    <input list="years" name="elementary-year-graduated" value="<?= htmlspecialchars($employee["elementaryYearGraduated"]) ?>" id="elementary-year-graduated" placeholder="Year Graduated" tabindex="46">
                </div>
            </div>
            <div id="elementary-scholarships-honors-container" class="schol-hon">
                <h3 class="subsection">Scholarships/Academic Honors Received</h3>
                <div id="elementary-scholarships-honors">
                    <?php
                    if (is_array(json_decode($employee["elementaryScholarshipHonors"], true))) {
                        foreach (json_decode($employee["elementaryScholarshipHonors"], true) as $key => $value) {
                            $keySanitized = htmlspecialchars($key);

                            echo "<div class='input-flex'>";
                            echo "<input type='text' name='elementary-scholarship-honors[$keySanitized][sch-hon]' value='" . htmlspecialchars($value["sch-hon"]) . "' placeholder='Type Here'>
                            <button class='remove-scholarship' type='button'>
                            <svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z' fill-rule='nonzero'></path></svg></button>";
                            echo "</div>";
                        }
                    }
                    ?>
                </div>
                <button type="button" id="add-elementary-scholarship-honors" class="add-btn" tabindex="47">Add</button>
            </div>
            <h3 class="fieldset-section-title">Secondary</h3>
            <div class="input-flex">
                <input type="text" name="secondary-school-name" value="<?= htmlspecialchars($employee["secondarySchoolName"]) ?>" placeholder="Name of School" tabindex="48">
                <input type="text" name="secondary-basic-education" value="<?= htmlspecialchars($employee["secondaryEducationalLevel"]) ?>" placeholder="Basic Education/Degree/Course" tabindex="49">
                <input type="text" name="secondary-highest-level" value="<?= htmlspecialchars($employee["secondaryHighestLevel"]) ?>" placeholder="Highest Level/Units Earned (If not Graduated)" tabindex="50">
            </div>
            <div class="input-flex">
                <div>
                    <label for="secondary-from">From</label>
                    <input type="date" name="secondary-from" value="<?= htmlspecialchars($employee["secondaryFrom"]) ?>" id="secondary-from" tabindex="51">
                </div>
                <div>
                    <label for="secondary-to">To</label>
                    <input type="date" name="secondary-to" value="<?= htmlspecialchars($employee["secondaryTo"]) ?>" id="secondary-to" tabindex="52">
                </div>
                <div>
                    <input list="years" name="secondary-year-graduated" value="<?= htmlspecialchars($employee["secondaryYearGraduated"]) ?>" id="secondary-year-graduated" placeholder="Year Graduated" tabindex="53">
                </div>
            </div>
            <div id="secondary-scholarships-honors-container" class="schol-hon">
                <h3 class="subsection">Scholarships/Academic Honors Received</h3>
                <div id="secondary-scholarships-honors">
                    <?php
                    if (is_array(json_decode($employee["secondaryScholarshipHonors"], true))) {
                        foreach (json_decode($employee["secondaryScholarshipHonors"], true) as $key => $value) {
                            $keySanitized = htmlspecialchars($key);

                            echo "<div class='input-flex'>";
                            echo "<input type='text' name='secondary-scholarship-honors[$keySanitized][sch-hon]' value='" . htmlspecialchars($value["sch-hon"]) . "' placeholder='Type Here'>
                            <button class='remove-scholarship' type='button'>
                            <svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z' fill-rule='nonzero'></path></svg></button>";
                            echo "</div>";
                        }
                    }
                    ?>
                </div>
                <button type="button" id="add-secondary-scholarship-honors" class="add-btn" tabindex="54">Add</button>
            </div>
            <h3 class="fieldset-section-title">Vocational/Trade Course</h3>
            <div class="input-flex">
                <input type="text" name="voctrade-school-name" value="<?= htmlspecialchars($employee["voctradeSchoolName"]) ?>" placeholder="Name of School" tabindex="55">
                <input type="text" name="voctrade-basic-education" value="<?= htmlspecialchars($employee["voctradeEducationalLevel"]) ?>" placeholder="Basic Education/Degree/Course" tabindex="56">
                <input type="text" name="voctrade-highest-level" value="<?= htmlspecialchars($employee["voctradeHighestLevel"]) ?>" placeholder="Highest Level/Units Earned (If not Graduated)" tabindex="57">
            </div>
            <div class="input-flex">
                <div>
                    <label for="voctrade-from">From</label>
                    <input type="date" name="voctrade-from" value="<?= htmlspecialchars($employee["voctradeFrom"]) ?>" id="voctrade-from" tabindex="58">
                </div>
                <div>
                    <label for="voctrade-to">To</label>
                    <input type="date" name="voctrade-to" value="<?= htmlspecialchars($employee["voctradeTo"]) ?>" id="voctrade-to" tabindex="59">
                </div>
                <div>
                    <input list="years" name="voctrade-year-graduated" value="<?= htmlspecialchars($employee["voctradeYearGraduated"]) ?>" id="voctrade-year-graduated" placeholder="Year Graduated" tabindex="60">
                </div>
            </div>
            <div id="voctrade-scholarships-honors-container" class="schol-hon">
                <h3 class="subsection">Scholarships/Academic Honors Received</h3>
                <div id="voctrade-scholarships-honors">
                    <?php
                    if (is_array(json_decode($employee["voctradeScholarshipHonors"], true))) {
                        foreach (json_decode($employee["voctradeScholarshipHonors"], true) as $key => $value) {
                            echo "<div class='input-flex'>";
                            echo "<input type='text' name='voctrade-scholarship-honors[" . htmlspecialchars($key) . "][sch-hon]' value='" . htmlspecialchars($value["sch-hon"]) . "' placeholder='Type Here'>
                            <button class='remove-scholarship' type='button'>
                            <svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z' fill-rule='nonzero'></path></svg></button>";
                            echo "</div>";
                        }
                    }
                    ?>
                </div>
                <button type="button" id="add-voctrade-scholarship-honors" class="add-btn" tabindex="61">Add</button>
            </div>
            <h3 class="fieldset-section-title">College</h3>
            <div class="input-flex">
                <input type="text" name="college-school-name" value="<?= htmlspecialchars($employee["collegeSchoolName"]) ?>" placeholder="Name of School" tabindex="62">
                <input type="text" name="college-basic-education" value="<?= htmlspecialchars($employee["collegeEducationalLevel"]) ?>" placeholder="Basic Education/Degree/Course" tabindex="63">
                <input type="text" name="college-highest-level" value="<?= htmlspecialchars($employee["collegeHighestLevel"]) ?>" placeholder="Highest Level/Units Earned (If not Graduated)" tabindex="64">
            </div>
            <div class="input-flex">
                <div>
                    <label for="college-from">From</label>
                    <input type="date" name="college-from" value="<?= htmlspecialchars($employee["collegeFrom"]) ?>" id="college-from" tabindex="65">
                </div>
                <div>
                    <label for="college-to">To</label>
                    <input type="date" name="college-to" value="<?= htmlspecialchars($employee["collegeTo"]) ?>" id="college-to" tabindex="66">
                </div>
                <div>
                    <input list="years" name="college-year-graduated" value="<?= htmlspecialchars($employee["collegeYearGraduated"]) ?>" id="college-year-graduated" placeholder="Year Graduated" tabindex="67">
                </div>
            </div>
            <div id="college-scholarships-honors-container" class="schol-hon">
                <h3 class="subsection">Scholarships/Academic Honors Received</h3>
                <div id="college-scholarships-honors">
                    <?php
                    if (is_array(json_decode($employee["collegeScholarshipHonors"], true))) {
                        foreach (json_decode($employee["collegeScholarshipHonors"], true) as $key => $value) {
                            echo "<div class='input-flex'>";
                            echo "<input type='text' name='college-scholarship-honors[" . htmlspecialchars($key) . "][sch-hon]' value='" . htmlspecialchars($value["sch-hon"]) . "' placeholder='Type Here'>
                            <button class='remove-scholarship' type='button'>
                            <svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z' fill-rule='nonzero'></path></svg></button>";
                            echo "</div>";
                        }
                    }
                    ?>
                </div>
                <button type="button" id="add-college-scholarship-honors" class="add-btn" tabindex="68">Add</button>
            </div>
            <h3 class="fieldset-section-title">Graduate Studies</h3>
            <div class="input-flex">
                <input type="text" name="graduate-school-name" value="<?= htmlspecialchars($employee["graduateSchoolName"]) ?>" placeholder="Name of School" tabindex="69">
                <input type="text" name="graduate-basic-education" value="<?= htmlspecialchars($employee["graduateEducationalLevel"]) ?>" placeholder="Basic Education/Degree/Course" tabindex="70">
                <input type="text" name="graduate-highest-level" value="<?= htmlspecialchars($employee["graduateHighestLevel"]) ?>" placeholder="Highest Level/Units Earned (If not Graduated)" tabindex="71">
            </div>
            <div class="input-flex">
                <div>
                    <label for="graduate-from">From</label>
                    <input type="date" name="graduate-from" value="<?= htmlspecialchars($employee["graduateFrom"]) ?>" id="graduate-from" tabindex="71">
                </div>
                <div>
                    <label for="graduate-to">To</label>
                    <input type="date" name="graduate-to" value="<?= htmlspecialchars($employee["graduateTo"]) ?>" id="graduate-to" tabindex="72">
                </div>
                <div>
                    <input list="years" name="graduate-year-graduated" value="<?= htmlspecialchars($employee["graduateYearGraduated"]) ?>" id="graduate-year-graduated" placeholder="Year Graduated" tabindex="73">
                </div>
            </div>
            <div id="graduate-scholarships-honors-container" class="schol-hon">
                <h3 class="subsection">Scholarships/Academic Honors Received</h3>
                <div id="graduate-scholarships-honors">
                    <?php
                    if (is_array(json_decode($employee["graduateScholarshipHonors"], true))) {
                        foreach (json_decode($employee["graduateScholarshipHonors"], true) as $key => $value) {
                            echo "<div class='input-flex'>";
                            echo "<input type='text' name='graduate-scholarship-honors[" . htmlspecialchars($key) . "][sch-hon]' value='" . htmlspecialchars($value["sch-hon"]) . "' placeholder='Type Here'>
                            <button class='remove-scholarship' type='button'>
                            <svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z' fill-rule='nonzero'></path></svg></button>";
                            echo "</div>";
                        }
                    }
                    ?>
                </div>
                <button type="button" id="add-graduate-scholarship-honors" class="add-btn" tabindex="74">Add</button>
            </div>
            <h3 class="fieldset-section-title">Other Studies</h3>
            <div id="other-studies-container">
                <?php
                if (is_array(json_decode($employee["others"], true))) {
                    foreach (json_decode($employee["others"], true) as $key => $value) {
                        $keySanitized = htmlspecialchars($key);
                        echo "<div>";
                        echo "<button class='remove-other-studies' type='button'>
                            <svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'>
                                <path d='m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z' fill-rule='nonzero'></path>
                            </svg></button>
                        <div class='input-flex'>
                            <input type='text' name='others[$keySanitized][level]' value='" . htmlspecialchars($value["level"]) . "' placeholder='Level'>
                            <input type='text' name='others[$keySanitized][school-name]' value='" . htmlspecialchars($value["school-name"]) . "' placeholder='Name of School'>
                            <input type='text' name='others[$keySanitized][basic-education]' value='" . htmlspecialchars($value["basic-education"]) . "' placeholder='Basic Education/Degree/Course'>
                            <input type='text' name='others[$keySanitized][highest-level]' value='" . htmlspecialchars($value["highest-level"]) . "' placeholder='Highest Level/Units Earned (If not Graduated)'>
                        </div>
                        <div class='input-flex'>
                            <div>
                                <label for='others-from[$keySanitized]'>From</label>
                                <input type='date' name='others[$keySanitized][from]' value='" . htmlspecialchars($value["from"]) . "' id='others-from[$keySanitized]'>
                            </div>
                            <div>
                                <label for='others-to[$keySanitized]'>To</label>
                                <input type='date' name='others[$keySanitized][to]' value='" . htmlspecialchars($value["to"]) . "' id='others-to[$keySanitized]'>
                            </div>
                            <div>
                                <input list='years' name='others[$keySanitized][year-graduated]' value='" . htmlspecialchars($value["year-graduated"]) . "' placeholder='Year Graduated'>
                            </div>
                        </div>
                        <div id='other-scholarship-honors-container'>
                            <h3 class='subsection'>
                                Other Studies Scholarships/Academic Honors Received</h3>
                            <div class='others-scholarships-honors-$keySanitized'>
                            ";
                        if (isset($value["scholarships"])) {
                            foreach ($value["scholarships"] as $othersKey => $othersValue) {
                                echo "<div class='input-flex'>";
                                echo "<input type='text' name='others[$keySanitized][scholarships][" . htmlspecialchars($othersKey) . "][sch-hon]' value='" . htmlspecialchars($othersValue["sch-hon"]) . "' placeholder='Type Here'>
                                <button class='remove-scholarship other-remove-scholarship' type='button'>
                                <svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z' fill-rule='nonzero'></path></svg></button>";
                                echo "</div>";
                            }
                        }
                        echo "</div>
                            <button type='button' class='add-others-scholarship-honors add-btn' data-random='$keySanitized'>Add</button>
                        </div>";
                        echo "</div>";
                    }
                }
                ?>
            </div>
            <button type="button" id="add-other-studies" class="add-btn">Add</button>
        </fieldset>
        <fieldset>
            <legend>Civil Service Eligibility</legend>
            <div id="eligibilities">
                <?php
                if (is_array(json_decode($employee["eligibility"], true))) {
                    foreach (json_decode($employee["eligibility"], true) as $key =>  $value) {
                        echo "<div>";
                        echo "<button class='remove-eligibility' type='button'>
                            <svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z' fill-rule='nonzero'></path></svg></button>
                        <div class='input-flex'>
                            <input type='text' name='eligibility[" . htmlspecialchars($key) . "][eligibility-name]' value='" . htmlspecialchars($value["eligibility-name"]) . "' placeholder='Eligibility'>
                            <input type='text' name='eligibility[" . htmlspecialchars($key) . "][place-exam]' value='" . htmlspecialchars($value["place-exam"]) . "' placeholder='Place of Exam/Conferment'>
                            <input type='text' name='eligibility[" . htmlspecialchars($key) . "][rating]' value='" . htmlspecialchars($value["rating"]) . "' placeholder='Rating'>
                        </div>
                        <div class='input-flex'>
                            <div>
                                <label for='date-exam[" . htmlspecialchars($key) . "]'>Date of Exam/Conferment</label>
                                <input type='date' name='eligibility[" . htmlspecialchars($key) . "][date-exam-conferment]' value='" . htmlspecialchars($value["date-exam-conferment"]) . "' id='date-exam[" . htmlspecialchars($key) . "]'>
                            </div>
                            <input type='text' name='eligibility[" . htmlspecialchars($key) . "][license]' value='" . htmlspecialchars($value["license"]) . "' placeholder='License Number'>
                            <div>
                                <label for='date-valid[" . htmlspecialchars($key) . "]'>Date of Validity</label>
                                <input type='date' name='eligibility[" . htmlspecialchars($key) . "][date-of-validity]' value='" . htmlspecialchars($value["date-of-validity"]) . "' id='date-valid[" . htmlspecialchars($key) . "]'>
                            </div>
                        </div>";
                        echo "</div>";
                    }
                }
                ?>
            </div>
            <button type="button" id="add-eligibility" class="add-btn" tabindex="75">Add</button>
        </fieldset>
        <fieldset>
            <legend>Work Experience</legend>
            <div id="work-experience-container">
                <?php
                if (is_array(json_decode($employee["workExperience"], true))) {
                    foreach (json_decode($employee["workExperience"], true) as $key => $value) {
                        echo "<div>";
                        echo "<button class='remove-work-experience' type='button'>
                            <svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'><path d='m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z' fill-rule='nonzero'></path></svg></button>
                        <div class='input-flex'>
                            <input type='text' name='workExp[" . htmlspecialchars($key) . "][position]' value='" . htmlspecialchars($value["position"]) . "' placeholder='Position Title'>
                            <input type='text' name='workExp[" . htmlspecialchars($key) . "][company]' value='" . htmlspecialchars($value["company"]) . "' placeholder='Department/Agency/Office/Company'>
                            <input type='number' name='workExp[" . htmlspecialchars($key) . "][monthly-salary]' value='" . htmlspecialchars($value["monthly-salary"]) . "' placeholder='Monthly Salary' step='0.01'>
                        </div>
                        <div class='input-flex'>
                            <div>
                                <label for='work-from[" . htmlspecialchars($key) . "]'>From</label>
                                <input type='date' name='workExp[" . htmlspecialchars($key) . "][from]' value='" . htmlspecialchars($value["from"]) . "' id='work-from[" . htmlspecialchars($key) . "]'>
                            </div>
                            <div>
                                <label for='work-to[" . htmlspecialchars($key) . "]'>To</label>
                                <input type='date' name='workExp[" . htmlspecialchars($key) . "][to]' value='" . htmlspecialchars($value["to"]) . "' id='work-to[" . htmlspecialchars($key) . "]'>
                            </div>
                            <input type='text' name='workExp[" . htmlspecialchars($key) . "][salary-grade]' value='" . htmlspecialchars($value["salary-grade"]) . "' placeholder='Salary/Job/Pay Grade & Step/Increment'>
                            <input type='text' name='workExp[" . htmlspecialchars($key) . "][appointment-status]' value='" . htmlspecialchars($value["appointment-status"]) . "' placeholder='Status of Appointment'>
                            <div>
                                <p class='gov-serv-label'>Government Service</p>
                                <input type='radio' name='workExp[" . htmlspecialchars($key) . "][gov-service]' value='Yes' id='gov-service-yes[" . htmlspecialchars($key) . "]'" . (isset($value["gov-service"]) ? ($value["gov-service"] === "Yes" ? "checked" : "") : "") . ">
                                <label for='gov-service-yes[" . htmlspecialchars($key) . "]'>Yes</label>
                                <input type='radio' name='workExp[" . htmlspecialchars($key) . "][gov-service]' value='No' id='gov-service-no[" . htmlspecialchars($key) . "]'" . (isset($value["gov-service"]) ? ($value["gov-service"] === "No" ? "checked" : "") : "") . ">
                                <label for='gov-service-no[" . htmlspecialchars($key) . "]'>No</label>
                            </div>
                        </div>";
                        echo "</div>";
                    }
                }
                ?>
            </div>
            <button type="button" id="add-work-experience" class="add-btn" tabindex="76">Add</button>
        </fieldset>
        <fieldset>
            <legend>Learning & Development Interventions/Training Programs Attended</legend>
            <div id="learning-training-container">
                <?php
                if (is_array(json_decode($employee["learning_training"], true))) {
                    foreach (json_decode($employee["learning_training"], true) as $key => $value) {
                        echo "<div>";
                        echo "<button class='remove-learning-training' type='button'>
                                <svg clip-rule='evenodd' fill-rule='evenodd' stroke-linejoin='round' stroke-miterlimit='2' viewBox='0 0 24 24' xmlns='http://www.w3.org/2000/svg'>
                                    <path d='m12.002 2.005c5.518 0 9.998 4.48 9.998 9.997 0 5.518-4.48 9.998-9.998 9.998-5.517 0-9.997-4.48-9.997-9.998 0-5.517 4.48-9.997 9.997-9.997zm0 8.933-2.721-2.722c-.146-.146-.339-.219-.531-.219-.404 0-.75.324-.75.749 0 .193.073.384.219.531l2.722 2.722-2.728 2.728c-.147.147-.22.34-.22.531 0 .427.35.75.751.75.192 0 .384-.073.53-.219l2.728-2.728 2.729 2.728c.146.146.338.219.53.219.401 0 .75-.323.75-.75 0-.191-.073-.384-.22-.531l-2.727-2.728 2.717-2.717c.146-.147.219-.338.219-.531 0-.425-.346-.75-.75-.75-.192 0-.385.073-.531.22z' fill-rule='nonzero'></path>
                                </svg></button>
                            <div class='input-flex'>
                                <input type='text' name='learningTraining[$key][training-title]' value='" . htmlspecialchars($value["training-title"]) . "' placeholder='Title'>
                                <input type='text' name='learningTraining[$key][type-ld]' value='" . htmlspecialchars($value["type-ld"]) . "' placeholder='Type of LD'>
                                <input type='number' name='learningTraining[$key][hours]' value='" . htmlspecialchars($value["hours"]) . "' placeholder='Number of Hours'>
                            </div>
                            <div class='input-flex'>
                                <input type='text' name='learningTraining[$key][conducted-by]' value='" . htmlspecialchars($value["conducted-by"]) . "' placeholder='Conducted/Sponsored By'>
                                <div>
                                    <label for='from[$key]'>From</label>
                                    <input type='date' id='from[$key]' name='learningTraining[$key][from]' value='" . htmlspecialchars($value["from"]) . "'>
                                </div>
                                <div>
                                    <label for='to[$key]'>To</label>
                                    <input type='date' id='to[$key]' name='learningTraining[$key][to]' value='" . htmlspecialchars($value["to"]) . "'>
                                </div>
                            </div>";
                        echo "</div>";
                    }
                }
                ?>
            </div>
            <button type="button" id="learning-training" class="add-btn" tabindex="77">Add</button>
        </fieldset>
        <button type="submit" tabindex="78">Update Record</button>
    </form>
    <?php $years = range(date('Y'), 1960) ?>
    <datalist id="years">
        <?php foreach ($years as $year) : ?>
            <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
        <?php endforeach; ?>
    </datalist>
</main>
<?php include_once "partials/footer.partial.php" ?>