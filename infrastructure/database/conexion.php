<?php

namespace Infrastructure\Database;

use PDO;
use PDOException;

class Conexion
{
    public static function getConnection(): PDO
    {
        try {

            $dsn = "mysql:host=127.0.0.1;dbname=cleanshop;charset=utf8mb4";
            $usuario = "root";
            $password = "";

            return new PDO(
                $dsn,
                $usuario,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
                ]
            );

        } catch (PDOException $e) {

            die(
                "Error de conexión: " .
                $e->getMessage()
            );

        }
    }
}