<?php

use Ocd\Profilesystemocd\Controller\SessionController;

if (isset($_GET["tab"])) { ?>
    <div class="pds-control">
        <button type="button" data-tab-name="personal" class=<?= isset($_GET["tab"]) && $_GET["tab"] === "personal" ? "active" : "" ?>>Personal</button>
        <button type="button" data-tab-name="educational-background" class=<?= isset($_GET["tab"]) && $_GET["tab"] === "educational-background" ? "active" : "" ?>>Educational</button>
        <button type="button" data-tab-name="civil-service-eligibility" class=<?= isset($_GET["tab"]) && $_GET["tab"] === "civil-service-eligibility" ? "active" : "" ?>>Eligibility</button>
        <button type="button" data-tab-name="work-experience" class=<?= isset($_GET["tab"]) && $_GET["tab"] === "work-experience" ? "active" : "" ?>>Work Experience</button>
        <button type="button" data-tab-name="trainings" class=<?= isset($_GET["tab"]) && $_GET["tab"] === "trainings" ? "active" : "" ?>>L&D / Trainings</button>
        <button type="button" data-tab-name="manage" class=<?= isset($_GET["tab"]) && $_GET["tab"] === "manage" ? "active" : "" ?>>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                <path d="M24 13.616v-3.232c-1.651-.587-2.694-.752-3.219-2.019v-.001c-.527-1.271.1-2.134.847-3.707l-2.285-2.285c-1.561.742-2.433 1.375-3.707.847h-.001c-1.269-.526-1.435-1.576-2.019-3.219h-3.232c-.582 1.635-.749 2.692-2.019 3.219h-.001c-1.271.528-2.132-.098-3.707-.847l-2.285 2.285c.745 1.568 1.375 2.434.847 3.707-.527 1.271-1.584 1.438-3.219 2.02v3.232c1.632.58 2.692.749 3.219 2.019.53 1.282-.114 2.166-.847 3.707l2.285 2.286c1.562-.743 2.434-1.375 3.707-.847h.001c1.27.526 1.436 1.579 2.019 3.219h3.232c.582-1.636.75-2.69 2.027-3.222h.001c1.262-.524 2.12.101 3.698.851l2.285-2.286c-.744-1.563-1.375-2.433-.848-3.706.527-1.271 1.588-1.44 3.221-2.021zm-12 2.384c-2.209 0-4-1.791-4-4s1.791-4 4-4 4 1.791 4 4-1.791 4-4 4z" />
            </svg>
            Manage</button>
    </div>
<?php } ?>
<?php

