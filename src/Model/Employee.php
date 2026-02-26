<?php

namespace Ocd\Profilesystemocd\Model;

use Exception;
use Ocd\Profilesystemocd\Database\Connection;
use PDOException;

class Employee
{
    public static function getAll()
    {
        try {
            $query = Connection::getConnection()->prepare("SELECT id, surname, firstname, middlename, extensionName, email FROM employees WHERE archived = 0;");
            $query->execute();
            return $query->fetchAll();
        } catch (PDOException $e) {
            header("location: /profilesystemocd/error/server-error");
            die();
        }
    }

    public static function getAllArchives()
    {
        try {
            $query = Connection::getConnection()->prepare("SELECT * FROM employees WHERE archived = 1;");
            $query->execute();
            return $query->fetchAll();
        } catch (PDOException $e) {
            header("location: /profilesystemocd/error/server-error");
            die();
        }
    }

    public static function setArchive($isArchived, $id)
    {
        try {
            if ($isArchived) {
                $isArchived = 0;
            } else {
                $isArchived = 1;
            }

            $query = Connection::getConnection()->prepare("UPDATE employees SET archived = :archived WHERE id = :id;");
            $query->execute([":archived" => $isArchived, ":id" => $id]);
        } catch (PDOException $e) {
            header("location: /profilesystemocd/error/server-error");
            die();
        }
    }

    public static function findById($id)
    {
        try {
            $query = Connection::getConnection()->prepare("SELECT * FROM employees WHERE id = :id;");
            $query->execute([":id" => $id]);

            return $query->fetch();
        } catch (PDOException $e) {
            header("location: /profilesystemocd/error/server-error");
            die();
        }
    }

    public static function find($q)
    {
        try {
            $query = Connection::getConnection()->prepare("SELECT * FROM employees WHERE surname LIKE :surname;");
            $query->execute([":surname" => "%{$q}%"]);
            return $query->fetchAll();
        } catch (PDOException $e) {
            header("location: /profilesystemocd/error/server-error");
            die();
        }
    }

