
<?php

session_start();

require_once __DIR__ . "/config/Database.php";
require_once __DIR__ . "/controllers/AuthController.php";

// Membuat koneksi database
$database = new Database();
$db = $database->getConnection();

// Membuat objek AuthController

// Mengambil aksi dari URL
$aksi = $_GET['aksi'] ?? 'login';

$auth = new AuthController($db);

if ($aksi === 'logout') {
    $auth->logout();

    header("Location: /index.php");
    exit;
}

// Proses registrasi
if ($aksi === 'register') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $nama = trim($_POST['nama'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $konfirmasi = $_POST['konfirmasi_password'] ?? '';

        if ($password !== $konfirmasi) {
            $pesan = "Konfirmasi password tidak sesuai.";
        } else {
            $pesan = $auth->register($nama, $email, $password);
        }

        echo "<script>
            alert(" . json_encode($pesan) . ");
            window.location.href = 'index.php?halaman=register';
        </script>";

        exit;
    }

    require_once __DIR__ . "/views/auth/register.php";
    exit;
}

// Proses login
if ($aksi === 'login') {

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $pesan = $auth->login($email, $password);

        if ($auth->getUserLogin() !== null) {

            $user = $auth->getUserLogin();

            if ($user['role'] === 'admin') {
                header("Location: views/admin/dashboard.php");
            } else {
                header("Location: views/anggota/dashboard.php");
            }

            exit;
        }

        echo "<script>
            alert(" . json_encode($pesan) . ");
            window.location.href = 'index.php';
        </script>";

        exit;
    }

    require_once __DIR__ . "/views/auth/login.php";
    exit;
}

// Halaman tidak ditemukan
http_response_code(404);
echo "Halaman tidak ditemukan.";
