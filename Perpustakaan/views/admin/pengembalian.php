<?php

session_start();

require_once __DIR__ . "/../../config/Database.php";
require_once __DIR__ . "/../../models/Denda.php";
require_once __DIR__ . "/../../controllers/AuthController.php";
require_once __DIR__ . "/../../controllers/AuthMiddleware.php";

$database = new Database();
$db = $database->getConnection();

$middleware = new AuthMiddleware($db);
$middleware->cekAdmin();

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $peminjamanId = (int) ($_POST['peminjaman_id'] ?? 0);
    $tanggalKembali = $_POST['tanggal_kembali'] ?? '';
    $keterangan = trim($_POST['keterangan'] ?? '');

    try {

        
        $formatTanggal = DateTime::createFromFormat('Y-m-d', $tanggalKembali);

        if (
            $peminjamanId <= 0 ||
            !$formatTanggal ||
                 $formatTanggal->format('Y-m-d') !== $tanggalKembali
        ) {
            throw new Exception("Data pengembalian tidak valid.");
        }


        $db->beginTransaction();

        $stmt = $db->prepare("
            SELECT id, user_id, tanggal_pinjam, tanggal_jatuh_tempo
            FROM peminjaman
            WHERE id = :id
            AND status = 'disetujui'
            AND tanggal_pinjam IS NOT NULL
            FOR UPDATE
        ");

        $stmt->execute([':id' => $peminjamanId]);
        $peminjaman = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$peminjaman) {
            throw new Exception("Peminjaman tidak ditemukan atau belum diserahkan.");
        }
        // Menghitung denda keterlambatan secara otomatis
        $denda = new Denda();

        $totalDenda = $denda->hitungBerdasarkanTanggal(
        $peminjaman['tanggal_jatuh_tempo'],
        $tanggalKembali
        );

        $stmtCek = $db->prepare("
            SELECT id
            FROM pengembalian
            WHERE peminjaman_id = :id
        ");

        $stmtCek->execute([':id' => $peminjamanId]);

        if ($stmtCek->fetch()) {
            throw new Exception("Peminjaman ini sudah dikembalikan.");
        }

        $stmtDetail = $db->prepare("
            SELECT buku_id, jumlah
            FROM detail_peminjaman
            WHERE peminjaman_id = :id
        ");

        $stmtDetail->execute([':id' => $peminjamanId]);
        $daftarBuku = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);

        if (empty($daftarBuku)) {
            throw new Exception("Detail buku tidak ditemukan.");
        }

        foreach ($daftarBuku as $detail) {

            $stmtStok = $db->prepare("
                UPDATE buku
                SET stok = stok + :jumlah
                WHERE id = :buku_id
            ");

            $stmtStok->execute([
                ':jumlah' => $detail['jumlah'],
                ':buku_id' => $detail['buku_id']
            ]);

            if ($stmtStok->rowCount() === 0) {
                throw new Exception("Gagal memperbarui stok buku.");
            }
        }

        $stmtInsert = $db->prepare("
            INSERT INTO pengembalian
                (peminjaman_id, tanggal_kembali, total_denda, keterangan)
            VALUES
                (:peminjaman_id, :tanggal_kembali, :total_denda, :keterangan)
        ");

        $stmtInsert->execute([
            ':peminjaman_id' => $peminjamanId,
            ':tanggal_kembali' => $tanggalKembali,
            ':total_denda' => $totalDenda,
            ':keterangan' => $keterangan !== '' ? $keterangan : null
        ]);

        $stmtUpdate = $db->prepare("
            UPDATE peminjaman
            SET status = 'dikembalikan'
            WHERE id = :id
        ");

        $stmtUpdate->execute([':id' => $peminjamanId]);

        $stmtNotif = $db->prepare("
            INSERT INTO notifikasi (user_id, pesan)
            VALUES (:user_id, :pesan)
        ");

        $stmtNotif->execute([
            ':user_id' => $peminjaman['user_id'],
            ':pesan' => 'Pengembalian buku berhasil dicatat pada tanggal ' . $tanggalKembali .
                '. Total denda: Rp ' . number_format((float) $totalDenda, 0, ',', '.')
        ]);

        $db->commit();

        $pesan = "Pengembalian berhasil diproses. Stok buku telah diperbarui.";

    
    } catch (PDOException $e) {

        if ($db->inTransaction()) {
            $db->rollBack();
        }

        $pesan = "Terjadi kesalahan database saat memproses pengembalian.";

    } catch (Exception $e) {

        if ($db->inTransaction()) {
            $db->rollBack();
        }

        $pesan = $e->getMessage();
    }
}

$sql = "
    SELECT
        p.id,
        u.nama,
        p.tanggal_pinjam,
        p.tanggal_jatuh_tempo,
        GROUP_CONCAT(b.judul SEPARATOR ', ') AS daftar_buku,
        SUM(d.jumlah) AS total_buku,
        pg.tanggal_kembali,
        pg.total_denda,
        pg.keterangan
    FROM peminjaman p
    JOIN users u
        ON p.user_id = u.id
    JOIN detail_peminjaman d
        ON p.id = d.peminjaman_id
    JOIN buku b
        ON d.buku_id = b.id
    LEFT JOIN pengembalian pg
        ON p.id = pg.peminjaman_id
    WHERE p.tanggal_pinjam IS NOT NULL
    GROUP BY
        p.id,
        u.nama,
        p.tanggal_pinjam,
        p.tanggal_jatuh_tempo,
        pg.tanggal_kembali,
        pg.total_denda,
        pg.keterangan
    ORDER BY p.tanggal_pinjam DESC
";

$stmt = $db->query($sql);
$daftarPengembalian = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengembalian - Perpustakaan</title>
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
            <a href="pengembalian.php" class="active">Pengembalian</a>
            <a href="denda.php">Data Denda</a>
        </nav>

        <a href="/index.php?aksi=logout" class="logout">Logout</a>
    </aside>

    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Data Pengembalian</h1>
                <p>Kelola proses pengembalian buku anggota.</p>
            </div>
        </header>

        <?php if ($pesan !== ''): ?>
            <p class="alert">
                <?= htmlspecialchars($pesan); ?>
            </p>
        <?php endif; ?>

        <section class="table-section">

            <div class="table-header">
                <h2>Daftar Pengembalian</h2>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Jumlah</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Kembali</th>
                            <th>Total Denda</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($daftarPengembalian)): ?>

                        <tr>
                            <td colspan="10" style="text-align:center;">
                                Belum ada data peminjaman yang diserahkan.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($daftarPengembalian as $index => $pengembalian): ?>

                            <?php
                            $sudahKembali = $pengembalian['tanggal_kembali'] !== null;
                            ?>

                            <tr>

                                <td><?= $index + 1; ?></td>

                                <td>
                                    <?= htmlspecialchars($pengembalian['nama']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($pengembalian['daftar_buku']); ?>
                                </td>

                                <td>
                                    <?= (int) $pengembalian['total_buku']; ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($pengembalian['tanggal_pinjam']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($pengembalian['tanggal_jatuh_tempo'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($pengembalian['tanggal_kembali'] ?? '-'); ?>
                                </td>

                                <td>
                                    Rp <?= number_format((float) ($pengembalian['total_denda'] ?? 0), 0, ',', '.'); ?>
                                </td>

                                <td>
                                    <?php if ($sudahKembali): ?>

                                        <span class="status status-disetujui">
                                            Dikembalikan
                                        </span>

                                    <?php else: ?>

                                        <span class="status status-menunggu">
                                            Belum Dikembalikan
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>

                                    <?php if (!$sudahKembali): ?>

                                        <form method="POST">

                                            <input type="hidden"
                                                name="peminjaman_id"
                                                value="<?= $pengembalian['id']; ?>">

                                            <label>Tanggal Kembali</label>

                                            <input type="date"
                                                name="tanggal_kembali"
                                                value="<?= date('Y-m-d'); ?>"
                                                required>

                                            <p>
                                            <strong>Denda:</strong>
                                                Dihitung otomatis oleh sistem berdasarkan keterlambatan.
                                                Tarif Rp2.000 per hari.
                                            </p>

                                            <label>Keterangan</label>

                                            <input type="text"
                                                name="keterangan"
                                                placeholder="Opsional">

                                            <button type="submit" class="btn-edit"
                                                onclick="return confirm('Proses pengembalian buku ini?');">
                                                Proses Pengembalian
                                            </button>

                                        </form>

                                    <?php else: ?>

                                        <span>Selesai</span>

                                    <?php endif; ?>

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
