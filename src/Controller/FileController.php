<?php

namespace Ocd\Profilesystemocd\Controller;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FileController
{
    public static function addFiles()
    {
        $filesArr = static::rearrange($_FILES["employee_files"]);
        $employeeId = $_POST["employee_id"];
        $folder = $_GET["nav"] ?? "";

        if ($folder === "") {
            http_response_code(400);
            header("location: /profilesystemocd/employee?id={$employeeId}&nav=pds&tab=personal");
            die();
        }

        if ($employeeId === "") {
            http_response_code(400);
            header("location: /profilesystemocd/employee?id={$employeeId}&nav=pds&tab=personal");
            die();
        }

        $uploadErrors = [];
        $uploadSuccessful = [];

        foreach ($filesArr as $file) {
            if ($file["error"] === UPLOAD_ERR_OK && $file["type"] === "application/pdf") {
                $directory = dirname(__FILE__, 3) . "/Uploads/{$employeeId}/{$folder}/";
                $filename = basename($file["name"]);
                $tmp_file = $file["tmp_name"];

                if (!is_dir($directory)) {
                    mkdir($directory, 0777, true);
                }

                if (move_uploaded_file($tmp_file, $directory . $filename)) {
                    array_push($uploadSuccessful, "$filename has been successfully uploaded.");
                } else {
                    array_push($uploadErrors, "Failed to upload $filename.");
                }
            } else {
                array_push($uploadErrors, "Failed to upload {$file["name"]}.");
            }
        }

        SessionController::setFlashMessage([
            "successMessages" => implode("%%", $uploadSuccessful),
            "errorMessages" => implode("%%", $uploadErrors)
        ]);
    }

    public static function getProfileImage()
    {
        $directory = dirname(__FILE__, 3) . "/Uploads/{$_GET["id"]}/";
        $profileImage = glob($directory . "profile-picture.*")[0];

        if (!$profileImage) {
            ErrorController::notFound();
        }

        switch (pathinfo($profileImage, PATHINFO_EXTENSION)) {
            case "jpg":
                header("Content-Type: image/jpeg");
                break;
            case "png":
                header("Content-Type: image/png");
                break;
        }

        readfile($profileImage);
    }

    public static function getPdfFile()
    {
        if ((!isset($_GET["filename"]) || $_GET["filename"] === "") ||
            (!isset($_GET["id"]) || $_GET["id"] === "") ||
            (!isset($_GET["folder"]) || $_GET["folder"] === "")
        ) {
            header("location: /profilesystemocd/error/not-found");
            die();
        }

        $folder = basename($_GET["folder"]);
        $filename = basename($_GET["filename"]);
        $employeeId = basename($_GET["id"]);
        $fileDirectory = dirname(__FILE__, 3) . "/Uploads/$employeeId/$folder/$filename";

        if (file_exists($fileDirectory)) {
            header('Content-Type: application/pdf');

            header('Content-Disposition: inline; filename="' . basename($fileDirectory) . '"');

            header('Content-Length: ' . filesize($fileDirectory));

            header('Cache-Control: public, must-revalidate, max-age=0');
            header('Pragma: public');
            header('Expires: Sat, 26 Jul 1997 05:00:00 GMT');

            readfile($fileDirectory);
        } else {
            header("location: /profilesystemocd/error/not-found");
            die();
        }
    }

