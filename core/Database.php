<?php
namespace Core;

use mysqli;
use Exception;

class Database
{
    private static $instance;

    public static function getConnection()
    {
        if (!self::$instance) {
            $host = $_ENV['DB_HOST'];
            $user = $_ENV['DB_USER'];
            $pass = $_ENV['DB_PASS'];
            $name = $_ENV['DB_NAME'];
            $port = $_ENV['DB_PORT'];

            self::$instance = new mysqli($host, $user, $pass, $name, $port);

            if (self::$instance->connect_error) {
                throw new Exception('Erro ao conectar ao banco: ' . self::$instance->connect_error);
            }

            self::$instance->set_charset("utf8mb4");
        }

        return self::$instance;
    }
}
