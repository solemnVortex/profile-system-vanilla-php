<?php

use Ocd\Profilesystemocd\Controller\SessionController;

include_once "partials/header.partial.php" ?>

<main>
    <h1 class="page-title">Add Record</h1>
    <?php
    if (SessionController::getFlashMessage("status")) {
        echo "<p class='creation-status success'>" . SessionController::getFlashMessage("message") . "</p>";
    }
    if (SessionController::getFlashMessage("status") === false) {
        echo "<p class='creation-status error'>" . SessionController::getFlashMessage("message") . "</p>";
    }
    ?>
    <form action="/profilesystemocd/create-employee" id="main-form" enctype="multipart/form-data" method="POST">
        <input type="hidden" name="csrf_token" value="<?= SessionController::getCsrf() ?>">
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
                <input type="text" name="surname" placeholder="Surname" tabindex="2">
                <input type="text" name="firstname" placeholder="First Name" tabindex="3">
                <input type="text" name="middlename" placeholder="Middle Name" tabindex="4">
                <input type="text" name="extension-name" placeholder="Extension Name" tabindex="5">
            </div>
            <div class="input-flex">
                <div>
                    <label for="dateOfBirth">Date of Birth</label>
                    <input type="date" name="date-of-birth" id="dateOfBirth" tabindex="6">
                </div>
                <div>
                    <input type="text" name="place-of-birth" placeholder="Place of Birth" tabindex="7" id="placeOfBirth">
                </div>
                <div>
                    <input type="text" name="citizenship" placeholder="Citizenship" tabindex="8">
                </div>
                <div>
                    <input type="radio" name="sex" id="male" value="Male" tabindex="9">
                    <label for="male">Male</label>
                    <input type="radio" name="sex" id="female" value="Female">
                    <label for="female">Female</label>
                </div>
            </div>
            <div class="input-flex">
                <input type="number" name="height" placeholder="Height" step="0.01" tabindex="10">
                <input type="number" name="weight" placeholder="Weight" step="0.01" tabindex="11">
                <input type="text" name="blood-type" placeholder="Blood Type" tabindex="12">
                <input type="text" name="civil-status" placeholder="Civil Status" tabindex="13">
            </div>
            <div class="input-flex">
                <input type="text" name="residential-address" placeholder="Residential Address" tabindex="14">
                <input type="text" name="permanent-address" placeholder="Permanent Address" tabindex="15">
            </div>
            <div class="input-flex">
                <input type="text" name="mobile-number" placeholder="Mobile Number" tabindex="16">
                <input type="text" name="telephone" placeholder="Telephone Number" tabindex="17">
                <input type="email" name="email" placeholder="Email Address" tabindex="18">
            </div>
            <div class="input-flex">
                <input type="text" name="gsis" placeholder="GSIS ID No." tabindex="19">
                <input type="text" name="pagibig" placeholder="Pagibig No." tabindex="20">
                <input type="text" name="philhealth" placeholder="Philhealth No." tabindex="21">
            </div>
            <div class="input-flex">
                <input type="text" name="sss" placeholder="SSS No." tabindex="22">
                <input type="text" name="tin" placeholder="TIN No." tabindex="23">
                <input type="text" name="agency-emp-number" placeholder="Agency Employee Number" tabindex="24">
            </div>
        </fieldset>
        <fieldset>
            <legend>Family Background</legend>
            <h3 class="fieldset-section-title">Spouse</h3>
            <div class="input-flex">
                <input type="text" name="spouse-surname" placeholder="Surname" tabindex="25">
                <input type="text" name="spouse-firstname" placeholder="First Name" tabindex="26">
                <input type="text" name="spouse-middlename" placeholder="Middle Name" tabindex="27">
                <input type="text" name="spouse-extension-name" placeholder="Extension Name" tabindex="28">
            </div>
            <div class="input-flex">
                <input type="text" name="spouse-occupation" placeholder="Occupation" tabindex="29">
                <input type="text" name="employer-business-name" placeholder="Employer/Business Name" tabindex="30">
            </div>
            <div class="input-flex">
                <input type="text" name="business-address" placeholder="Business Address" tabindex="31">
                <input type="text" name="spouse-telephone" placeholder="Telephone" tabindex="32">
            </div>
            <div id="children">
                <h3 class="subsection">Children</h3>
                <div id="children-container">
                </div>

                <button type="button" class="add-btn" id="add-children" tabindex="33">Add</button>
            </div>
            <h3 class="fieldset-section-title">Father</h3>
            <div class="input-flex">
                <input type="text" name="father-surname" placeholder="Surname" tabindex="34">
                <input type="text" name="father-firstname" placeholder="First Name" tabindex="35">
                <input type="text" name="father-middlename" placeholder="Middle Name" tabindex="36">
                <input type="text" name="father-extension-name" placeholder="Extension Name" tabindex="37">
            </div>
            <h3 class="fieldset-section-title">Mother (Maiden)</h3>
            <div class="input-flex">
                <input type="text" name="mother-surname" placeholder="Surname" tabindex="38">
                <input type="text" name="mother-firstname" placeholder="First Name" tabindex="39">
                <input type="text" name="mother-middlename" placeholder="Middle Name" tabindex="40">
            </div>
        </fieldset>
        <fieldset id="educ-bg">
            <legend>Educational Background</legend>
            <h3 class="fieldset-section-title">Elementary</h3>
            <div class="input-flex">
                <input type="text" name="elementary-school-name" placeholder="Name of School" tabindex="41">
                <input type="text" name="elementary-basic-education" placeholder="Basic Education/Degree/Course" tabindex="42">
                <input type="text" name="elementary-highest-level" placeholder="Highest Level/Units Earned (If not Graduated)" tabindex="43">
            </div>
            <div class="input-flex">
                <div>
                    <label for="elementary-from">From</label>
                    <input type="date" name="elementary-from" id="elementary-from" tabindex="44">
                </div>
                <div>
                    <label for="elementary-to">To</label>
                    <input type="date" name="elementary-to" id="elementary-to" tabindex="45">
                </div>
                <div>
                    <input list="years" name="elementary-year-graduated" id="elementary-year-graduated" placeholder="Year Graduated" tabindex="46">
                </div>
            </div>
            <div id="elementary-scholarships-honors-container" class="schol-hon">
                <h3 class="subsection">Scholarships/Academic Honors Received</h3>
                <div id="elementary-scholarships-honors">
                </div>
                <button type="button" id="add-elementary-scholarship-honors" class="add-btn" tabindex="47">Add</button>
            </div>
            <h3 class="fieldset-section-title">Secondary</h3>
            <div class="input-flex">
                <input type="text" name="secondary-school-name" placeholder="Name of School" tabindex="48">
                <input type="text" name="secondary-basic-education" placeholder="Basic Education/Degree/Course" tabindex="49">
                <input type="text" name="secondary-highest-level" placeholder="Highest Level/Units Earned (If not Graduated)" tabindex="50">
            </div>
            <div class="input-flex">
                <div>
                    <label for="secondary-from">From</label>
                    <input type="date" name="secondary-from" id="secondary-from" tabindex="51">
                </div>
                <div>
                    <label for="secondary-to">To</label>
                    <input type="date" name="secondary-to" id="secondary-to" tabindex="52">
                </div>
                <div>
                    <input list="years" name="secondary-year-graduated" id="secondary-year-graduated" placeholder="Year Graduated" tabindex="53">
                </div>
            </div>
            <div id="secondary-scholarships-honors-container" class="schol-hon">
                <h3 class="subsection">Scholarships/Academic Honors Received</h3>
                <div id="secondary-scholarships-honors">
                </div>
                <button type="button" id="add-secondary-scholarship-honors" class="add-btn" tabindex="54">Add</button>
            </div>
            <h3 class="fieldset-section-title">Vocational/Trade Course</h3>
            <div class="input-flex">
                <input type="text" name="voctrade-school-name" placeholder="Name of School" tabindex="55">
                <input type="text" name="voctrade-basic-education" placeholder="Basic Education/Degree/Course" tabindex="56">
                <input type="text" name="voctrade-highest-level" placeholder="Highest Level/Units Earned (If not Graduated)" tabindex="57">
            </div>
            <div class="input-flex">
                <div>
                    <label for="voctrade-from">From</label>
                    <input type="date" name="voctrade-from" id="voctrade-from" tabindex="58">
                </div>
                <div>
                    <label for="voctrade-to">To</label>
                    <input type="date" name="voctrade-to" id="voctrade-to" tabindex="59">
                </div>
                <div>
                    <input list="years" name="voctrade-year-graduated" id="voctrade-year-graduated" placeholder="Year Graduated" tabindex="60">
                </div>
            </div>
            <div id="voctrade-scholarships-honors-container" class="schol-hon">
                <h3 class="subsection">Scholarships/Academic Honors Received</h3>
                <div id="voctrade-scholarships-honors">
                </div>
                <button type="button" id="add-voctrade-scholarship-honors" class="add-btn" tabindex="61">Add</button>
            </div>
            <h3 class="fieldset-section-title">College</h3>
            <div class="input-flex">
                <input type="text" name="college-school-name" placeholder="Name of School" tabindex="62">
                <input type="text" name="college-basic-education" placeholder="Basic Education/Degree/Course" tabindex="63">
                <input type="text" name="college-highest-level" placeholder="Highest Level/Units Earned (If not Graduated)" tabindex="64">
            </div>
            <div class="input-flex">
                <div>
                    <label for="college-from">From</label>
                    <input type="date" name="college-from" id="college-from" tabindex="65">
                </div>
                <div>
                    <label for="college-to">To</label>
                    <input type="date" name="college-to" id="college-to" tabindex="66">
                </div>
                <div>
                    <input list="years" name="college-year-graduated" id="college-year-graduated" placeholder="Year Graduated" tabindex="67">
                </div>
            </div>
            <div id="college-scholarships-honors-container" class="schol-hon">
                <h3 class="subsection">Scholarships/Academic Honors Received</h3>
                <div id="college-scholarships-honors">
                </div>
                <button type="button" id="add-college-scholarship-honors" class="add-btn" tabindex="68">Add</button>
            </div>
            <h3 class="fieldset-section-title">Graduate Studies</h3>
            <div class="input-flex">
                <input type="text" name="graduate-school-name" placeholder="Name of School" tabindex="69">
                <input type="text" name="graduate-basic-education" placeholder="Basic Education/Degree/Course" tabindex="70">
                <input type="text" name="graduate-highest-level" placeholder="Highest Level/Units Earned (If not Graduated)" tabindex="71">
            </div>
            <div class="input-flex">
                <div>
                    <label for="graduate-from">From</label>
                    <input type="date" name="graduate-from" id="graduate-from" tabindex="71">
                </div>
                <div>
                    <label for="graduate-to">To</label>
                    <input type="date" name="graduate-to" id="graduate-to" tabindex="72">
                </div>
                <div>
                    <input list="years" name="graduate-year-graduated" id="graduate-year-graduated" placeholder="Year Graduated" tabindex="73">
                </div>
            </div>
            <div id="graduate-scholarships-honors-container" class="schol-hon">
                <h3 class="subsection">Scholarships/Academic Honors Received</h3>
                <div id="graduate-scholarships-honors">
                </div>
                <button type="button" id="add-graduate-scholarship-honors" class="add-btn" tabindex="74">Add</button>
            </div>
            <h3 class="fieldset-section-title">Other Studies</h3>
            <div id="other-studies-container">

            </div>
            <button type="button" id="add-other-studies" class="add-btn">Add</button>
        </fieldset>
        <fieldset>
            <legend>Civil Service Eligibility</legend>
            <div id="eligibilities">
            </div>
            <button type="button" id="add-eligibility" class="add-btn" tabindex="75">Add</button>
        </fieldset>
        <fieldset>
            <legend>Work Experience</legend>
            <div id="work-experience-container">
            </div>
            <button type="button" id="add-work-experience" class="add-btn" tabindex="76">Add</button>
        </fieldset>
        <fieldset>
            <legend>Learning & Development Interventions/Training Programs Attended</legend>
            <div id="learning-training-container">
            </div>
            <button type="button" id="learning-training" class="add-btn" tabindex="77">Add</button>
        </fieldset>
        <button type="submit" tabindex="78">Add Record</button>
    </form>
    <?php $years = range(date('Y'), 1960) ?>
    <datalist id="years">
        <?php foreach ($years as $year) : ?>
            <option value="<?php echo $year; ?>"><?php echo $year; ?></option>
        <?php endforeach; ?>
    </datalist>
</main>

<?php include_once "partials/footer.partial.php" ?>