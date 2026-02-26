<?php

namespace Ocd\Profilesystemocd\Controller;

use Ocd\Profilesystemocd\Model\Admin;

class AuthController
{
    public static function index()
    {
        require_once dirname(__FILE__, 2) . "/Views/login.php";
        SessionController::clearFlashMessage();
    }

    public static function login($username, $password)
    {
        $result = Admin::getUser($username);
        if ($result) {
            if ($result["is_temp_password"]) {

                if (time() - strtotime($result["temp_password_expiry"]) > 60 * 5) {
                    SessionController::setFlashMessage([
                        "username" => $username,
                        "error" => "Temporary Password Expired!"
                    ]);

                    header("Location: /profilesystemocd/");
                    die();
                }

                if (strcmp($password, $result["admin_password"]) === 0) {
                    SessionController::generateCsrf();
                    SessionController::saveUser($result["username"]);
                    SessionController::lastActivity();
                    header("Location: /profilesystemocd/home/settings");
                    die();
                }
            }

            if (password_verify($password, $result["admin_password"])) {
                SessionController::generateCsrf();
                SessionController::saveUser($result["username"]);
                SessionController::lastActivity();
                header("Location: /profilesystemocd/home");
            } else {
                SessionController::setFlashMessage([
                    "username" => $username,
                    "error" => "Invalid Credentials!"
                ]);
                header("Location: /profilesystemocd/");
            }
        } else {
            SessionController::setFlashMessage([
                "username" => $username,
                "error" => "User does not Exist!"
            ]);
            header("Location: /profilesystemocd/");
        }
    }

    public static function forgotPassword()
    {
        require_once dirname(__FILE__, 2) . "/Views/forgot-password.php";
        SessionController::clearFlashMessage();
    }
}
