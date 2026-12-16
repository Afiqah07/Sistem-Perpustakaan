<?php

class Database {

    private string $host;
    private string $port;
    private string $database;
    private string $username;
    private string $password;

    private ?PDO $connection = null;

    public function __construct() {

        $envPath = __DIR__ . "/../.env";

        if (!file_exists($envPath)) {
            die("File .env tidak ditemukan.");
        }

        $config = parse_ini_file(
            $envPath,
            false,
            INI_SCANNER_RAW
        );

        if ($config === false) {
            die("Konfigurasi .env tidak dapat dibaca.");
        }

        $this->host = $config['DB_HOST'];
        $this->port = $config['DB_PORT'];
        $this->database = $config['DB_DATABASE'];
        $this->username = $config['DB_USERNAME'];
        $this->password = $config['DB_PASSWORD'];
    }

    public function getConnection(): PDO {

        if ($this->connection !== null) {
            return $this->connection;
        }

        try {

            $dsn = "mysql:host=" . $this->host .
                   ";port=" . $this->port .
                   ";dbname=" . $this->database .
                   ";charset=utf8mb4";

            $this->connection = new PDO(
                $dsn,
                $this->username,
                $this->password
            );

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $this->connection;

        } catch (PDOException $e) {
            error_log("Koneksi database gagal: " . $e->getMessage());
            die("Koneksi database gagal. Periksa konfigurasi database.");
        }
    }
}
