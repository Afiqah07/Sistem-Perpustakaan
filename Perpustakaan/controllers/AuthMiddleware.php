<?php

require_once __DIR__ . "/AuthController.php";

class AuthMiddleware {

    private $auth;

    public function __construct(PDO $db) {
        $this->auth = new AuthController($db);
    }

    public function cekLogin() {

        if ($this->auth->getUserLogin() === null) {
            header("Location: /index.php");
            exit;
        }
    }

    public function cekAdmin() {

        $this->cekLogin();

        if (!$this->auth->hanyaAdmin()) {
            http_response_code(403);
            exit("Akses ditolak! Halaman ini khusus Admin.");
        }
    }

    public function cekAnggota() {

        $this->cekLogin();

        if (!$this->auth->hanyaAnggota()) {
            http_response_code(403);
            exit("Akses ditolak! Halaman ini khusus Anggota.");
        }
    }
}