switch (($_GET["tab"]) ?? "") {
    case "personal": ?>
        <p class='last-modified'>Last Modified: <?= (new DateTime($employee["modified_at"]))->format("d M Y h:i A") ?></p>
        <div id="personal">
            <div class="profile-name">
                <img src="/profilesystemocd/employee/profile-image?id=<?= $_GET["id"] ?>" id="profile-image" alt="Profile Picture" />

                <div>
                    <div class="name-container">
                        <div class="detail">
                            <span>First Name: </span>
                            <p><?= htmlspecialchars($employee["firstname"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Middle Name: </span>
                            <p><?= htmlspecialchars($employee["middlename"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Surname: </span>
                            <p><?= htmlspecialchars($employee["surname"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Extension Name: </span>
                            <p><?= htmlspecialchars($employee["extensionName"]) ?></p>
                        </div>
                    </div>
                    <div>
                        <div class="detail">
                            <span>Sex: </span>
                            <p><?= htmlspecialchars($employee["sex"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Email: </span>
                            <p><?= htmlspecialchars($employee["email"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Mobile: </span>
                            <p><?= htmlspecialchars($employee["mobileNumber"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Telephone: </span>
                            <p><?= htmlspecialchars($employee["telephone"]) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="gov-ids">
                <div>
                    <p>GSIS</p>
                    <p><?= htmlspecialchars($employee["gsis"]) ?></p>
                </div>
                <div>
                    <p>SSS</p>
                    <p><?= htmlspecialchars($employee["sss"]) ?></p>
                </div>
                <div>
                    <p>PHILHEALTH</p>
                    <p><?= htmlspecialchars($employee["philhealth"]) ?></p>
                </div>
                <div>
                    <p>PAGIBIG</p>
                    <p><?= htmlspecialchars($employee["pagibig"]) ?></p>
                </div>
                <div>
                    <p>TIN</p>
                    <p><?= htmlspecialchars($employee["tin"]) ?></p>
                </div>
                <div>
                    <p>AGENCY EMPLOYEE NUMBER</p>
                    <p><?= htmlspecialchars($employee["agencyEmployeeNumber"]) ?></p>
                </div>
            </div>
            <div class="personal-miscellaneous">
                <div class="detail">
                    <span>Date of Birth</span>
                    <p><?= htmlspecialchars($employee["dateOfBirth"]) ?></p>
                </div>
                <div class="detail">
                    <span>Place of Birth</span>
                    <p><?= htmlspecialchars($employee["placeOfBirth"]) ?></p>
                </div>
                <div class="detail">
                    <span>Citizenship</span>
                    <p><?= htmlspecialchars($employee["citizenship"]) ?></p>
                </div>
                <div class="detail">
                    <span>Civil Status</span>
                    <p><?= htmlspecialchars($employee["civilStatus"]) ?></p>
                </div>
                <div class="detail">
                    <span>Height</span>
                    <p><?= htmlspecialchars($employee["height"]) ?> m</p>
                </div>
                <div class="detail">
                    <span>Weight</span>
                    <p><?= htmlspecialchars($employee["weight"]) ?> kg</p>
                </div>
                <div class="detail">
                    <span>Blood Type</span>
                    <p><?= htmlspecialchars($employee["bloodType"]) ?></p>
                </div>
            </div>
            <div class="address">
                <div class="detail">
                    <span>Residential Address</span>
                    <p><?= htmlspecialchars($employee["residentialAddress"]) ?></p>
                </div>
                <div class="detail">
                    <span>Permanent Address</span>
                    <p><?= htmlspecialchars($employee["permanentAddress"]) ?></p>
                </div>
            </div>
            <div class="family-bg">
                <h1>Family Background</h1>
                <div class="spouse">
                    <h3>SPOUSE</h3>
                    <div class="detail">
                        <span>First Name: </span>
                        <p><?= htmlspecialchars($employee["spouseFirstname"]) ?></p>
                    </div>
                    <div class="detail">
                        <span>Middle Name: </span>
                        <p><?= htmlspecialchars($employee["spouseMiddlename"]) ?></p>
                    </div>
                    <div class="detail">
                        <span>Surname: </span>
                        <p><?= htmlspecialchars($employee["spouseSurname"]) ?></p>
                    </div>
                    <div class="detail">
                        <span>Extension Name: </span>
                        <p><?= htmlspecialchars($employee["spouseExtensionName"]) ?></p>
                    </div>
                    <div class="spouse-misc">
                        <div class="detail">
                            <span>Telephone: </span>
                            <p><?= htmlspecialchars($employee["spouseTelephone"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Occupation: </span>
                            <p><?= htmlspecialchars($employee["spouseOccupation"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Employer/Business Name: </span>
                            <p><?= htmlspecialchars($employee["employerOrBusinessName"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Business Address: </span>
                            <p><?= htmlspecialchars($employee["businessAddress"]) ?></p>
                        </div>
                    </div>
                    <div class="children">
                        <p><strong>CHILDREN</strong></p>
                        <table class="children-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Birthdate (YYYY-mm-dd)</th>
                                </tr>
                            </thead>
                            <?php
                            if (is_array(json_decode($employee["children"], true))) {
                                foreach (json_decode($employee["children"], true) as $child) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($child["name"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($child["bdate"]) . "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr>";
                                echo "<td colspan='2' style='text-align: center; color: rgba(255,255,255,0.5);font-style:italic;'>No Children</td>";
                                echo "</tr>";
                            }
                            ?>
                        </table>
                    </div>
                </div>
                <div class="parents">
                    <div class="father">
                        <h3>FATHER</h3>
                        <div class="detail">
                            <span>First Name: </span>
                            <p><?= htmlspecialchars($employee["fatherFirstname"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Middle Name: </span>
                            <p><?= htmlspecialchars($employee["fatherMiddlename"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Surname: </span>
                            <p><?= htmlspecialchars($employee["fatherSurname"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Extension Name: </span>
                            <p><?= htmlspecialchars($employee["fatherExtensionName"]) ?></p>
                        </div>
                    </div>
                    <div class="mother">
                        <h3>MOTHER (MAIDEN)</h3>
                        <div class="detail">
                            <span>First Name: </span>
                            <p><?= htmlspecialchars($employee["motherFirstname"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Middle Name: </span>
                            <p><?= htmlspecialchars($employee["motherMiddlename"]) ?></p>
                        </div>
                        <div class="detail">
                            <span>Surname: </span>
                            <p><?= htmlspecialchars($employee["motherSurname"]) ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php break;
    case "educational-background": ?>
        <p class='last-modified'>Last Modified: <?= (new DateTime($employee["modified_at"]))->format("d M Y h:i A") ?></p>
        <div id="educational-background">
            <div class="elementary">
                <h3 class="level">Elementary</h3>
                <div class="detail">
                    <span>School Name: </span>
                    <p><?= htmlspecialchars($employee["elementarySchoolName"]) ?></p>
                </div>
                <div class="detail">
                    <span>Basic/Degree/Course: </span>
                    <p><?= htmlspecialchars($employee["elementaryEducationalLevel"]) ?></p>
                </div>
                <div class="detail">
                    <span>Period of Attendance (YYYY-mm-dd): </span>
                    <p><?= htmlspecialchars($employee["elementaryFrom"]) ?> - <?= htmlspecialchars($employee["elementaryTo"]) ?></p>
                </div>
                <div class="detail">
                    <span>Highest Level/Units Earned: </span>
                    <p><?= htmlspecialchars($employee["elementaryHighestLevel"]) ?></p>
                </div>
                <div class="detail">
                    <span>Year Graduated: </span>
                    <p><?= htmlspecialchars($employee["elementaryYearGraduated"]) ?></p>
                </div>
                <div class="scholarship-honors">
                    <table>
                        <thead>
                            <tr>
                                <th>Scholarship/Academic Honors Received</th>
                            </tr>
                        </thead>
                        <?php
                        if (is_array(json_decode($employee["elementaryScholarshipHonors"], true))) {
                            foreach (json_decode($employee["elementaryScholarshipHonors"], true) as $sch_hon) {
                                echo "<tr><td>" . htmlspecialchars($sch_hon["sch-hon"]) . "</td></tr>";
                            }
                        } else {
                            echo "<tr><td style='text-align: center;'><p>N/A</p></td></tr>";
                        }
                        ?>
                    </table>
                </div>
            </div>
            <div class="secondary">
                <h3 class="level">Secondary</h3>
                <div class="detail">
                    <span>School Name: </span>
                    <p><?= htmlspecialchars($employee["secondarySchoolName"]) ?></p>
                </div>
                <div class="detail">
                    <span>Basic/Degree/Course: </span>
                    <p><?= htmlspecialchars($employee["secondaryEducationalLevel"]) ?></p>
                </div>
                <div class="detail">
                    <span>Period of Attendance (YYYY-mm-dd): </span>
                    <p><?= htmlspecialchars($employee["secondaryFrom"]) ?> - <?= htmlspecialchars($employee["secondaryTo"]) ?></p>
                </div>
                <div class="detail">
                    <span>Highest Level/Units Earned: </span>
                    <p><?= htmlspecialchars($employee["secondaryHighestLevel"]) ?></p>
                </div>
                <div class="detail">
                    <span>Year Graduated: </span>
                    <p><?= htmlspecialchars($employee["secondaryYearGraduated"]) ?></p>
                </div>
                <div class="scholarship-honors">
                    <table>
                        <thead>
                            <tr>
                                <th>Scholarship/Academic Honors Received</th>
                            </tr>
                        </thead>
                        <?php
                        if (is_array(json_decode($employee["secondaryScholarshipHonors"], true))) {
                            foreach (json_decode($employee["secondaryScholarshipHonors"], true) as $sch_hon) {
                                echo "<tr><td>" . htmlspecialchars($sch_hon["sch-hon"]) . "</td></tr>";
                            }
                        } else {
                            echo "<tr><td style='text-align: center;'><p>N/A</p></td></tr>";
                        }
                        ?>
                    </table>
                </div>
            </div>
            <div class="voctrade">
                <h3 class="level">Vocational/Trade Course</h3>
                <div class="detail">
                    <span>School Name: </span>
                    <p><?= htmlspecialchars($employee["voctradeSchoolName"]) ?></p>
                </div>
                <div class="detail">
                    <span>Basic/Degree/Course: </span>
                    <p><?= htmlspecialchars($employee["voctradeEducationalLevel"]) ?></p>
                </div>
                <div class="detail">
                    <span>Period of Attendance (YYYY-mm-dd): </span>
                    <p><?= htmlspecialchars($employee["voctradeFrom"]) ?> - <?= htmlspecialchars($employee["voctradeTo"]) ?></p>
                </div>
                <div class="detail">
                    <span>Highest Level/Units Earned: </span>
                    <p><?= htmlspecialchars($employee["voctradeHighestLevel"]) ?></p>
                </div>
                <div class="detail">
                    <span>Year Graduated: </span>
                    <p><?= htmlspecialchars($employee["voctradeYearGraduated"]) ?></p>
                </div>
                <div class="scholarship-honors">
                    <table>
                        <thead>
                            <tr>
                                <th>Scholarship/Academic Honors Received</th>
                            </tr>
                        </thead>
                        <?php
                        if (is_array(json_decode($employee["voctradeScholarshipHonors"], true))) {
                            foreach (json_decode($employee["voctradeScholarshipHonors"], true) as $sch_hon) {
                                echo "<tr><td>" . htmlspecialchars($sch_hon["sch-hon"]) . "</td></tr>";
                            }
                        } else {
                            echo "<tr><td style='text-align: center;'><p>N/A</p></td></tr>";
                        }
                        ?>
                    </table>
                </div>
            </div>
            <div class="college">
                <h3 class="level">College</h3>
                <div class="detail">
                    <span>School Name: </span>
                    <p><?= htmlspecialchars($employee["collegeSchoolName"]) ?></p>
                </div>
                <div class="detail">
                    <span>Basic/Degree/Course: </span>
                    <p><?= htmlspecialchars($employee["collegeEducationalLevel"]) ?></p>
                </div>
                <div class="detail">
                    <span>Period of Attendance (YYYY-mm-dd): </span>
                    <p><?= htmlspecialchars($employee["collegeFrom"]) ?> - <?= htmlspecialchars($employee["collegeTo"]) ?></p>
                </div>
                <div class="detail">
                    <span>Highest Level/Units Earned: </span>
                    <p><?= htmlspecialchars($employee["collegeHighestLevel"]) ?></p>
                </div>
                <div class="detail">
                    <span>Year Graduated: </span>
                    <p><?= htmlspecialchars($employee["collegeYearGraduated"]) ?></p>
                </div>
                <div class="scholarship-honors">
                    <table>
                        <thead>
                            <tr>
                                <th>Scholarship/Academic Honors Received</th>
                            </tr>
                        </thead>
                        <?php
                        if (is_array(json_decode($employee["collegeScholarshipHonors"], true))) {
                            foreach (json_decode($employee["collegeScholarshipHonors"], true) as $sch_hon) {
                                echo "<tr><td>" . htmlspecialchars($sch_hon["sch-hon"]) . "</td></tr>";
                            }
                        } else {
                            echo "<tr><td style='text-align: center;'><p>N/A</p></td></tr>";
                        }
                        ?>
                    </table>
                </div>
            </div>
            <div class="graduate">
                <h3 class="level">Graduate</h3>
                <div class="detail">
                    <span>School Name: </span>
                    <p><?= htmlspecialchars($employee["graduateSchoolName"]) ?></p>
                </div>
                <div class="detail">
                    <span>Basic/Degree/Course: </span>
                    <p><?= htmlspecialchars($employee["graduateEducationalLevel"]) ?></p>
                </div>
                <div class="detail">
                    <span>Period of Attendance (YYYY-mm-dd): </span>
                    <p><?= htmlspecialchars($employee["graduateFrom"]) ?> - <?= htmlspecialchars($employee["graduateTo"]) ?></p>
                </div>
                <div class="detail">
                    <span>Highest Level/Units Earned: </span>
                    <p><?= htmlspecialchars($employee["graduateHighestLevel"]) ?></p>
                </div>
                <div class="detail">
                    <span>Year Graduated: </span>
                    <p><?= htmlspecialchars($employee["graduateYearGraduated"]) ?></p>
                </div>
                <div class="scholarship-honors">
                    <table>
                        <thead>
                            <tr>
                                <th>Scholarship/Academic Honors Received</th>
                            </tr>
                        </thead>
                        <?php
                        if (is_array(json_decode($employee["graduateScholarshipHonors"], true))) {
                            foreach (json_decode($employee["graduateScholarshipHonors"], true) as $sch_hon) {
                                echo "<tr><td>" . htmlspecialchars($sch_hon["sch-hon"]) . "</td></tr>";
                            }
                        } else {
                            echo "<tr><td style='text-align: center;'><p>N/A</p></td></tr>";
                        }
                        ?>
                    </table>
                </div>
            </div>
            <div class="other-studies">
                <h3 class="level">Other Studies</h3>
                <?php
                if (is_array(json_decode($employee["others"], true))) {
                    foreach (json_decode($employee["others"], true) as $other) {
                        echo "<div class='detail'>";
                        echo "<span>Educational Level:</span>";
                        echo "<p>" . htmlspecialchars($other["level"]) . "</p>";
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>School Name:</span>";
                        echo "<p>" . htmlspecialchars($other["school-name"]) . "</p>";
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Basic/Degree/Course:</span>";
                        echo "<p>" . htmlspecialchars($other["basic-education"]) . "</p>";
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Period of Attendance (YYYY-mm-dd):</span>";
                        echo "<p>" . htmlspecialchars($other["from"]) . " - " . htmlspecialchars($other["to"]) . "</p>";
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Highest Level/Units Earned:</span>";
                        echo "<p>" . htmlspecialchars($other["highest-level"]) . "</p>";
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Year Graduated:</span>";
                        echo "<p>" . htmlspecialchars($other["year-graduated"]) . "</p>";
                        echo "</div>";

                        echo "<div class='scholarship-honors'>";
                        echo "<table>";
                        echo "<thead>";
                        echo "<tr>";
                        echo "<th>Scholarship/Academic Honors Received</th>";
                        echo "</tr>";
                        echo "</thead>";
                        if (!empty($other["scholarships"])) {
                            foreach ($other["scholarships"] as $sch_hon) {
                                echo "<tr><td>" . htmlspecialchars($sch_hon["sch-hon"]) . "</td></tr>";
                            }
                        } else {
                            echo "<tr><td style='text-align: center;'><p>N/A</p></td></tr>";
                        }
                        echo "</table>";
                        echo "</div>";
                    }
                } else {
                    echo "<p class='no-other-studies' style='text-align: center; color: rgba(255,255,255,0.5);font-style:italic;'>No Other Studies</p>";
                }
                ?>
            </div>
        <?php break;
    case "civil-service-eligibility": ?>
            <p class='last-modified'>Last Modified: <?= (new DateTime($employee["modified_at"]))->format("d M Y h:i A") ?></p>
            <div id="civil-service-eligibility">
                <h1>Civil Service Eligibility</h1>
                <?php
                if (is_array(json_decode($employee["eligibility"], true))) {
                    foreach (json_decode($employee["eligibility"], true) as $eligibility) {
                        echo "<div class='eligibility-container'>";
                        echo "<div class='detail'>";
                        echo "<span>Eligibility: </span>";
                        if ($eligibility["eligibility-name"] != "") {
                            echo "<p class='highlighted'>" . htmlspecialchars($eligibility["eligibility-name"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Rating: </span>";
                        if ($eligibility["rating"] != "") {
                            echo "<p>" . htmlspecialchars($eligibility["rating"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Place of Examination/Conferment: </span>";
                        if ($eligibility["place-exam"] != "") {
                            echo "<p>" . htmlspecialchars($eligibility["place-exam"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Date of Examination/Conferment: </span>";
                        if ($eligibility["date-exam-conferment"] != "") {
                            echo "<p>" . htmlspecialchars($eligibility["date-exam-conferment"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>License Number: </span>";
                        if ($eligibility["license"] != "") {
                            echo "<p>" . htmlspecialchars($eligibility["license"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Date of Validity: </span>";
                        if ($eligibility["date-of-validity"] != "") {
                            echo "<p>" . htmlspecialchars($eligibility["date-of-validity"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";
                        echo "</div>";
                    }
                }
                ?>
            </div>
        <?php break;
    case "work-experience": ?>
            <p class='last-modified'>Last Modified: <?= (new DateTime($employee["modified_at"]))->format("d M Y h:i A") ?></p>
            <div id="work-experience">
                <h1>Work Experience</h1>
                <?php
                if (is_array(json_decode($employee["workExperience"], true)))
                    foreach (json_decode($employee["workExperience"], true) as $exp) {
                        echo "<div class='work-experience-container'>";

                        echo "<div class='detail'>";
                        echo "<span>Position: </span>";
                        if ($exp["position"] != "") {
                            echo "<p class='highlighted'>" . htmlspecialchars($exp["position"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Appointment: </span>";
                        if ($exp["appointment-status"] != "") {
                            echo "<p>" . htmlspecialchars($exp["appointment-status"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Organization: </span>";
                        if ($exp["company"] != "") {
                            echo "<p>" . htmlspecialchars($exp["company"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Government Service: </span>";
                        if (isset($exp["gov-service"]) && $exp["gov-service"] != "") {
                            echo "<p>" . htmlspecialchars($exp["gov-service"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Inclusive Dates (YYYY-mm-dd): </span>";
                        echo "<p>" . htmlspecialchars($exp["from"]) . " - " . htmlspecialchars($exp["to"]) . "</p>";
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Monthly Salary: </span>";
                        if ($exp["monthly-salary"] != "") {
                            echo "<p>" . number_format(htmlspecialchars($exp["monthly-salary"]), 2, ".", ",") . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Salary Structure: </span>";
                        if ($exp["salary-grade"] != "") {
                            echo "<p>" . htmlspecialchars($exp["salary-grade"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "</div>";
                    }
                ?>
            </div>
        <?php break;
    case "trainings": ?>
            <p class='last-modified'>Last Modified: <?= (new DateTime($employee["modified_at"]))->format("d M Y h:i A") ?></p>
            <div id="training">
                <h1>Learning and Development (L&D) Interventions/Training Programs Attended</h1>
                <?php
                if (is_array(json_decode($employee["learning_training"], true))) {
                    foreach (json_decode($employee["learning_training"], true) as $training) {
                        echo "<div class='training-container'>";

                        echo "<div class='detail'>";
                        echo "<span>Title: </span>";
                        if ($training["training-title"] != "") {
                            echo "<p class='highlighted'>" . htmlspecialchars($training["training-title"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Type of LD: </span>";
                        if ($training["type-ld"] != "") {
                            echo "<p>" . htmlspecialchars($training["type-ld"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Conducted By: </span>";
                        if ($training["conducted-by"] != "") {
                            echo "<p>" . htmlspecialchars($training["conducted-by"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Number of Hours: </span>";
                        if ($training["hours"] != "") {
                            echo "<p>" . htmlspecialchars($training["hours"]) . "</p>";
                        } else {
                            echo "<p>N/A</p>";
                        }
                        echo "</div>";

                        echo "<div class='detail'>";
                        echo "<span>Inclusive Dates: </span>";
                        echo "<p>" . htmlspecialchars($training["from"]) . " - " . htmlspecialchars($training["to"]) . "</p>";
                        echo "</div>";

                        echo "</div>";
                    }
                }
                ?>
            </div>
        <?php break;
    case "manage": ?>
            <p class='last-modified'>Last Modified: <?= (new DateTime($employee["modified_at"]))->format("d M Y h:i A") ?></p>
            <div id="manage">
                <h1>Manage Record</h1>
                <div>
                    <div id="archive-container">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path d="M18.546 3h-13.069l-5.477 8.986v9.014h24v-9.014l-5.454-8.986zm-11.946 2h10.82l4.249 7h-19.335l4.266-7zm-4.6 14v-5h20v5h-20zm3-8l.607-1h12.787l.606 1h-14zm12.787-2h-11.573l.607-1h10.359l.607 1zm-1.214-2h-9.145l.607-1h7.931l.607 1z" />
                        </svg>
                        <div>
                            <h3>ARCHIVE</h3>
                            <p>Move the current record to the Archives.</p>
                            <form action="/profilesystemocd/archive-operations" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= SessionController::getCsrf() ?>">
                                <input type="hidden" name="isArchived" value="<?= $employee["archived"] ?>">
                                <input type="hidden" name="id" value="<?= $employee["id"] ?>">
                                <?php
                                if ($employee["archived"]) {
                                    echo "<button type='submit' id='unarchive-button' class='archiving-btns'>Undo Archive</button>";
                                } else {
                                    echo "<button type='submit' id='archive-button' class='archiving-btns'>Archive</button>";
                                }
                                ?>
                            </form>
                        </div>
                    </div>
                    <div id="edit-container">
                        <svg clip-rule="evenodd" fill-rule="evenodd" stroke-linejoin="round" stroke-miterlimit="2" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="m11.25 6c.398 0 .75.352.75.75 0 .414-.336.75-.75.75-1.505 0-7.75 0-7.75 0v12h17v-8.75c0-.414.336-.75.75-.75s.75.336.75.75v9.25c0 .621-.522 1-1 1h-18c-.48 0-1-.379-1-1v-13c0-.481.38-1 1-1zm-2.011 6.526c-1.045 3.003-1.238 3.45-1.238 3.84 0 .441.385.626.627.626.272 0 1.108-.301 3.829-1.249zm.888-.889 3.22 3.22 8.408-8.4c.163-.163.245-.377.245-.592 0-.213-.082-.427-.245-.591-.58-.578-1.458-1.457-2.039-2.036-.163-.163-.377-.245-.591-.245-.213 0-.428.082-.592.245z" fill-rule="nonzero" />
                        </svg>
                        <div>
                            <h3>EDIT</h3>
                            <p>You can edit the current Personal Data Sheet record (If there are any errors or new changes).</p>
                            <a href="/profilesystemocd/home/edit?id=<?= $_GET["id"] ?>">Edit</a>
                        </div>
                    </div>
                    <div id="export-container">
                        <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px" fill="#e3e3e3">
                            <path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h280v80H200v560h560v-280h80v280q0 33-23.5 56.5T760-120H200Zm188-212-56-56 372-372H560v-80h280v280h-80v-144L388-332Z" />
                        </svg>
                        <div>
                            <h3>EXPORT</h3>
                            <p>Export the Personal Data Sheet file as a spreadsheet.</p>
                            <button type="button" id="export-btn" data-employee-id="<?= $_GET["id"] ?>">Export</button>
                        </div>
                    </div>
                </div>
            </div>
    <?php break;
}
    ?>