<?php
require_once __DIR__ . "/env.php"; // <-- WAJIB

class Database {
    private $pdo;

    public function __construct() {
        $host = $_ENV['DB_HOST'];
        $dbname = $_ENV['DB_NAME'];
        $user = $_ENV['DB_USER'];
        $pass = $_ENV['DB_PASS'];

        $this->pdo = new PDO(
            "mysql:host=$host;dbname=$dbname",
            $user,
            $pass,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }

    public function connect() {
        return $this->pdo;
    }
}
