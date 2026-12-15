
<?php

session_start();

require_once __DIR__ . "/../../config/Database.php";
require_once __DIR__ . "/../../controllers/AuthController.php";
require_once __DIR__ . "/../../controllers/AuthMiddleware.php";

// Koneksi database
$database = new Database();
$db = $database->getConnection();

// Memeriksa hak akses Anggota
$middleware = new AuthMiddleware($db);
$middleware->cekAnggota();

// Mengambil ID anggota yang sedang login
$userId = $_SESSION['user']['id'];

// Proses menandai notifikasi sudah dibaca
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['baca'])) {

    $idNotifikasi = (int) $_POST['id_notifikasi'];

    $sqlBaca = "UPDATE notifikasi
                SET status_baca = 1
                WHERE id = :id
                AND user_id = :user_id";

    $stmtBaca = $db->prepare($sqlBaca);
    $stmtBaca->execute([
        ':id' => $idNotifikasi,
        ':user_id' => $userId
    ]);

    header("Location: notifikasi.php");
    exit;
}

// Mengambil semua notifikasi milik anggota
$sql = "SELECT *
        FROM notifikasi
        WHERE user_id = :user_id
        ORDER BY created_at DESC";

$stmt = $db->prepare($sql);
$stmt->execute([':user_id' => $userId]);

$daftarNotifikasi = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Menghitung statistik notifikasi
$totalNotifikasi = count($daftarNotifikasi);
$belumDibaca = 0;
$sudahDibaca = 0;

foreach ($daftarNotifikasi as $notifikasi) {
    if ((int) $notifikasi['status_baca'] === 0) {
        $belumDibaca++;
    } else {
        $sudahDibaca++;
    }
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - Perpustakaan</title>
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
            <a href="riwayat.php">Riwayat Peminjaman</a>
            <a href="notifikasi.php" class="active">Notifikasi</a>
            <a href="profil.php">Profil Saya</a>
        </nav>

        <a href="/index.php?aksi=logout" class="logout">Logout</a>
    </aside>

    <!-- Konten Utama -->
    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Notifikasi</h1>
                <p>Lihat informasi terbaru dari sistem perpustakaan.</p>
            </div>
        </header>

        <!-- Statistik Notifikasi -->
        <section class="statistics">

            <div class="stat-card">
                <h3>Total Notifikasi</h3>
                <p><?= $totalNotifikasi; ?></p>
            </div>

            <div class="stat-card">
                <h3>Belum Dibaca</h3>
                <p><?= $belumDibaca; ?></p>
            </div>

            <div class="stat-card">
                <h3>Sudah Dibaca</h3>
                <p><?= $sudahDibaca; ?></p>
            </div>

        </section>

        <!-- Daftar Notifikasi -->
        <section class="table-section">

            <div class="table-header">
                <h2>Daftar Pemberitahuan</h2>
            </div>

            <div class="notification-list">

                <?php if (empty($daftarNotifikasi)): ?>

                    <div class="empty-state">
                        <p>Belum ada notifikasi.</p>
                    </div>

                <?php else: ?>

                    <?php foreach ($daftarNotifikasi as $notifikasi): ?>

                        <div class="notification-card">

                            <div class="notification-content">

                                <div class="notification-heading">

                                    <h3>Informasi Perpustakaan</h3>

                                    <?php if ((int) $notifikasi['status_baca'] === 0): ?>
                                        <span class="notification-badge">
                                            Baru
                                        </span>
                                    <?php endif; ?>

                                </div>

                                <p>
                                    <?= htmlspecialchars($notifikasi['pesan']); ?>
                                </p>

                                <small>
                                    <?= htmlspecialchars($notifikasi['created_at']); ?>
                                </small>

                                <div class="notification-status">

                                    Status:
                                    <?= ((int) $notifikasi['status_baca'] === 0)
                                        ? 'Belum Dibaca'
                                        : 'Sudah Dibaca'; ?>

                                </div>

                                <?php if ((int) $notifikasi['status_baca'] === 0): ?>

                                    <form method="POST" action="notifikasi.php">

                                        <input
                                            type="hidden"
                                            name="id_notifikasi"
                                            value="<?= (int) $notifikasi['id']; ?>"
                                        >

                                        <button
                                            type="submit"
                                            name="baca"
                                            class="btn-primary"
                                        >
                                            Tandai Sudah Dibaca
                                        </button>

                                    </form>

                                <?php endif; ?>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </section>

    </main>

</div>

</body>
</html>
