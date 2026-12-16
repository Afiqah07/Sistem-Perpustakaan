<?php

session_start();

require_once __DIR__ . "/../../config/Database.php";
require_once __DIR__ . "/../../controllers/AuthController.php";
require_once __DIR__ . "/../../controllers/AuthMiddleware.php";

$database = new Database();
$db = $database->getConnection();

$middleware = new AuthMiddleware($db);

$middleware->cekAdmin();

$auth = new AuthController($db);
$user = $auth->getUserLogin();

$namaAdmin = $user['nama'];

$totalBuku = $db->query(
    "SELECT COUNT(*) FROM buku"
)->fetchColumn();

$totalAnggota = $db->query(
    "SELECT COUNT(*) FROM users WHERE role = 'anggota'"
)->fetchColumn();

$totalPeminjaman = $db->query(
    "SELECT COUNT(*) FROM peminjaman"
)->fetchColumn();

$totalPengembalian = $db->query(
    "SELECT COUNT(*) FROM pengembalian"
)->fetchColumn();

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Perpustakaan</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>

<div class="admin-container">

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2>Perpustakaan</h2>
        <p class="sidebar-subtitle">Panel Admin</p>

        <nav>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="buku.php">Data Buku</a>
            <a href="kategori.php">Data Kategori</a>
            <a href="anggota.php">Data Anggota</a>
            <a href="peminjaman.php">Peminjaman</a>
            <a href="pengembalian.php">Pengembalian</a>
            <a href="denda.php">Data Denda</a>
        </nav>

        <a href="/index.php?aksi=logout" class="logout">Logout</a>
    </aside>

    <!-- Konten Utama -->
    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang di Sistem Informasi Perpustakaan.</p>
            </div>

            <div class="admin-profile">
                Admin: <strong><?php echo htmlspecialchars($namaAdmin); ?></strong>
            </div>
        </header>

        <!-- Statistik -->
        <section class="statistics">

            <div class="stat-card">
                <h3>Total Buku</h3>
                <p><?php echo $totalBuku; ?></p>
            </div>

            <div class="stat-card">
                <h3>Total Anggota</h3>
                <p><?php echo $totalAnggota; ?></p>
            </div>

            <div class="stat-card">
                <h3>Peminjaman</h3>
                <p><?php echo $totalPeminjaman; ?></p>
            </div>

            <div class="stat-card">
                <h3>Pengembalian</h3>
                <p><?php echo $totalPengembalian; ?></p>
            </div>

        </section>

        <!-- Menu Pengelolaan -->
        <section class="dashboard-section">
            <h2>Pengelolaan Perpustakaan</h2>
            <p>Pilih menu berikut untuk mengelola sistem perpustakaan.</p>

            <div class="menu-grid">

                <a href="buku.php" class="menu-card">
                    <h3>Data Buku</h3>
                    <p>Tambah, ubah, dan hapus data buku.</p>
                </a>

                <a href="kategori.php" class="menu-card">
                    <h3>Data Kategori</h3>
                    <p>Kelola kategori buku perpustakaan.</p>
                </a>

                <a href="anggota.php" class="menu-card">
                    <h3>Data Anggota</h3>
                    <p>Kelola informasi anggota perpustakaan.</p>
                </a>

                <a href="peminjaman.php" class="menu-card">
                    <h3>Peminjaman</h3>
                    <p>Kelola pengajuan peminjaman buku.</p>
                </a>

                <a href="pengembalian.php" class="menu-card">
                    <h3>Pengembalian</h3>
                    <p>Kelola proses pengembalian buku.</p>
                </a>

                <a href="denda.php" class="menu-card">
                    <h3>Data Denda</h3>
                    <p>Kelola pembayaran denda anggota.</p>
                </a>

            </div>
        </section>

    </main>

</div>
<script src="/public/js/script.js"></script>
</body>
</html>
