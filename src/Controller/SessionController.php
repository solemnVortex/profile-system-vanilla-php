<?php

namespace Ocd\Profilesystemocd\Controller;

class SessionController
{
    public static function start()
    {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 1);
        ini_set('session.use_only_cookies', 1);
        ini_set('session.use_strict_mode', 1);
        ini_set('session.cookie_samesite', 'Lax');
        ini_set('session.cookie_lifetime', 0);
        session_start();
    }
    public static function generateCsrf()
    {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }

    public static function verifyCsrf($token)
    {
        if (strcmp($token, $_SESSION["csrf_token"]) !== 0 || empty($token)) {
            header("location: /profilesystemocd/error/forbidden");
            die();
        }
    }
    public static function getCsrf()
    {
        return $_SESSION["csrf_token"] ?? "";
    }

    public static function setFlashMessage($message)
    {
        $_SESSION["flash"] = $message;
    }
    public static function getFlashMessage($key)
    {
        if (isset($_SESSION["flash"])) {
            if (isset($_SESSION["flash"][$key])) {
                return htmlspecialchars($_SESSION["flash"][$key]);
            }
        }
    }
    public static function clearFlashMessage()
    {
        unset($_SESSION["flash"]);
    }
    public static function lastActivity()
    {
        if (isset($_SESSION["last_activity"]) && (time() - $_SESSION["last_activity"] > 14400)) {
            static::logoutSession();
            die();
        }

        $_SESSION["last_activity"] = time();
    }

    public static function logoutSession()
    {
        session_unset();
        session_destroy();
        header("location: /profilesystemocd/");
    }

    public static function saveUser($user)
    {
        $_SESSION["profile-system-admin"] = $user;
        session_regenerate_id(true);
    }

    public static function getSavedUser()
    {
        return $_SESSION["profile-system-admin"] ?? NULL;
    }

    public static function saveEmployeePDS($employee)
    {
        $_SESSION["employee_pds"] = $employee;
    }

    public static function getEmployeePDS()
    {
        return $_SESSION["employee_pds"] ?? [];
    }

    public static function isEditSecurityQuestions()
    {
        return $_SESSION["edit_security_questions"] ?? false;
    }

    public static function setEditSecurityQuestions($bool)
    {
        $_SESSION["edit_security_questions"] = $bool;
    }
}
