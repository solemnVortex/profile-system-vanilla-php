<?php

namespace Ocd\Profilesystemocd\Controller;

class ErrorController
{
    public static function forbidden()
    {
        http_response_code(403);
        $status = 403;
        $type = "FORBIDDEN";
        require_once dirname(__FILE__, 2) . "/Views/errors/error.php";
        die();
    }

    public static function serverError()
    {
        http_response_code(500);
        $status = 500;
        $type = "SERVER ERROR";
        require_once dirname(__FILE__, 2) . "/Views/errors/error.php";
        die();
    }

    public static function badRequest()
    {
        http_response_code(400);
        $status = 400;
        $type = "BAD REQUEST";
        require_once dirname(__FILE__, 2) . "/Views/errors/error.php";
        die();
    }

    public static function notFound()
    {
        http_response_code(404);
        $status = 404;
        $type = "NOT FOUND";
        require_once dirname(__FILE__, 2) . "/Views/errors/error.php";
        die();
    }
}
