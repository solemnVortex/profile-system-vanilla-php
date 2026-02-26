<?php

use Ocd\Profilesystemocd\Controller\EmployeeController;
use Ocd\Profilesystemocd\Controller\ErrorController;

require dirname(__FILE__) . "/vendor/autoload.php";

define("__PUBLIC__", "/profilesystemocd/public/");

use Dotenv\Dotenv;

use Ocd\Profilesystemocd\Controller\AuthController;
use Ocd\Profilesystemocd\Controller\FileController;
use Ocd\Profilesystemocd\Controller\HomeController;
use Ocd\Profilesystemocd\Controller\SessionController;
use Ocd\Profilesystemocd\Model\Admin;

$env = Dotenv::createImmutable(__DIR__);
$env->load();

$requestUri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$requestUri = trim($requestUri, "/");

SessionController::start();

switch ($requestUri) {
    case "profilesystemocd":
        Admin::isLoggedIn();
        SessionController::generateCsrf();
        AuthController::index();
        break;
    case "profilesystemocd/login":
        notPost();

        $csrf_token = $_POST["csrf_token"] ?? "";
        $username = $_POST["username"] ?? "";
        $password = $_POST["password"] ?? "";

        SessionController::verifyCsrf($csrf_token);
        AuthController::login($username, $password);
        break;
    case "profilesystemocd/logout":
        notPost();

        $csrf_token = $_POST["csrf_token"] ?? "";

        SessionController::verifyCsrf($csrf_token);
        SessionController::logoutSession();
        break;
    case "profilesystemocd/home":
        Admin::isLoggedOut();
        SessionController::lastActivity();
        HomeController::index();
        break;
    case "profilesystemocd/forgot-password":
        Admin::isLoggedIn();
        SessionController::generateCsrf();
        AuthController::forgotPassword();
        break;
    case "profilesystemocd/forgot-password/verify-reset":
        notPost();

        $username = $_POST["username"] ?? "";
        $adminId = Admin::getUser($username)["id"] ?? "";

        $answers = [
            "q1" => $_POST["security_question_1"] ?? "",
            "q2" => $_POST["security_question_2"] ?? "",
            "q3" => $_POST["security_question_3"] ?? "",
            "q4" => $_POST["security_question_4"] ?? "",
            "q5" => $_POST["security_question_5"] ?? ""
        ];

        foreach ($answers as $answer) {
            if (empty($answer)) {
                header("Location: /profilesystemocd/forgot-password");
                die();
            }
        }

        if (Admin::verifyAnswers($answers, $adminId)) {
            $result = Admin::setTemporaryPassword($adminId);
            if ($result[0]) {
                SessionController::setFlashMessage([
                    "error" => "Your Temporary Password (insecure) is " . $result[1]
                ]);
                header("location: /profilesystemocd/");
            }
        } else {
            SessionController::setFlashMessage([
                "error" => "Invalid Answers!"
            ]);
            header("Location: /profilesystemocd/forgot-password");
            die();
        }

        break;
    case "profilesystemocd/home/create":
        Admin::isLoggedOut();
        SessionController::lastActivity();
        SessionController::generateCsrf();
        HomeController::create();
        break;
    case "profilesystemocd/home/archives":
        Admin::isLoggedOut();
        SessionController::lastActivity();
        SessionController::generateCsrf();
        HomeController::archives();
        break;
    case "profilesystemocd/home/settings":
        Admin::isLoggedOut();
        SessionController::lastActivity();
        SessionController::generateCsrf();
        HomeController::settings();
        break;
    case "profilesystemocd/home/settings/update-account":
        postOperations();
        HomeController::updateAccount($_POST);
        break;
    case "profilesystemocd/home/settings/security-questions":
        Admin::isLoggedOut();
        SessionController::lastActivity();
        SessionController::generateCsrf();
        HomeController::securityQuestions();
        break;
    case "profilesystemocd/home/settings/security-questions/save-questions":
        postOperations();
        HomeController::saveSecurityQuestions();
        break;
    case "profilesystemocd/home/settings/security-questions/verify":
        postOperations();

        $username = SessionController::getSavedUser();
        $password = $_POST["password"] ?? "";

        HomeController::securityQuestionsVerify($username, $password);
        break;
    case "profilesystemocd/home/edit":
        Admin::isLoggedOut();
        SessionController::lastActivity();
        SessionController::generateCsrf();
        HomeController::edit();
        break;
    case "profilesystemocd/archive-operations":
        postOperations();
        EmployeeController::archiveOperations();
        break;
    case "profilesystemocd/create-employee":
        postOperations();
        EmployeeController::store($_POST, $_FILES);
        break;
    case "profilesystemocd/update-employee":
        postOperations();
        EmployeeController::edit($_POST, $_FILES);
        break;
    case "profilesystemocd/employee":
        Admin::isLoggedOut();
        SessionController::lastActivity();
        SessionController::generateCsrf();
        EmployeeController::index();
        break;
    case "profilesystemocd/employee/profile-image":
        Admin::isLoggedOut();
        FileController::getProfileImage();
        break;
    case "profilesystemocd/add-files":
        postOperations();
        FileController::addFiles();
        break;
    case "profilesystemocd/pdf-file":
        Admin::isLoggedOut();
        SessionController::lastActivity();
        FileController::getPdfFile();
        break;
    case "profilesystemocd/export":
        Admin::isLoggedOut();
        SessionController::lastActivity();
        FileController::export();
        break;
}

switch ($requestUri) {
    case "profilesystemocd/error/forbidden":
        ErrorController::forbidden();
        break;
    case "profilesystemocd/error/bad-request":
        ErrorController::badRequest();
        break;
    case "profilesystemocd/error/server-error":
        ErrorController::serverError();
        break;
    case "profilesystemocd/error/not-found":
        ErrorController::notFound();
        break;
}

function postOperations()
{
    notPost();

    Admin::isLoggedOut();

    $csrf_token = $_POST["csrf_token"] ?? "";

    SessionController::verifyCsrf($csrf_token);
    SessionController::lastActivity();
}

function notPost()
{
    if ($_SERVER["REQUEST_METHOD"] !== "POST") {
        ErrorController::badRequest();
    }
}
