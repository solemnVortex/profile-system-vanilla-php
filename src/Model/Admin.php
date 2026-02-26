<?php

namespace Ocd\Profilesystemocd\Model;

use Ocd\Profilesystemocd\Controller\SessionController;
use Ocd\Profilesystemocd\Database\Connection;
use PDOException;

class Admin
{
    public static function getUser($username)
    {
        try {
            $query = Connection::getConnection()->prepare("SELECT * FROM admins WHERE BINARY username = :username;");
            $query->execute([":username" => $username]);

            return $query->fetch();
        } catch (PDOException $e) {
            header("location: /profilesystemocd/error/server-error");
            die();
        }
    }

    public static function isLoggedOut()
    {
        if (!SessionController::getSavedUser()) {
            header("location: /profilesystemocd/");
            die();
        }
    }
    public static function isLoggedIn()
    {
        if (SessionController::getSavedUser()) {
            header("location: /profilesystemocd/home");
            die();
        }
    }

    public static function saveSecurityQuestions($answers, $id)
    {
        try {
            $hashedAnswers = [];

            foreach ($answers as $key => $answer) {
                $hashedAnswers[$key] = password_hash(strtolower(trim($answer)), PASSWORD_BCRYPT);
            }

            $query = Connection::getConnection()->prepare("INSERT INTO questions (q1, q2, q3, q4, q5, admin_id) VALUES (:q1, :q2, :q3, :q4, :q5, :id) ON DUPLICATE KEY UPDATE q1 = :q1, q2 = :q2, q3 = :q3, q4 = :q4, q5 = :q5;");

            return $query->execute([
                ":q1" => $hashedAnswers["security_question_1"],
                ":q2" => $hashedAnswers["security_question_2"],
                ":q3" => $hashedAnswers["security_question_3"],
                ":q4" => $hashedAnswers["security_question_4"],
                ":q5" => $hashedAnswers["security_question_5"],
                ":id" => $id
            ]);
        } catch (PDOException $e) {
            header("location: /profilesystemocd/error/server-error");
            die();
        }
    }

    public static function verifyAnswers($answers, $id)
    {
        try {
            $query = Connection::getConnection()->prepare("SELECT * FROM questions WHERE admin_id = :id;");
            $query->execute([":id" => $id]);

            $result = $query->fetch();

            if ($result) {
                foreach ($answers as $key => $answer) {
                    if (!password_verify(strtolower(trim($answer)), $result[$key])) {
                        return false;
                    }
                }
                return true;
            }
            return false;
        } catch (PDOException $e) {
            header("location: /profilesystemocd/error/server-error");
            die();
        }
    }

    public static function setTemporaryPassword($id)
    {
        try {
            $randomChars = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
            $newPassword = "";
            $passwordLength = 6;

            for ($index = 0; $index < $passwordLength; $index++) {
                $newPassword .= $randomChars[rand(0, strlen($randomChars) - 1)];
            }

            $query = Connection::getConnection()->prepare("UPDATE admins SET admin_password = :password, is_temp_password = 1, temp_password_expiry = NOW() WHERE id = :id;");
            $result = $query->execute([
                ":password" => $newPassword,
                ":id" => $id
            ]);

            return [$result, $newPassword];
        } catch (PDOException $e) {
            header("location: /profilesystemocd/error/server-error");
            die();
        }
    }

    public static function updateAccount($username, $password)
    {
        try {
            $query = Connection::getConnection()->prepare("UPDATE admins SET username = :username, admin_password = :password, is_temp_password = :isTemp, temp_password_expiry = :tempExpiry WHERE BINARY username = :username;");
            $result = $query->execute([
                ":username" => $username,
                ":password" => password_hash($password, PASSWORD_BCRYPT),
                ":isTemp" => 0,
                ":tempExpiry" => null
            ]);

            return $result;
        } catch (PDOException $e) {
            header("location: /profilesystemocd/error/server-error");
            die();
        }
    }
}