    public static function store($items)
    {
        try {
            $query = Connection::getConnection()->prepare("INSERT INTO `employees`(`surname`, `firstname`, `middlename`, `extensionName`, `dateOfBirth`, `placeOfBirth`, `citizenship`, `civilStatus`, `sex`, `height`, `weight`, `bloodType`, `residentialAddress`, `permanentAddress`, `telephone`, `mobileNumber`, `email`, `gsis`, `pagibig`, `philhealth`, `sss`, `tin`, `agencyEmployeeNumber`, `spouseSurname`, `spouseFirstname`, `spouseMiddlename`, `spouseExtensionName`, `spouseOccupation`, `employerOrBusinessName`, `businessAddress`, `spouseTelephone`, `children`, `fatherSurname`, `fatherFirstname`, `fatherMiddlename`, `fatherExtensionName`, `motherSurname`, `motherFirstname`, `motherMiddlename`, `elementarySchoolName`, `elementaryEducationalLevel`, `elementaryFrom`, `elementaryTo`, `elementaryYearGraduated`, `elementaryHighestLevel`, `elementaryScholarshipHonors`, `secondarySchoolName`, `secondaryEducationalLevel`, `secondaryFrom`, `secondaryTo`, `secondaryYearGraduated`, `secondaryHighestLevel`, `secondaryScholarshipHonors`, `voctradeSchoolName`, `voctradeEducationalLevel`, `voctradeFrom`, `voctradeTo`, `voctradeYearGraduated`, `voctradeHighestLevel`, `voctradeScholarshipHonors`, `collegeSchoolName`, `collegeEducationalLevel`, `collegeFrom`, `collegeTo`, `collegeYearGraduated`, `collegeHighestLevel`, `collegeScholarshipHonors`, `graduateSchoolName`, `graduateEducationalLevel`, `graduateFrom`, `graduateTo`, `graduateYearGraduated`, `graduateHighestLevel`, `graduateScholarshipHonors`, `others`, `eligibility`, `workExperience`, `learning_training`) VALUES (:surname, :firstname, :middlename, :extensionName, :dateOfBirth, :placeOfBirth, :citizenship, :civilStatus, :sex, :height, :weight, :bloodType,  :residentialAddress, :permanentAddress, :telephoneNumber, :mobileNumber, :email, :gsis, :pagibig, :philhealth, :sss, :tin, :agencyEmployeeNumber, :spouseSurname, :spouseFirstname, :spouseMiddlename, :spouseExtensionName, :spouseOccupation, :spouseEmpBusName, :spouseBusinessAddress, :spouseTelephone, :children, :fatherSurname, :fatherFirstname, :fatherMiddlename, :fatherExtensionName, :motherSurname, :motherFirstname, :motherMiddlename, :elementarySchoolName, :elementaryBasicEducation, :elementaryFrom, :elementaryTo, :elementaryYearGraduated, :elementaryHighestLevel, :elementaryScholarshipHonors, :secondarySchoolName, :secondaryBasicEducation, :secondaryFrom, :secondaryTo, :secondaryYearGraduated, :secondaryHighestLevel, :secondaryScholarshipHonors, :voctradeSchoolName, :voctradeBasicEducation, :voctradeFrom, :voctradeTo, :voctradeYearGraduated, :voctradeHighestLevel, :voctradeScholarshipHonors, :collegeSchoolName, :collegeBasicEducation, :collegeFrom, :collegeTo, :collegeYearGraduated, :collegeHighestLevel, :collegeScholarshipHonors, :graduateSchoolName, :graduateBasicEducation, :graduateFrom, :graduateTo, :graduateYearGraduated, :graduateHighestLevel, :graduateScholarshipHonors, :others, :civilServiceEligibility, :workExperience, :learningTraining);");

            $result = $query->execute([
                ":surname" => $items["surname"],
                ":firstname" => $items["firstname"],
                ":middlename" => $items["middlename"],
                ":extensionName" => $items["extensionName"],
                ":dateOfBirth" => $items["dateOfBirth"],
                ":placeOfBirth" => $items["placeOfBirth"],
                ":citizenship" => $items["citizenship"],
                ":height" => $items["height"],
                ":weight" => $items["weight"],
                ":bloodType" => $items["bloodType"],
                ":civilStatus" => $items["civilStatus"],
                ":sex" => $items["sex"],
                ":residentialAddress" => $items["residentialAddress"],
                ":permanentAddress" => $items["permanentAddress"],
                ":mobileNumber" => $items["mobileNumber"],
                ":telephoneNumber" => $items["telephoneNumber"],
                ":email" => $items["email"],
                ":gsis" => $items["gsis"],
                ":pagibig" => $items["pagibig"],
                ":philhealth" => $items["philhealth"],
                ":sss" => $items["sss"],
                ":tin" => $items["tin"],
                ":agencyEmployeeNumber" => $items["agencyEmployeeNumber"],
                ":spouseSurname" => $items["spouseSurname"],
                ":spouseFirstname" => $items["spouseFirstname"],
                ":spouseMiddlename" => $items["spouseMiddlename"],
                ":spouseExtensionName" => $items["spouseExtensionName"],
                ":spouseOccupation" => $items["spouseOccupation"],
                ":spouseEmpBusName" => $items["spouseEmpBusName"],
                ":spouseBusinessAddress" => $items["spouseBusinessAddress"],
                ":spouseTelephone" => $items["spouseTelephone"],
                ":children" => json_encode($items["children"]),
                ":fatherSurname" => $items["fatherSurname"],
                ":fatherFirstname" => $items["fatherFirstname"],
                ":fatherMiddlename" => $items["fatherMiddlename"],
                ":fatherExtensionName" => $items["fatherExtensionName"],
                ":motherSurname" => $items["motherSurname"],
                ":motherFirstname" => $items["motherFirstname"],
                ":motherMiddlename" => $items["motherMiddlename"],
                ":elementarySchoolName" => $items["elementarySchoolName"],
                ":elementaryBasicEducation" => $items["elementaryBasicEducation"],
                ":elementaryHighestLevel" => $items["elementaryHighestLevel"],
                ":elementaryFrom" => $items["elementaryFrom"],
                ":elementaryTo" => $items["elementaryTo"],
                ":elementaryYearGraduated" => $items["elementaryYearGraduated"],
                ":elementaryScholarshipHonors" => json_encode($items["elementaryScholarshipHonors"]),
                ":secondarySchoolName" => $items["secondarySchoolName"],
                ":secondaryBasicEducation" => $items["secondaryBasicEducation"],
                ":secondaryHighestLevel" => $items["secondaryHighestLevel"],
                ":secondaryFrom" => $items["secondaryFrom"],
                ":secondaryTo" => $items["secondaryTo"],
                ":secondaryYearGraduated" => $items["secondaryYearGraduated"],
                ":secondaryScholarshipHonors" => json_encode($items["secondaryScholarshipHonors"]),
                ":voctradeSchoolName" => $items["voctradeSchoolName"],
                ":voctradeBasicEducation" => $items["voctradeBasicEducation"],
                ":voctradeHighestLevel" => $items["voctradeHighestLevel"],
                ":voctradeFrom" => $items["voctradeFrom"],
                ":voctradeTo" => $items["voctradeTo"],
                ":voctradeYearGraduated" => $items["voctradeYearGraduated"],
                ":voctradeScholarshipHonors" => json_encode($items["voctradeScholarshipHonors"]),
                ":collegeSchoolName" => $items["collegeSchoolName"],
                ":collegeBasicEducation" => $items["collegeBasicEducation"],
                ":collegeHighestLevel" => $items["collegeHighestLevel"],
                ":collegeFrom" => $items["collegeFrom"],
                ":collegeTo" => $items["collegeTo"],
                ":collegeYearGraduated" => $items["collegeYearGraduated"],
                ":collegeScholarshipHonors" => json_encode($items["collegeScholarshipHonors"]),
                ":graduateSchoolName" => $items["graduateSchoolName"],
                ":graduateBasicEducation" => $items["graduateBasicEducation"],
                ":graduateHighestLevel" => $items["graduateHighestLevel"],
                ":graduateFrom" => $items["graduateFrom"],
                ":graduateTo" => $items["graduateTo"],
                ":graduateYearGraduated" => $items["graduateYearGraduated"],
                ":graduateScholarshipHonors" => json_encode($items["graduateScholarshipHonors"]),
                ":others" => json_encode($items["others"]),
                ":civilServiceEligibility" => json_encode($items["civilServiceEligibility"]),
                ":workExperience" => json_encode($items["workExperience"]),
                ":learningTraining" => json_encode($items["learningTraining"])
            ]);

            if ($result) {
                if ($items["profile_image"]["error"] !== UPLOAD_ERR_NO_FILE && $items["profile_image"]["error"] !== UPLOAD_ERR_INI_SIZE && $items["profile_image"] !== []) {
                    $lastInsertedId = Connection::getConnection()->lastInsertId();
                    $uploadDirectory = dirname(__FILE__, 3) . "/Uploads/" . $lastInsertedId;
                    $fileExtension = "." . pathinfo(basename($items["profile_image"]["name"]), PATHINFO_EXTENSION);

                    if (!is_dir($uploadDirectory)) {
                        if (!mkdir($uploadDirectory, 0777, true)) {
                            throw new Exception("Failed Creating Directory");
                        }
                    }

                    if (!move_uploaded_file($items["profile_image"]["tmp_name"], $uploadDirectory . "/profile-picture" . $fileExtension)) {
                        throw new Exception("Failed Moving File");
                    }
                }
            } else {
                throw new Exception("Failed Insertion");
            }

            return $result;
        } catch (PDOException $e) {
            header("location: /profilesystemocd/error/server-error");
            die();
        }
    }

