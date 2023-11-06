<?php

require_once __DIR__ . "/../config/bootstrap.php";

class Conexion{

    static public function conectar(){
        $dsn = sprintf(
            "mysql:host=%s;port=%s;dbname=%s;charset=%s",
            env("DB_HOST", "localhost"),
            env("DB_PORT", "3306"),
            env("DB_NAME"),
            env("DB_CHARSET", "utf8mb4")
        );

        $link = new PDO($dsn, env("DB_USER"), env("DB_PASS", ""), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        return $link;
    }
}