    public static function export()
    {
        $excelTemplate = dirname(__FILE__) . "/template/Template.xlsx";
        $employee = SessionController::getEmployeePDS();
        $employeeName = "{$employee["surname"]}, {$employee["firstname"]}";
        $filename = trim($employeeName) . ".xlsx";

        foreach ($employee as $emp => $val) {
            if ($val === "" || $val === 0.0 || $val === "0000" || $val === "0000-00-00") {
                $employee[$emp] = "N/A";
            }
        }

        try {
            $spreadsheet = IOFactory::load($excelTemplate);

            static::sheetOneAttachment($spreadsheet, $employee);
            static::sheetTwoAttachment($spreadsheet, $employee);
            static::sheetThreeAttachment($spreadsheet, $employee);
            static::sheetFourAttachment($spreadsheet, $employee);

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');

            header('Cache-Control: max-age=1');
            header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
            header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
            header('Pragma: public');

            $writer = IOFactory::createWriter($spreadsheet, "Xlsx");
            $writer->save("php://output");

            die();
        } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
            header("location: /profilesystemocd/error/server-error");
        }
    }

    private static function sheetFourAttachment(Spreadsheet $spreadsheet, $employee)
    {
        $sheet4 = $spreadsheet->getSheetByName("4");
        $clonedSheet = clone $sheet4;

        $learningDevelopment = json_decode($employee["learning_training"], true);

        $dateOnExport = date("d M Y");
        $sheet4->setCellValue("L71", $dateOnExport);

        if (is_array($learningDevelopment)) {
            $start = 11;

            foreach (array_chunk($learningDevelopment, 12)[0] as $key => $ld) {

                foreach ($ld as $k => $v) {
                    if ($ld[$k] === "") {
                        $ld[$k] = "N/A";
                    }
                }

                $sheet4->setCellValue("N$start", $ld["from"]);

                $sheet4->setCellValue("A" . $start + 1, $ld["training-title"]);

                $sheet4->setCellValue("N" . $start + 1, $ld["to"]);
                $sheet4->setCellValue("N" . $start + 2, $ld["hours"]);

                $sheet4->setCellValue("M" . $start + 3, $ld["type-ld"]);
                $sheet4->setCellValue("C" . $start + 3, $ld["conducted-by"]);

                $start += 5;
            }

            if (count($learningDevelopment) > 12) {
                $additionalLearningDevelopment = array_slice($learningDevelopment, 12);
                $newStart = 11;

                $clonedSheet->setTitle("4.a");
                $spreadsheet->addSheet($clonedSheet, $spreadsheet->getIndex($sheet4) + 1);
                $clonedSheet->setCellValue("L71", $dateOnExport);

                $copiedSheet = clone $clonedSheet;

                foreach (array_chunk($additionalLearningDevelopment, 12) as $key => $value) {
                    if ($key > 0) {
                        $sheetIndex = $spreadsheet->getIndex($clonedSheet);
                        $clonedSheet = clone $copiedSheet;
                        $clonedSheet->setTitle("4.a." . $key);
                        $clonedSheet->setCellValue("L71", $dateOnExport);
                        $spreadsheet->addSheet($clonedSheet, $sheetIndex + 1);
                    }

                    foreach ($value as $val) {
                        foreach ($val as $k => $v) {
                            if ($val[$k] === "") {
                                $val[$k] = "N/A";
                            }
                        }

                        $clonedSheet->setCellValue("N$newStart", $val["from"]);

                        $clonedSheet->setCellValue("A" . $newStart + 1, $val["training-title"]);

                        $clonedSheet->setCellValue("N" . $newStart + 1, $val["to"]);
                        $clonedSheet->setCellValue("N" . $newStart + 2, $val["hours"]);

                        $clonedSheet->setCellValue("M" . $newStart + 3, $val["type-ld"]);
                        $clonedSheet->setCellValue("C" . $newStart + 3, $val["conducted-by"]);

                        $newStart += 5;
                    }

                    $newStart = 11;
                }
            }
        }
    }

    private static function sheetThreeAttachment(Spreadsheet $spreadsheet, $employee)
    {
        $sheet3 = $spreadsheet->getSheetByName("3");
        $clonedSheet = clone $sheet3;

        $workExperience = json_decode($employee["workExperience"], true);

        $dateOnExport = date("d M Y");
        $sheet3->setCellValue("L71", $dateOnExport);

        if (is_array($workExperience)) {
            $start = 11;

            foreach (array_chunk($workExperience, 15)[0] as $key => $experience) {

                foreach ($experience as $k => $v) {
                    if ($experience[$k] === "") {
                        $experience[$k] = "N/A";
                    }
                }

                $sheet3->setCellValue("C$start", $experience["position"]);
                $sheet3->setCellValue("K$start", $experience["from"]);
                $sheet3->setCellValue("N$start", $experience["to"]);

                $sheet3->setCellValue("C" . $start + 1, $experience["company"]);
                $sheet3->setCellValue("M" . $start + 1, $experience["appointment-status"]);

                $sheet3->setCellValue("C" . $start + 2, $experience["monthly-salary"]);
                $sheet3->setCellValue("I" . $start + 2, $experience["salary-grade"]);

                if (isset($experience["gov-service"])) {
                    $sheet3->setCellValue("M" . $start + 2, $experience["gov-service"]);
                } else {
                    $sheet3->setCellValue("M" . $start + 2, "N/A");
                }

                $start += 4;
            }

            if (count($workExperience) > 15) {
                $additionalWorkExperience = array_slice($workExperience, 15);
                $newStart = 11;

                $clonedSheet->setTitle("3.a");
                $spreadsheet->addSheet($clonedSheet, $spreadsheet->getIndex($sheet3) + 1);
                $clonedSheet->setCellValue("L71", $dateOnExport);

                $copiedSheet = clone $clonedSheet;

                foreach (array_chunk($additionalWorkExperience, 15) as $key => $value) {
                    if ($key > 0) {
                        $sheetIndex = $spreadsheet->getIndex($clonedSheet);
                        $clonedSheet = clone $copiedSheet;
                        $clonedSheet->setTitle("3.a." . $key);
                        $clonedSheet->setCellValue("L71", $dateOnExport);
                        $spreadsheet->addSheet($clonedSheet, $sheetIndex + 1);
                    }

                    foreach ($value as $val) {
                        foreach ($val as $k => $v) {
                            if ($val[$k] === "") {
                                $val[$k] = "N/A";
                            }
                        }

                        $clonedSheet->setCellValue("C$newStart", $val["position"]);
                        $clonedSheet->setCellValue("K$newStart", $val["from"]);
                        $clonedSheet->setCellValue("N$newStart", $val["to"]);

                        $clonedSheet->setCellValue("C" . $newStart + 1, $val["company"]);
                        $clonedSheet->setCellValue("M" . $newStart + 1, $val["appointment-status"]);

                        $clonedSheet->setCellValue("C" . $newStart + 2, $val["monthly-salary"]);
                        $clonedSheet->setCellValue("I" . $newStart + 2, $val["salary-grade"]);

                        if (isset($val["gov-service"])) {
                            $clonedSheet->setCellValue("M" . $newStart + 2, $val["gov-service"]);
                        } else {
                            $clonedSheet->setCellValue("M" . $newStart + 2, "N/A");
                        }

                        $newStart += 4;
                    }

                    $newStart = 11;
                }
            }
        }
    }

    private static function sheetTwoAttachment(Spreadsheet $spreadsheet, $employee)
    {
        $sheet2 = $spreadsheet->getSheetByName("2");

        $otherStudies = json_decode($employee["others"], true);
        $eligibility = json_decode($employee["eligibility"], true);

        $dateOnExport = date("d M Y");
        $sheet2->setCellValue("N79", $dateOnExport);

        if (is_array($otherStudies)) {
            $start = 13;

            foreach (array_chunk($otherStudies, 3)[0] as $key => $study) {

                foreach ($study as $k => $v) {
                    if ($study[$k] === "") {
                        $study[$k] = "N/A";
                    }
                }

                $sheet2->setCellValue("C$start", $study["level"]);
                $sheet2->setCellValue("I$start", $study["from"]);
                $sheet2->setCellValue("L$start", $study["to"]);
                $sheet2->setCellValue("O$start", $study["year-graduated"]);

                $sheet2->setCellValue("C" . $start + 1, $study["school-name"]);
                $sheet2->setCellValue("C" . $start + 2, $study["basic-education"]);
                $sheet2->setCellValue("C" . $start + 3, $study["highest-level"]);

                $schArr = [];
                foreach ($study["scholarships"] as $sch) {
                    array_push($schArr, $sch["sch-hon"]);
                }

                $sheet2->setCellValue("K" . $start + 2, implode("; ", $schArr));

                $start += 5;
            }

            if (count($otherStudies) > 3) {
                $newOtherStudies = array_slice($otherStudies, 3);

                $newStart = 13;

                $sheet = $spreadsheet->getSheetByName("2.a");
                $sheet->setCellValue("N78", $dateOnExport);
                $sheet->setSheetState(Worksheet::SHEETSTATE_VISIBLE);
                $copiedSheet = clone $sheet;

                foreach (array_chunk($newOtherStudies, 13) as $key => $newOther) {
                    if ($key > 0) {
                        $sheetIndex = $spreadsheet->getIndex($sheet);
                        $sheet = clone $copiedSheet;
                        $sheet->setTitle("2.a." . $key);
                        $sheet->setCellValue("N78", $dateOnExport);
                        $spreadsheet->addSheet($sheet, $sheetIndex + 1);
                    }

                    foreach ($newOther as $other) {

                        foreach ($other as $key => $value) {
                            if ($other[$key] === "") {
                                $other[$key] = "N/A";
                            }
                        }

                        $sheet->setCellValue("C$newStart", $other["level"]);
                        $sheet->setCellValue("I$newStart", $other["from"]);
                        $sheet->setCellValue("L$newStart", $other["to"]);
                        $sheet->setCellValue("O$newStart", $other["year-graduated"]);

                        $sheet->setCellValue("C" . $newStart + 1, $other["school-name"]);
                        $sheet->setCellValue("C" . $newStart + 2, $other["basic-education"]);
                        $sheet->setCellValue("C" . $newStart + 3, $other["highest-level"]);

                        $scholarships = [];
                        if (isset($other["scholarships"])) {
                            foreach ($other["scholarships"] as $sch) {
                                array_push($scholarships, $sch["sch-hon"]);
                            }
                            $sheet->setCellValue("K" . $newStart + 2, implode("; ", $scholarships));
                        }

                        $newStart += 5;
                    }

                    $newStart = 13;
                }
            }
        }

        if (is_array($eligibility)) {
            $start = 33;

            foreach (array_chunk($eligibility, 15)[0] as $el) {

                foreach ($el as $k => $v) {
                    if ($el[$k] === "") {
                        $el[$k] = "N/A";
                    }
                }

                $sheet2->setCellValue("C$start", $el["eligibility-name"]);
                $sheet2->setCellValue("J$start", $el["rating"]);
                $sheet2->setCellValue("N$start", $el["date-exam-conferment"]);

                $sheet2->setCellValue("C" . $start + 1, $el["license"]);
                $sheet2->setCellValue("I" . $start + 1, $el["date-of-validity"]);
                $sheet2->setCellValue("N" . $start + 1, $el["place-exam"]);

                $start += 3;
            }

            if (count($eligibility) > 15) {
                $additionalEligibilities = array_slice($eligibility, 15);
                $newStart = 11;

                $sheet = $spreadsheet->getSheetByName("2.b");
                $sheet->setCellValue("N71", $dateOnExport);
                $sheet->setSheetState(Worksheet::SHEETSTATE_VISIBLE);
                $copiedSheet = clone $sheet;

                foreach (array_chunk($additionalEligibilities, 20) as $key => $value) {
                    if ($key > 0) {
                        $sheetIndex = $spreadsheet->getIndex($sheet);
                        $sheet = clone $copiedSheet;
                        $sheet->setTitle("2.b." . $key);
                        $sheet->setCellValue("N71", $dateOnExport);
                        $spreadsheet->addSheet($sheet, $sheetIndex + 1);
                    }

                    foreach ($value as $val) {

                        foreach ($val as $k => $v) {
                            if ($val[$k] === "") {
                                $val[$k] = "N/A";
                            }
                        }

                        $sheet->setCellValue("C$newStart", $val["eligibility-name"]);
                        $sheet->setCellValue("J$newStart", $val["rating"]);
                        $sheet->setCellValue("N$newStart", $val["date-exam-conferment"]);

                        $sheet->setCellValue("C" . $newStart + 1, $val["license"]);
                        $sheet->setCellValue("I" . $newStart + 1, $val["date-of-validity"]);
                        $sheet->setCellValue("N" . $newStart + 1, $val["place-exam"]);

                        $newStart += 3;
                    }

                    $newStart = 11;
                }
            }
        }
    }

    private static function sheetOneAttachment(Spreadsheet $spreadsheet, $employee)
    {
        $directory = dirname(__FILE__, 3) . "/Uploads/{$employee["id"]}/";
        $profileImage = glob($directory . "profile-picture.*");

        $sheet1 = $spreadsheet->getSheetByName("1");

        $dateOnExport = date("d M Y");
        $sheet1->setCellValue("N75", $dateOnExport);

        if ($profileImage) {
            $picture = new Drawing();
            $picture->setName($employee["surname"] . " Picture");
            $picture->setPath($profileImage[0]);
            $picture->setCoordinates("A11");
            $picture->setWidth(160);
            $picture->setResizeProportional(true);
            $picture->setWorksheet($sheet1);
        }

        $sheet1->setCellValue("H12", $employee["surname"]);
        $sheet1->setCellValue("H13", $employee["firstname"]);
        $sheet1->setCellValue("N12", $employee["middlename"]);
        $sheet1->setCellValue("N13", $employee["extensionName"]);

        $sheet1->setCellValue("H16", $employee["sex"]);
        $sheet1->setCellValue("N16", $employee["civilStatus"]);
        $sheet1->setCellValue("H17", $employee["dateOfBirth"]);
        $sheet1->setCellValue("H18", $employee["placeOfBirth"]);
        $sheet1->setCellValue("H19", $employee["citizenship"]);

        $sheet1->setCellValue("F23", $employee["residentialAddress"]);
        $sheet1->setCellValue("K23", $employee["permanentAddress"]);

        $sheet1->setCellValue("B22", $employee["height"]);
        $sheet1->setCellValue("B23", $employee["weight"]);
        $sheet1->setCellValue("B24", $employee["bloodType"]);

        $sheet1->setCellValue("A27", $employee["telephone"]);
        $sheet1->setCellValue("H28", $employee["mobileNumber"]);
        $sheet1->setCellValue("N28", $employee["email"]);

        $sheet1->setCellValue("H25", $employee["gsis"]);
        $sheet1->setCellValue("N25", $employee["pagibig"]);
        $sheet1->setCellValue("H26", $employee["philhealth"]);
        $sheet1->setCellValue("N26", $employee["sss"]);
        $sheet1->setCellValue("H27", $employee["tin"]);
        $sheet1->setCellValue("N27", $employee["agencyEmployeeNumber"]);

        $sheet1->setCellValue("F36", $employee["spouseSurname"]);
        $sheet1->setCellValue("F37", $employee["spouseFirstname"]);
        $sheet1->setCellValue("F38", $employee["spouseMiddlename"]);
        $sheet1->setCellValue("F39", $employee["spouseExtensionName"]);
        $sheet1->setCellValue("F40", $employee["spouseTelephone"]);

        $sheet1->setCellValue("A42", $employee["spouseOccupation"]);
        $sheet1->setCellValue("A44", $employee["employerOrBusinessName"]);
        $sheet1->setCellValue("A46", $employee["businessAddress"]);

        // Children
        $children = json_decode($employee["children"], true);
        if (is_array($children)) {
            $cellNumber = 37;
            foreach ($children as $child) {
                if ($cellNumber > 46) {
                    break;
                }

                $sheet1->setCellValue("J" . $cellNumber, $child["name"]);
                $sheet1->setCellValue("O" . $cellNumber, $child["bdate"]);
                $cellNumber++;
            }
        }

        $sheet1->setCellValue("F48", $employee["fatherSurname"]);
        $sheet1->setCellValue("F49", $employee["fatherFirstname"]);
        $sheet1->setCellValue("F50", $employee["fatherMiddlename"]);
        $sheet1->setCellValue("I49", $employee["fatherExtensionName"]);

        $sheet1->setCellValue("N48", $employee["motherSurname"]);
        $sheet1->setCellValue("N49", $employee["motherFirstname"]);
        $sheet1->setCellValue("N50", $employee["motherMiddlename"]);

        $sheet1->setCellValue("B56", $employee["elementarySchoolName"]);
        $sheet1->setCellValue("B57", $employee["elementaryEducationalLevel"]);
        $sheet1->setCellValue("B58", $employee["elementaryHighestLevel"]);
        $sheet1->setCellValue("G55", $employee["elementaryFrom"]);
        $sheet1->setCellValue("J55", $employee["elementaryTo"]);
        $sheet1->setCellValue("O55", $employee["elementaryYearGraduated"]);
        static::loopScholarshipHonors($employee["elementaryScholarshipHonors"], $sheet1, "L57");

        $sheet1->setCellValue("B60", $employee["secondarySchoolName"]);
        $sheet1->setCellValue("B61", $employee["secondaryEducationalLevel"]);
        $sheet1->setCellValue("B62", $employee["secondaryHighestLevel"]);
        $sheet1->setCellValue("G59", $employee["secondaryFrom"]);
        $sheet1->setCellValue("J59", $employee["secondaryTo"]);
        $sheet1->setCellValue("O59", $employee["secondaryYearGraduated"]);
        static::loopScholarshipHonors($employee["secondaryScholarshipHonors"], $sheet1, "L61");

        $sheet1->setCellValue("B64", $employee["voctradeSchoolName"]);
        $sheet1->setCellValue("B65", $employee["voctradeEducationalLevel"]);
        $sheet1->setCellValue("B66", $employee["voctradeHighestLevel"]);
        $sheet1->setCellValue("G63", $employee["voctradeFrom"]);
        $sheet1->setCellValue("J63", $employee["voctradeTo"]);
        $sheet1->setCellValue("O63", $employee["voctradeYearGraduated"]);
        static::loopScholarshipHonors($employee["voctradeScholarshipHonors"], $sheet1, "L65");

        $sheet1->setCellValue("B68", $employee["collegeSchoolName"]);
        $sheet1->setCellValue("B69", $employee["collegeEducationalLevel"]);
        $sheet1->setCellValue("B70", $employee["collegeHighestLevel"]);
        $sheet1->setCellValue("G67", $employee["collegeFrom"]);
        $sheet1->setCellValue("J67", $employee["collegeTo"]);
        $sheet1->setCellValue("O67", $employee["collegeYearGraduated"]);
        static::loopScholarshipHonors($employee["collegeScholarshipHonors"], $sheet1, "L69");

        $sheet1->setCellValue("B72", $employee["graduateSchoolName"]);
        $sheet1->setCellValue("B73", $employee["graduateEducationalLevel"]);
        $sheet1->setCellValue("B74", $employee["graduateHighestLevel"]);
        $sheet1->setCellValue("G71", $employee["graduateFrom"]);
        $sheet1->setCellValue("J71", $employee["graduateTo"]);
        $sheet1->setCellValue("O71", $employee["graduateYearGraduated"]);
        static::loopScholarshipHonors($employee["graduateScholarshipHonors"], $sheet1, "L73");
    }

    private static function loopScholarshipHonors($json, Worksheet $sheet, $cellAddress)
    {

        $jsonToArray = json_decode($json, true);
        $array = [];
        $arrayString = "N/A";

        if (is_array($jsonToArray)) {
            foreach ($jsonToArray as $value) {
                array_push($array, $value["sch-hon"]);
            }
            $arrayString = implode("; ", $array);
        }

        $sheet->setCellValue($cellAddress, $arrayString);
    }

    private static function rearrange($arr)
    {
        foreach ($arr as $key => $all) {
            foreach ($all as $i => $val) {
                $new[$i][$key] = $val;
            }
        }

        return $new;
    }
}
