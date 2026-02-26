<?php

namespace Ocd\Profilesystemocd\Controller;

use Ocd\Profilesystemocd\Model\Admin;
use Ocd\Profilesystemocd\Model\Employee;

class HomeController
{
    public static function index()
    {
        $stylesheets = [
            __PUBLIC__ . "styles/home.css"
        ];

        $scripts = [
            __PUBLIC__ . "scripts/home.js"
        ];

        $page_title = "Home";

        $employees = isset($_GET["search-employee"]) ?
            Employee::find($_GET["search-employee"]) :
            Employee::getAll();

        require_once dirname(__FILE__, 2) . "/Views/home.php";
    }

    public static function create()
    {
        $stylesheets = [
            __PUBLIC__ . "styles/create.css"
        ];

        $scripts = [
            __PUBLIC__ . "scripts/create.js"
        ];

        $page_title = "Create";

        require_once dirname(__FILE__, 2) . "/Views/create.php";
        SessionController::clearFlashMessage();
    }

    public static function archives()
    {
        $stylesheets = [
            __PUBLIC__ . "styles/home.css",
            __PUBLIC__ . "styles/archives.css"
        ];

        $scripts = [
            __PUBLIC__ . "scripts/home.js"
        ];

        $page_title = "Archives";

        $archivedEmployees = Employee::getAllArchives();

        require_once dirname(__FILE__, 2) . "/Views/archives.php";
    }

    public static function settings()
    {
        $stylesheets = [
            __PUBLIC__ . "styles/settings.css"
        ];

        $scripts = [
            __PUBLIC__ . "scripts/settings.js"
        ];

        $page_title = "Account Settings";

        $username = SessionController::getSavedUser() ?? "";

        require_once dirname(__FILE__, 2) . "/Views/settings.php";
        SessionController::clearFlashMessage();
    }

    public static function securityQuestions()
    {
        $stylesheets = [
            __PUBLIC__ . "styles/security-questions.css"
        ];

        $scripts = [];

        $page_title = "Security Questions";

        $adminId = Admin::getUser(SessionController::getSavedUser())["id"] ?? "";

        require_once dirname(__FILE__, 2) . "/Views/security-questions.php";
        SessionController::setEditSecurityQuestions(false);
        SessionController::clearFlashMessage();
    }

    public static function edit()
    {
        $stylesheets = [
            __PUBLIC__ . "styles/create.css"
        ];

        $scripts = [
            __PUBLIC__ . "scripts/create.js"
        ];

        $page_title = "Edit";

        $employee = SessionController::getEmployeePDS();

        if (!$employee) {
            header("/profilesystemocd/error/not-found");
            die();
        }

        require_once dirname(__FILE__, 2) . "/Views/edit.php";
    }

    public static function securityQuestionsVerify($username, $password)
    {
        $validation = static::verify($username, $password);

        if ($validation[0]) {
            SessionController::generateCsrf();
            SessionController::lastActivity();
            SessionController::setEditSecurityQuestions(true);
        } else {
            SessionController::setFlashMessage([
                "error" => $validation[1]
            ]);
        }

        header("Location: /profilesystemocd/home/settings/security-questions");
    }

    public static function saveSecurityQuestions()
    {
        $adminId = $_POST["id"] ?? "";
        $securityQuestions = [
            "security_question_1" => $_POST["security_question_1"] ?? "",
            "security_question_2" => $_POST["security_question_2"] ?? "",
            "security_question_3" => $_POST["security_question_3"] ?? "",
            "security_question_4" => $_POST["security_question_4"] ?? "",
            "security_question_5" => $_POST["security_question_5"] ?? ""
        ];

        foreach ($securityQuestions as $securityQuestion) {
            if (empty($securityQuestion)) {
                header("Location: /profilesystemocd/home/settings/security-questions");
                die();
            }
        }

        if (Admin::saveSecurityQuestions($securityQuestions, $adminId)) {
            SessionController::setFlashMessage([
                "status" => true,
                "message" => "Security Questions Updated Successfully!"
            ]);
        } else {
            SessionController::setFlashMessage([
                "status" => false,
                "message" => "Operation Failed! You are not allowed to update your security questions at this time."
            ]);
        }

        header("Location: /profilesystemocd/home/settings/security-questions");
    }

    public static function updateAccount($post)
    {
        $username = $post["username"] ?? "";
        $password = $post["password"] ?? "";
        $confirmPassword = $post["confirm-password"] ?? "";
        $oldPassword = $post["old-password"] ?? "";

        if (empty($username) || empty($password) || empty($confirmPassword) || empty($oldPassword)) {
            SessionController::setFlashMessage([
                "status" => false,
                "message" => "All fields are required!"
            ]);
            header("location: /profilesystemocd/home/settings");
            die();
        }

        if (strcmp($password, $confirmPassword) !== 0) {
            SessionController::setFlashMessage([
                "status" => false,
                "message" => "Passwords do not match!"
            ]);
            header("location: /profilesystemocd/home/settings");
            die();
        }

        $validate = static::verify($username, $oldPassword, true);

        if ($validate[0]) {
            if (Admin::updateAccount($username, $password)) {
                SessionController::setFlashMessage([
                    "status" => true,
                    "message" => "Account Updated Successfully!"
                ]);
                header("location: /profilesystemocd/home/settings");
                die();
            } else {
                SessionController::setFlashMessage([
                    "status" => false,
                    "message" => "Something went wrong!"
                ]);
                header("location: /profilesystemocd/home/settings");
                die();
            }
        } else {
            SessionController::setFlashMessage([
                "status" => false,
                "message" => $validate[1]
            ]);
            header("location: /profilesystemocd/home/settings");
            die();
        }
    }

    private static function verify($username, $password, $tmpPassword = false)
    {
        $result = Admin::getUser($username);
        if ($result) {
            if ($result["is_temp_password"] && $tmpPassword) {
                if (strcmp($password, $result["admin_password"]) === 0) {
                    return [true, null];
                } else {
                    return [false, "Invalid Credentials!"];
                }
            }

            if (password_verify($password, $result["admin_password"])) {
                return [true, null];
            } else {
                return [false, "Invalid Credentials! Please enter a non-temporary password."];
            }
        } else {
            return [false, "User does not Exist!"];
        }
    }
}
