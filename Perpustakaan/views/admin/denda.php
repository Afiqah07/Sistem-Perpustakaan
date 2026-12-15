<?php

session_start();

require_once __DIR__ . "/../../config/Database.php";
require_once __DIR__ . "/../../controllers/AuthController.php";
require_once __DIR__ . "/../../controllers/AuthMiddleware.php";

$database = new Database();
$db = $database->getConnection();

$middleware = new AuthMiddleware($db);
$middleware->cekAdmin();

$tarifDenda = 2000;

$sql = "
    SELECT
        p.id AS peminjaman_id,
        u.nama,
        GROUP_CONCAT(b.judul SEPARATOR ', ') AS daftar_buku,
        p.tanggal_jatuh_tempo,
        pg.tanggal_kembali,
        pg.total_denda
    FROM pengembalian pg
    JOIN peminjaman p
        ON pg.peminjaman_id = p.id
    JOIN users u
        ON p.user_id = u.id
    JOIN detail_peminjaman d
        ON p.id = d.peminjaman_id
    JOIN buku b
        ON d.buku_id = b.id
    GROUP BY
        p.id,
        u.nama,
        p.tanggal_jatuh_tempo,
        pg.tanggal_kembali,
        pg.total_denda
    ORDER BY pg.tanggal_kembali DESC
";

$stmt = $db->query($sql);
$daftarDenda = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalDendaKeseluruhan = 0;

foreach ($daftarDenda as &$denda) {

    $jatuhTempo = new DateTime($denda['tanggal_jatuh_tempo']);
    $tanggalKembali = new DateTime($denda['tanggal_kembali']);

    $selisih = $jatuhTempo->diff($tanggalKembali);

    if ($tanggalKembali > $jatuhTempo) {
        $denda['hari_terlambat'] = $selisih->days;
    } else {
        $denda['hari_terlambat'] = 0;
    }
    
    $denda['jumlah_denda'] = (float) $denda['total_denda'];

    $totalDendaKeseluruhan += $denda['jumlah_denda'];
}

unset($denda);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Denda - Perpustakaan</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>

<div class="admin-container">

    <aside class="sidebar">
        <h2>Perpustakaan</h2>
        <p class="sidebar-subtitle">Panel Admin</p>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="buku.php">Data Buku</a>
            <a href="kategori.php">Data Kategori</a>
            <a href="anggota.php">Data Anggota</a>
            <a href="peminjaman.php">Peminjaman</a>
            <a href="pengembalian.php">Pengembalian</a>
            <a href="denda.php" class="active">Data Denda</a>
        </nav>

        <a href="/index.php?aksi=logout" class="logout">Logout</a>
    </aside>

    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Data Denda</h1>
                <p>Informasi denda keterlambatan pengembalian buku.</p>
            </div>
        </header>

        <section class="statistics">

            <div class="stat-card">
                <h3>Total Data Denda</h3>
                <p><?= count($daftarDenda); ?></p>
            </div>

            <div class="stat-card">
                <h3>Total Denda</h3>
                <p>
                    Rp<?= number_format($totalDendaKeseluruhan, 0, ',', '.'); ?>
                </p>
            </div>

        </section>

        <section class="table-section">

            <div class="table-header">
                <h2>Daftar Denda Anggota</h2>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Kembali</th>
                            <th>Hari Terlambat</th>
                            <th>Jumlah Denda</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($daftarDenda)): ?>

                        <tr>
                            <td colspan="7" style="text-align:center;">
                                Belum ada data pengembalian.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($daftarDenda as $index => $denda): ?>

                            <tr>

                                <td><?= $index + 1; ?></td>

                                <td>
                                    <?= htmlspecialchars($denda['nama']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($denda['daftar_buku']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($denda['tanggal_jatuh_tempo']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($denda['tanggal_kembali']); ?>
                                </td>

                                <td>
                                    <?= $denda['hari_terlambat']; ?> hari
                                </td>

                                <td>
                                    Rp<?= number_format($denda['jumlah_denda'], 0, ',', '.'); ?>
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
