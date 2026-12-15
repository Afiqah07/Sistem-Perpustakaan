
<?php

require_once __DIR__ . "/../models/UserRepository.php";

class AuthController {

    private $userRepository;

    public function __construct(PDO $db) {
        $this->userRepository = new UserRepository($db);
    }

    public function register($nama, $email, $password) {

        if (empty($nama) || empty($email) || empty($password)) {
            return "Semua data wajib diisi.";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return "Format email tidak valid.";
        }

        if (strlen($password) < 8) {
            return "Password minimal 8 karakter.";
        }

        $user = $this->userRepository->cariBerdasarkanEmail($email);

        if ($user) {
            return "Email sudah terdaftar.";
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $berhasil = $this->userRepository->tambahUser(
                $nama,
                $email,
                $passwordHash
            );

            if ($berhasil) {
                return "Registrasi anggota berhasil.";
            }

            return "Registrasi gagal.";
            
        } catch (PDOException $e) {
            return "Terjadi kesalahan saat registrasi.";
        }
    }

    public function login($email, $password) {

        if (empty($email) || empty($password)) {
            return "Email dan password wajib diisi.";
        }

        $user = $this->userRepository->cariBerdasarkanEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            return "Email atau password salah.";
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nama' => $user['nama'],
            'email' => $user['email'],
            'role' => $user['role']
        ];

        return "Login berhasil sebagai " . ucfirst($user['role']) . ".";
    }

    public function getUserLogin() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION['user'] ?? null;
    }

    public function hanyaAdmin() {
        $user = $this->getUserLogin();

        return $user !== null && $user['role'] === 'admin';
    }

    public function hanyaAnggota() {
        $user = $this->getUserLogin();

        return $user !== null && $user['role'] === 'anggota';
    }

    public function logout() {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION = [];
        session_destroy();

        return "Logout berhasil.";
    }
}
