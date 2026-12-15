
<?php

session_start();

require_once __DIR__ . "/../../config/Database.php";
require_once __DIR__ . "/../../controllers/AuthController.php";
require_once __DIR__ . "/../../controllers/AuthMiddleware.php";

// Koneksi database
$database = new Database();
$db = $database->getConnection();

// Memastikan pengguna adalah Anggota
$middleware = new AuthMiddleware($db);
$middleware->cekAnggota();

// Mengambil ID anggota yang sedang login
$user = $_SESSION['user'];
$userId = $user['id'];

// Mengambil riwayat peminjaman dari database
$sql = "SELECT
            p.id,
            p.tanggal_pengajuan,
            p.tanggal_pinjam,
            p.tanggal_jatuh_tempo,
            p.status,
            b.judul,
            d.jumlah,
            pg.tanggal_kembali
        FROM peminjaman p
        JOIN detail_peminjaman d
            ON p.id = d.peminjaman_id
        JOIN buku b
            ON d.buku_id = b.id
        LEFT JOIN pengembalian pg
            ON p.id = pg.peminjaman_id
        WHERE p.user_id = :user_id
        ORDER BY p.tanggal_pengajuan DESC";

$stmt = $db->prepare($sql);
$stmt->execute([':user_id' => $userId]);

$daftarRiwayat = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menghitung statistik
$totalRiwayat = count($daftarRiwayat);
$totalDikembalikan = 0;
$totalAktif = 0;
$totalDitolak = 0;

foreach ($daftarRiwayat as $riwayat) {

    if ($riwayat['status'] === 'dikembalikan') {
        $totalDikembalikan++;

    } elseif (
        $riwayat['status'] === 'disetujui' &&
        $riwayat['tanggal_pinjam'] !== null
    ) {
        $totalAktif++;

    } elseif ($riwayat['status'] === 'ditolak') {
        $totalDitolak++;
    }
}

?> 

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Peminjaman - Perpustakaan</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>

<div class="admin-container">

    <!-- Sidebar Anggota -->
    <aside class="sidebar">
        <h2>Perpustakaan</h2>
        <p class="sidebar-subtitle">Panel Anggota</p>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="katalog.php">Katalog Buku</a>
            <a href="peminjaman.php">Peminjaman</a>
            <a href="riwayat.php" class="active">Riwayat Peminjaman</a>
            <a href="notifikasi.php">Notifikasi</a>
            <a href="profil.php">Profil Saya</a>
        </nav>

        <a href="/index.php?aksi=logout" class="logout">Logout</a>
    </aside>

    <!-- Konten Utama -->
    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Riwayat Peminjaman</h1>
                <p>Lihat seluruh aktivitas peminjaman buku Anda.</p>
            </div>
        </header>

        <!-- Statistik Riwayat -->
        <section class="statistics">

            <div class="stat-card">
                <h3>Total Riwayat</h3>
                <p><?php echo $totalRiwayat; ?></p>
            </div>

            <div class="stat-card">
                <h3>Dikembalikan</h3>
                <p><?php echo $totalDikembalikan; ?></p>
            </div>

            <div class="stat-card">
                <h3>Peminjaman Aktif</h3>
                <p><?php echo $totalAktif; ?></p>
            </div>

            <div class="stat-card">
                <h3>Ditolak</h3>
                <p><?php echo $totalDitolak; ?></p>
            </div>

        </section>

        <!-- Tabel Riwayat -->
        <section class="table-section">

            <div class="table-header">
                <h2>Daftar Riwayat Buku</h2>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        
<?php if (empty($daftarRiwayat)): ?>

    <tr>
        <td colspan="7" style="text-align: center;">
            Belum ada riwayat peminjaman.
        </td>
    </tr>

<?php else: ?>

    <?php foreach ($daftarRiwayat as $index => $riwayat): ?>

        <?php
        $status = ucfirst($riwayat['status']);

        $classStatus = '';

        if ($riwayat['status'] === 'dikembalikan') {
            $classStatus = 'status-disetujui';
        } elseif ($riwayat['status'] === 'disetujui') {
            $classStatus = 'status-menunggu';
        } elseif ($riwayat['status'] === 'ditolak') {
            $classStatus = 'status-ditolak';
        } elseif ($riwayat['status'] === 'menunggu') {
            $classStatus = 'status-menunggu';
        }
        ?>

        <tr>
            <td><?= $index + 1; ?></td>

            <td>
                <?= htmlspecialchars($riwayat['judul']); ?>
            </td>

            <td><?= $riwayat['tanggal_pengajuan']; ?></td>

            <td>
                <?= $riwayat['tanggal_pinjam'] ?? '-'; ?>
            </td>

            <td>
                <?= $riwayat['tanggal_jatuh_tempo'] ?? '-'; ?>
            </td>

            <td>
                <?= $riwayat['tanggal_kembali'] ?? '-'; ?>
            </td>

            <td>
                <span class="status <?= $classStatus; ?>">
                    <?= htmlspecialchars($status); ?>
                </span>
            </td>
        </tr>

    <?php endforeach; ?>

<?php endif; ?>


                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
