<?php

namespace Ocd\Profilesystemocd\Controller;

use Ocd\Profilesystemocd\Model\Employee;

class EmployeeController
{
    public static function index()
    {
        $stylesheets = [
            __PUBLIC__ . "styles/profile.css"
        ];

        $scripts = [
            __PUBLIC__ . "scripts/profile.js"
        ];

        $page_title = "Profile";

        $id = $_GET["id"] ?? "";

        $employee = Employee::findById($id);

        $appointments = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/appointments/*.pdf");

        $assumption = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/assumption/*.pdf");

        $dca = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/dca/*.pdf");

        $designation = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/designation/*.pdf");

        $disciplinary = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/disciplinary/*.pdf");

        $eligibilities = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/eligibilities/*.pdf");

        $leave_balances = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/leave-balances/*.pdf");

        $marriage_contract = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/marriage-contract/*.pdf");

        $medcert = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/medcert/*.pdf");

        $nbi = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/nbi/*.pdf");

        $oaths_offices = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/oaths-offices/*.pdf");

        $pds = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/pds/*.pdf");

        $position_desc = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/position-desc/*.pdf");

        $property_and_money = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/property-and-money/*.pdf");

        $salary_adjustments = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/salary-adjustments/*.pdf");

        $services = glob(dirname(__FILE__, 3) . "/Uploads/{$id}/services/*.pdf");

        SessionController::saveEmployeePDS($employee);

        if ($employee) {
            foreach ($employee as $emp => $val) {
                if ($val === "" || $val === 0.0 || $val === "0000" || $val === "0000-00-00") {
                    $employee[$emp] = "N/A";
                }
            }
        }

        require_once dirname(__FILE__, 2) . "/Views/profile.php";
        SessionController::clearFlashMessage();
    }

    public static function archiveOperations()
    {
        $isArchived = isset($_POST["isArchived"]) ? (int) $_POST["isArchived"] : "";
        $id = $_POST["id"] ?? "";

        if ($isArchived === "" || $id === "") {
            header("location: /profilesystemocd/error/bad-request");
            die();
        }

        Employee::setArchive($isArchived, $id);
        header("location: /profilesystemocd/employee?id=$id&nav=pds&tab=manage");
        die();
    }

    public static function store($post, $files)
    {
        $data = [
            "profile_image" => $files["profile-image"],
            "surname" => $post["surname"],
            "firstname" => $post["firstname"],
            "middlename" => $post["middlename"],
            "extensionName" => $post["extension-name"],
            "dateOfBirth" => $post["date-of-birth"],
            "placeOfBirth" => $post["place-of-birth"],
            "citizenship" => $post["citizenship"],
            "sex" => $post["sex"] ?? "",
            "height" => $post["height"],
            "weight" => $post["weight"],
            "bloodType" => $post["blood-type"],
            "civilStatus" => $post["civil-status"],
            "residentialAddress" => $post["residential-address"],
            "permanentAddress" => $post["permanent-address"],
            "mobileNumber" => $post["mobile-number"],
            "telephoneNumber" => $post["telephone"],
            "email" => $post["email"],
            "gsis" => $post["gsis"],
            "pagibig" => $post["pagibig"],
            "philhealth" => $post["philhealth"],
            "sss" => $post["sss"],
            "tin" => $post["tin"],
            "agencyEmployeeNumber" => $post["agency-emp-number"],
            "spouseSurname" => $post["spouse-surname"],
            "spouseFirstname" => $post["spouse-firstname"],
            "spouseMiddlename" => $post["spouse-middlename"],
            "spouseExtensionName" => $post["spouse-extension-name"],
            "spouseOccupation" => $post["spouse-occupation"],
            "spouseEmpBusName" => $post["employer-business-name"],
            "spouseBusinessAddress" => $post["business-address"],
            "spouseTelephone" => $post["spouse-telephone"],
            "children" => $post["children"] ?? "",
            "fatherSurname" => $post["father-surname"],
            "fatherFirstname" => $post["father-firstname"],
            "fatherMiddlename" => $post["father-middlename"],
            "fatherExtensionName" => $post["father-extension-name"],
            "motherSurname" => $post["mother-surname"],
            "motherFirstname" => $post["mother-firstname"],
            "motherMiddlename" => $post["mother-middlename"],
            "elementarySchoolName" => $post["elementary-school-name"],
            "elementaryBasicEducation" => $post["elementary-basic-education"],
            "elementaryHighestLevel" => $post["elementary-highest-level"],
            "elementaryFrom" => $post["elementary-from"],
            "elementaryTo" => $post["elementary-to"],
            "elementaryYearGraduated" => $post["elementary-year-graduated"],
            "elementaryScholarshipHonors" => $post["elementary-scholarship-honors"] ?? "",
            "secondarySchoolName" => $post["secondary-school-name"],
            "secondaryBasicEducation" => $post["secondary-basic-education"],
            "secondaryHighestLevel" => $post["secondary-highest-level"],
            "secondaryFrom" => $post["secondary-from"],
            "secondaryTo" => $post["secondary-to"],
            "secondaryYearGraduated" => $post["secondary-year-graduated"],
            "secondaryScholarshipHonors" => $post["secondary-scholarship-honors"] ?? "",
            "voctradeSchoolName" => $post["voctrade-school-name"],
            "voctradeBasicEducation" => $post["voctrade-basic-education"],
            "voctradeHighestLevel" => $post["voctrade-highest-level"],
            "voctradeFrom" => $post["voctrade-from"],
            "voctradeTo" => $post["voctrade-to"],
            "voctradeYearGraduated" => $post["voctrade-year-graduated"],
            "voctradeScholarshipHonors" => $post["voctrade-scholarship-honors"] ?? "",
            "collegeSchoolName" => $post["college-school-name"],
            "collegeBasicEducation" => $post["college-basic-education"],
            "collegeHighestLevel" => $post["college-highest-level"],
            "collegeFrom" => $post["college-from"],
            "collegeTo" => $post["college-to"],
            "collegeYearGraduated" => $post["college-year-graduated"],
            "collegeScholarshipHonors" => $post["college-scholarship-honors"] ?? "",
            "graduateSchoolName" => $post["graduate-school-name"],
            "graduateBasicEducation" => $post["graduate-basic-education"],
            "graduateHighestLevel" => $post["graduate-highest-level"],
            "graduateFrom" => $post["graduate-from"],
            "graduateTo" => $post["graduate-to"],
            "graduateYearGraduated" => $post["graduate-year-graduated"],
            "graduateScholarshipHonors" => $post["graduate-scholarship-honors"] ?? "",
            "others" => $post["others"] ?? "",
            "civilServiceEligibility" => $post["eligibility"] ?? "",
            "workExperience" => $post["workExp"] ?? "",
            "learningTraining" => $post["learningTraining"] ?? ""
        ];

        if ($data["profile_image"]["error"] !== UPLOAD_ERR_NO_FILE && $data["profile_image"]["error"] !== UPLOAD_ERR_INI_SIZE) {
            if ($data["profile_image"]["type"] != "image/png" && $data["profile_image"]["type"] != "image/jpeg") {
                $data["profile_image"] = [];
            }
        }

        if (Employee::store($data)) {
            SessionController::setFlashMessage([
                "status" => true,
                "message" => "A new record has been successfully added."
            ]);
        } else {
            SessionController::setFlashMessage([
                "status" => false,
                "message" => "Operation has failed."
            ]);
        }

        header("location: /profilesystemocd/home/create");
        die();
    }

    public static function edit($post, $files)
    {
        $data = [
            "id" => $post["id"],
            "profile_image" => $files["profile-image"],
            "surname" => $post["surname"],
            "firstname" => $post["firstname"],
            "middlename" => $post["middlename"],
            "extensionName" => $post["extension-name"],
            "dateOfBirth" => $post["date-of-birth"],
            "placeOfBirth" => $post["place-of-birth"],
            "citizenship" => $post["citizenship"],
            "sex" => $post["sex"] ?? "",
            "height" => $post["height"],
            "weight" => $post["weight"],
            "bloodType" => $post["blood-type"],
            "civilStatus" => $post["civil-status"],
            "residentialAddress" => $post["residential-address"],
            "permanentAddress" => $post["permanent-address"],
            "mobileNumber" => $post["mobile-number"],
            "telephoneNumber" => $post["telephone"],
            "email" => $post["email"],
            "gsis" => $post["gsis"],
            "pagibig" => $post["pagibig"],
            "philhealth" => $post["philhealth"],
            "sss" => $post["sss"],
            "tin" => $post["tin"],
            "agencyEmployeeNumber" => $post["agency-emp-number"],
            "spouseSurname" => $post["spouse-surname"],
            "spouseFirstname" => $post["spouse-firstname"],
            "spouseMiddlename" => $post["spouse-middlename"],
            "spouseExtensionName" => $post["spouse-extension-name"],
            "spouseOccupation" => $post["spouse-occupation"],
            "spouseEmpBusName" => $post["employer-business-name"],
            "spouseBusinessAddress" => $post["business-address"],
            "spouseTelephone" => $post["spouse-telephone"],
            "children" => $post["children"] ?? "",
            "fatherSurname" => $post["father-surname"],
            "fatherFirstname" => $post["father-firstname"],
            "fatherMiddlename" => $post["father-middlename"],
            "fatherExtensionName" => $post["father-extension-name"],
            "motherSurname" => $post["mother-surname"],
            "motherFirstname" => $post["mother-firstname"],
            "motherMiddlename" => $post["mother-middlename"],
            "elementarySchoolName" => $post["elementary-school-name"],
            "elementaryBasicEducation" => $post["elementary-basic-education"],
            "elementaryHighestLevel" => $post["elementary-highest-level"],
            "elementaryFrom" => $post["elementary-from"],
            "elementaryTo" => $post["elementary-to"],
            "elementaryYearGraduated" => $post["elementary-year-graduated"],
            "elementaryScholarshipHonors" => $post["elementary-scholarship-honors"] ?? "",
            "secondarySchoolName" => $post["secondary-school-name"],
            "secondaryBasicEducation" => $post["secondary-basic-education"],
            "secondaryHighestLevel" => $post["secondary-highest-level"],
            "secondaryFrom" => $post["secondary-from"],
            "secondaryTo" => $post["secondary-to"],
            "secondaryYearGraduated" => $post["secondary-year-graduated"],
            "secondaryScholarshipHonors" => $post["secondary-scholarship-honors"] ?? "",
            "voctradeSchoolName" => $post["voctrade-school-name"],
            "voctradeBasicEducation" => $post["voctrade-basic-education"],
            "voctradeHighestLevel" => $post["voctrade-highest-level"],
            "voctradeFrom" => $post["voctrade-from"],
            "voctradeTo" => $post["voctrade-to"],
            "voctradeYearGraduated" => $post["voctrade-year-graduated"],
            "voctradeScholarshipHonors" => $post["voctrade-scholarship-honors"] ?? "",
            "collegeSchoolName" => $post["college-school-name"],
            "collegeBasicEducation" => $post["college-basic-education"],
            "collegeHighestLevel" => $post["college-highest-level"],
            "collegeFrom" => $post["college-from"],
            "collegeTo" => $post["college-to"],
            "collegeYearGraduated" => $post["college-year-graduated"],
            "collegeScholarshipHonors" => $post["college-scholarship-honors"] ?? "",
            "graduateSchoolName" => $post["graduate-school-name"],
            "graduateBasicEducation" => $post["graduate-basic-education"],
            "graduateHighestLevel" => $post["graduate-highest-level"],
            "graduateFrom" => $post["graduate-from"],
            "graduateTo" => $post["graduate-to"],
            "graduateYearGraduated" => $post["graduate-year-graduated"],
            "graduateScholarshipHonors" => $post["graduate-scholarship-honors"] ?? "",
            "others" => $post["others"] ?? "",
            "civilServiceEligibility" => $post["eligibility"] ?? "",
            "workExperience" => $post["workExp"] ?? "",
            "learningTraining" => $post["learningTraining"] ?? ""
        ];


        if ($data["profile_image"]["error"] !== UPLOAD_ERR_NO_FILE && $data["profile_image"]["error"] !== UPLOAD_ERR_INI_SIZE) {
            if ($data["profile_image"]["type"] != "image/png" && $data["profile_image"]["type"] != "image/jpeg") {
                $data["profile_image"] = [];
            }
        }

        if (Employee::edit($data)) {
            SessionController::setFlashMessage([
                "status" => true,
                "message" => "Record was Updated successfully."
            ]);
        } else {
            SessionController::setFlashMessage([
                "status" => false,
                "message" => "Operation has failed."
            ]);
        }

        header("location: /profilesystemocd/employee?id={$data["id"]}&nav=pds&tab=personal");
        die();
    }
}
