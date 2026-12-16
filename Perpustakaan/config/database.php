<?php

class Database {

    private $host = "192.168.1.12";
    private $port = "3306";
    private $database = "db_perpustakaan";
    private $username = "perpustakaan";
    private $password = "Perpus2026!";

    private ?PDO $connection = null;

    public function getConnection() {

        $this->connection = null;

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

        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }

        return $this->connection;
    }
}