    public static function edit($items)
    {
        try {
            $query = Connection::getConnection()->prepare("UPDATE `employees` SET `surname`=:surname,
            `firstname`=:firstname,
            `middlename`=:middlename,
            `extensionName`=:extensionName,
            `dateOfBirth`=:dateOfBirth,
            `placeOfBirth`=:placeOfBirth,
            `citizenship`=:citizenship,
            `civilStatus`=:civilStatus,
            `sex`=:sex,`height`=:height,`weight`=:weight,
            `bloodType`=:bloodType,
            `residentialAddress`=:residentialAddress,
            `permanentAddress`=:permanentAddress,
            `telephone`=:telephoneNumber,
            `mobileNumber`=:mobileNumber,
            `email`=:email,
            `gsis`=:gsis,
            `pagibig`=:pagibig,
            `philhealth`=:philhealth,
            `sss`=:sss,`tin`=:tin,
            `agencyEmployeeNumber`=:agencyEmployeeNumber,
            `spouseSurname`=:spouseSurname,
            `spouseFirstname`=:spouseFirstname,
            `spouseMiddlename`=:spouseMiddlename,
            `spouseExtensionName`=:spouseExtensionName,
            `spouseOccupation`=:spouseOccupation,
            `employerOrBusinessName`=:spouseEmpBusName,
            `businessAddress`=:spouseBusinessAddress,
            `spouseTelephone`=:spouseTelephone,
            `children`=:children,
            `fatherSurname`=:fatherSurname,
            `fatherFirstname`=:fatherFirstname,
            `fatherMiddlename`=:fatherMiddlename,
            `fatherExtensionName`=:fatherExtensionName,
            `motherSurname`=:motherSurname,
            `motherFirstname`=:motherFirstname,
            `motherMiddlename`=:motherMiddlename,
            `elementarySchoolName`=:elementarySchoolName,
            `elementaryEducationalLevel`=:elementaryBasicEducation,
            `elementaryFrom`=:elementaryFrom,
            `elementaryTo`=:elementaryTo,
            `elementaryYearGraduated`=:elementaryYearGraduated,
            `elementaryHighestLevel`=:elementaryHighestLevel,
            `elementaryScholarshipHonors`=:elementaryScholarshipHonors,
            `secondarySchoolName`=:secondarySchoolName,
            `secondaryEducationalLevel`=:secondaryBasicEducation,
            `secondaryFrom`=:secondaryFrom,
            `secondaryTo`=:secondaryTo,
            `secondaryYearGraduated`=:secondaryYearGraduated,
            `secondaryHighestLevel`=:secondaryHighestLevel,
            `secondaryScholarshipHonors`=:secondaryScholarshipHonors,
            `voctradeSchoolName`=:voctradeSchoolName,
            `voctradeEducationalLevel`=:voctradeBasicEducation,
            `voctradeFrom`=:voctradeFrom,
            `voctradeTo`=:voctradeTo,
            `voctradeYearGraduated`=:voctradeYearGraduated,
            `voctradeHighestLevel`=:voctradeHighestLevel,
            `voctradeScholarshipHonors`=:voctradeScholarshipHonors,
            `collegeSchoolName`=:collegeSchoolName,
            `collegeEducationalLevel`=:collegeBasicEducation,
            `collegeFrom`=:collegeFrom,
            `collegeTo`=:collegeTo,
            `collegeYearGraduated`=:collegeYearGraduated,
            `collegeHighestLevel`=:collegeHighestLevel,
            `collegeScholarshipHonors`=:collegeScholarshipHonors,
            `graduateSchoolName`=:graduateSchoolName,
            `graduateEducationalLevel`=:graduateBasicEducation,
            `graduateFrom`=:graduateFrom,
            `graduateTo`=:graduateTo,
            `graduateYearGraduated`=:graduateYearGraduated,
            `graduateHighestLevel`=:graduateHighestLevel,
            `graduateScholarshipHonors`=:graduateScholarshipHonors,
            `others`=:others,
            `eligibility`=:civilServiceEligibility,
            `workExperience`=:workExperience,
            `learning_training`=:learningTraining
             WHERE id = :id;");

            $result = $query->execute([
                ":id" => $items["id"],
                ":surname" => $items["surname"],
                ":firstname" => $items["firstname"],
                ":middlename" => $items["middlename"],
                ":extensionName" => $items["extensionName"],
                ":dateOfBirth" => $items["dateOfBirth"],
                ":placeOfBirth" => $items["placeOfBirth"],
                ":citizenship" => $items["citizenship"],
                ":height" => $items["height"],
                ":weight" => $items["weight"],
                ":bloodType" => $items["bloodType"],
                ":civilStatus" => $items["civilStatus"],
                ":sex" => $items["sex"],
                ":residentialAddress" => $items["residentialAddress"],
                ":permanentAddress" => $items["permanentAddress"],
                ":mobileNumber" => $items["mobileNumber"],
                ":telephoneNumber" => $items["telephoneNumber"],
                ":email" => $items["email"],
                ":gsis" => $items["gsis"],
                ":pagibig" => $items["pagibig"],
                ":philhealth" => $items["philhealth"],
                ":sss" => $items["sss"],
                ":tin" => $items["tin"],
                ":agencyEmployeeNumber" => $items["agencyEmployeeNumber"],
                ":spouseSurname" => $items["spouseSurname"],
                ":spouseFirstname" => $items["spouseFirstname"],
                ":spouseMiddlename" => $items["spouseMiddlename"],
                ":spouseExtensionName" => $items["spouseExtensionName"],
                ":spouseOccupation" => $items["spouseOccupation"],
                ":spouseEmpBusName" => $items["spouseEmpBusName"],
                ":spouseBusinessAddress" => $items["spouseBusinessAddress"],
                ":spouseTelephone" => $items["spouseTelephone"],
                ":children" => json_encode($items["children"]),
                ":fatherSurname" => $items["fatherSurname"],
                ":fatherFirstname" => $items["fatherFirstname"],
                ":fatherMiddlename" => $items["fatherMiddlename"],
                ":fatherExtensionName" => $items["fatherExtensionName"],
                ":motherSurname" => $items["motherSurname"],
                ":motherFirstname" => $items["motherFirstname"],
                ":motherMiddlename" => $items["motherMiddlename"],
                ":elementarySchoolName" => $items["elementarySchoolName"],
                ":elementaryBasicEducation" => $items["elementaryBasicEducation"],
                ":elementaryHighestLevel" => $items["elementaryHighestLevel"],
                ":elementaryFrom" => $items["elementaryFrom"],
                ":elementaryTo" => $items["elementaryTo"],
                ":elementaryYearGraduated" => $items["elementaryYearGraduated"],
                ":elementaryScholarshipHonors" => json_encode($items["elementaryScholarshipHonors"]),
                ":secondarySchoolName" => $items["secondarySchoolName"],
                ":secondaryBasicEducation" => $items["secondaryBasicEducation"],
                ":secondaryHighestLevel" => $items["secondaryHighestLevel"],
                ":secondaryFrom" => $items["secondaryFrom"],
                ":secondaryTo" => $items["secondaryTo"],
                ":secondaryYearGraduated" => $items["secondaryYearGraduated"],
                ":secondaryScholarshipHonors" => json_encode($items["secondaryScholarshipHonors"]),
                ":voctradeSchoolName" => $items["voctradeSchoolName"],
                ":voctradeBasicEducation" => $items["voctradeBasicEducation"],
                ":voctradeHighestLevel" => $items["voctradeHighestLevel"],
                ":voctradeFrom" => $items["voctradeFrom"],
                ":voctradeTo" => $items["voctradeTo"],
                ":voctradeYearGraduated" => $items["voctradeYearGraduated"],
                ":voctradeScholarshipHonors" => json_encode($items["voctradeScholarshipHonors"]),
                ":collegeSchoolName" => $items["collegeSchoolName"],
                ":collegeBasicEducation" => $items["collegeBasicEducation"],
                ":collegeHighestLevel" => $items["collegeHighestLevel"],
                ":collegeFrom" => $items["collegeFrom"],
                ":collegeTo" => $items["collegeTo"],
                ":collegeYearGraduated" => $items["collegeYearGraduated"],
                ":collegeScholarshipHonors" => json_encode($items["collegeScholarshipHonors"]),
                ":graduateSchoolName" => $items["graduateSchoolName"],
                ":graduateBasicEducation" => $items["graduateBasicEducation"],
                ":graduateHighestLevel" => $items["graduateHighestLevel"],
                ":graduateFrom" => $items["graduateFrom"],
                ":graduateTo" => $items["graduateTo"],
                ":graduateYearGraduated" => $items["graduateYearGraduated"],
                ":graduateScholarshipHonors" => json_encode($items["graduateScholarshipHonors"]),
                ":others" => json_encode($items["others"]),
                ":civilServiceEligibility" => json_encode($items["civilServiceEligibility"]),
                ":workExperience" => json_encode($items["workExperience"]),
                ":learningTraining" => json_encode($items["learningTraining"])
            ]);

            if ($result) {
                $uploadDirectory = dirname(__FILE__, 3) . "/Uploads/{$items["id"]}";

                if (!is_dir($uploadDirectory)) {
                    if (!mkdir($uploadDirectory, 0777, true)) {
                        throw new Exception("Failed Creating Directory");
                    }
                }

                if ($items["profile_image"]["error"] !== UPLOAD_ERR_NO_FILE && $items["profile_image"]["error"] !== UPLOAD_ERR_INI_SIZE && $items["profile_image"] !== []) {
                    $existingFile = glob($uploadDirectory . "/profile-picture.*");

                    foreach ($existingFile as $profileImage) {
                        if (!unlink($profileImage)) {
                            throw new Exception("Error Replacing Profile Image");
                        }
                    }

                    $fileExtension = "." . pathinfo(basename($items["profile_image"]["name"]), PATHINFO_EXTENSION);

                    if (!move_uploaded_file($items["profile_image"]["tmp_name"], $uploadDirectory . "/profile-picture" . $fileExtension)) {
                        throw new Exception("Failed Moving File");
                    }
                }
            }
        } catch (PDOException $e) {
            header("location: /profilesystemocd/error/server-error");
            die();
        }
    }
}
