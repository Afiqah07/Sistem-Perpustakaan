<?php

session_start();

require_once __DIR__ . "/../../config/Database.php";
require_once __DIR__ . "/../../controllers/AuthController.php";
require_once __DIR__ . "/../../controllers/AuthMiddleware.php";

$database = new Database();
$db = $database->getConnection();

$middleware = new AuthMiddleware($db);
$middleware->cekAdmin();

$pesan = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $aksi = $_POST['aksi'] ?? '';
    $peminjamanId = (int) ($_POST['peminjaman_id'] ?? 0);

    try {

        if ($aksi === 'setujui') {

            $stmt = $db->prepare("
                UPDATE peminjaman
                SET status = 'disetujui'
                WHERE id = :id AND status = 'menunggu'
            ");

            $stmt->execute([':id' => $peminjamanId]);

            if ($stmt->rowCount() > 0) {

                $stmtUser = $db->prepare("
                    SELECT user_id
                    FROM peminjaman
                    WHERE id = :id
                ");
                $stmtUser->execute([':id' => $peminjamanId]);
                $userId = $stmtUser->fetchColumn();

                $stmtNotif = $db->prepare("
                    INSERT INTO notifikasi (user_id, pesan)
                    VALUES (:user_id, :pesan)
                ");

                $stmtNotif->execute([
                    ':user_id' => $userId,
                    ':pesan' => 'Pengajuan peminjaman Anda telah disetujui. Silakan menunggu penyerahan buku oleh Admin.'
                ]);

                $pesan = "Pengajuan berhasil disetujui.";
            } else {
                $pesan = "Pengajuan tidak ditemukan atau sudah diproses.";
            }
        }

        elseif ($aksi === 'tolak') {

            $stmt = $db->prepare("
                UPDATE peminjaman
                SET status = 'ditolak'
                WHERE id = :id AND status = 'menunggu'
            ");

            $stmt->execute([':id' => $peminjamanId]);

            if ($stmt->rowCount() > 0) {

                $stmtUser = $db->prepare("
                    SELECT user_id
                    FROM peminjaman
                    WHERE id = :id
                ");
                $stmtUser->execute([':id' => $peminjamanId]);
                $userId = $stmtUser->fetchColumn();

                $stmtNotif = $db->prepare("
                    INSERT INTO notifikasi (user_id, pesan)
                    VALUES (:user_id, :pesan)
                ");

                $stmtNotif->execute([
                    ':user_id' => $userId,
                    ':pesan' => 'Mohon maaf, pengajuan peminjaman Anda ditolak oleh Admin.'
                ]);

                $pesan = "Pengajuan berhasil ditolak.";
            } else {
                $pesan = "Pengajuan tidak ditemukan atau sudah diproses.";
            }
        }

        elseif ($aksi === 'serahkan') {

            $tanggalPinjam = $_POST['tanggal_pinjam'] ?? '';
            $tanggalJatuhTempo = $_POST['tanggal_jatuh_tempo'] ?? '';

            if (
                empty($tanggalPinjam) ||
                empty($tanggalJatuhTempo) ||
                $tanggalJatuhTempo < $tanggalPinjam
            ) {
                throw new Exception("Tanggal pinjam dan jatuh tempo tidak valid.");
            }

            $db->beginTransaction();

            $stmt = $db->prepare("
                SELECT id, user_id
                FROM peminjaman
                WHERE id = :id
                AND status = 'disetujui'
                AND tanggal_pinjam IS NULL
                FOR UPDATE
            ");

            $stmt->execute([':id' => $peminjamanId]);
            $dataPeminjaman = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$dataPeminjaman) {
                throw new Exception("Pengajuan tidak tersedia untuk penyerahan buku.");
            }

            $stmtDetail = $db->prepare("
                SELECT buku_id, jumlah
                FROM detail_peminjaman
                WHERE peminjaman_id = :id
            ");

            $stmtDetail->execute([':id' => $peminjamanId]);
            $daftarBuku = $stmtDetail->fetchAll(PDO::FETCH_ASSOC);

            if (empty($daftarBuku)) {
                throw new Exception("Detail buku dalam pengajuan tidak ditemukan.");
            }

            foreach ($daftarBuku as $detail) {

                $stmtStok = $db->prepare("
                    UPDATE buku
                    SET stok = stok - :jumlah
                    WHERE id = :buku_id
                    AND stok >= :jumlah
                ");

                $stmtStok->execute([
                    ':jumlah' => $detail['jumlah'],
                    ':buku_id' => $detail['buku_id']
                ]);

                if ($stmtStok->rowCount() === 0) {
                    throw new Exception("Stok salah satu buku tidak mencukupi.");
                }
            }

            $stmtUpdate = $db->prepare("
                UPDATE peminjaman
                SET tanggal_pinjam = :tanggal_pinjam,
                    tanggal_jatuh_tempo = :tanggal_jatuh_tempo
                WHERE id = :id
            ");

            $stmtUpdate->execute([
                ':tanggal_pinjam' => $tanggalPinjam,
                ':tanggal_jatuh_tempo' => $tanggalJatuhTempo,
                ':id' => $peminjamanId
            ]);

            $stmtNotif = $db->prepare("
                INSERT INTO notifikasi (user_id, pesan)
                VALUES (:user_id, :pesan)
            ");

            $stmtNotif->execute([
                ':user_id' => $dataPeminjaman['user_id'],
                ':pesan' => 'Buku telah diserahkan. Tanggal jatuh tempo pengembalian: ' . $tanggalJatuhTempo
            ]);

            $db->commit();

            $pesan = "Buku berhasil diserahkan dan stok telah diperbarui.";
        }

    } catch (Exception $e) {

        if ($db->inTransaction()) {
            $db->rollBack();
        }

        $pesan = $e->getMessage();

    } catch (PDOException $e) {

        if ($db->inTransaction()) {
            $db->rollBack();
        }

        $pesan = "Terjadi kesalahan saat memproses peminjaman.";
    }
}

$sql = "
    SELECT
        p.id,
        u.nama,
        p.tanggal_pengajuan,
        p.tanggal_pinjam,
        p.tanggal_jatuh_tempo,
        p.status,
        GROUP_CONCAT(b.judul SEPARATOR ', ') AS daftar_buku,
        SUM(d.jumlah) AS total_buku
    FROM peminjaman p
    JOIN users u ON p.user_id = u.id
    JOIN detail_peminjaman d ON p.id = d.peminjaman_id
    JOIN buku b ON d.buku_id = b.id
    GROUP BY
        p.id,
        u.nama,
        p.tanggal_pengajuan,
        p.tanggal_pinjam,
        p.tanggal_jatuh_tempo,
        p.status
    ORDER BY p.tanggal_pengajuan DESC
";

$stmt = $db->query($sql);
$daftarPeminjaman = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Peminjaman - Perpustakaan</title>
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
            <a href="peminjaman.php" class="active">Peminjaman</a>
            <a href="pengembalian.php">Pengembalian</a>
            <a href="denda.php">Data Denda</a>
        </nav>

        <a href="/index.php?aksi=logout" class="logout">Logout</a>
    </aside>

    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Data Peminjaman</h1>
                <p>Kelola pengajuan peminjaman buku anggota.</p>
            </div>
        </header>

        <?php if ($pesan !== ''): ?>
            <p class="alert">
                <?= htmlspecialchars($pesan); ?>
            </p>
        <?php endif; ?>

        <section class="table-section">

            <div class="table-header">
                <h2>Daftar Peminjaman</h2>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Anggota</th>
                            <th>Judul Buku</th>
                            <th>Jumlah</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($daftarPeminjaman)): ?>

                        <tr>
                            <td colspan="9" style="text-align:center;">
                                Belum ada pengajuan peminjaman.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($daftarPeminjaman as $index => $peminjaman): ?>

                            <?php
                            $status = $peminjaman['status'];

                            $classStatus = 'status-menunggu';

                            if ($status === 'disetujui') {
                                $classStatus = 'status-disetujui';
                            } elseif ($status === 'ditolak') {
                                $classStatus = 'status-ditolak';
                            } elseif ($status === 'dikembalikan') {
                                $classStatus = 'status-disetujui';
                            }
                            ?>

                            <tr>
                                <td><?= $index + 1; ?></td>

                                <td>
                                    <?= htmlspecialchars($peminjaman['nama']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($peminjaman['daftar_buku']); ?>
                                </td>

                                <td><?= (int) $peminjaman['total_buku']; ?></td>

                                <td><?= htmlspecialchars($peminjaman['tanggal_pengajuan']); ?></td>

                                <td>
                                    <?= $peminjaman['tanggal_pinjam'] ?? '-'; ?>
                                </td>

                                <td>
                                    <?= $peminjaman['tanggal_jatuh_tempo'] ?? '-'; ?>
                                </td>

                                <td>
                                    <span class="status <?= $classStatus; ?>">
                                        <?= htmlspecialchars(ucfirst($status)); ?>
                                    </span>
                                </td>

                                <td>

                                    <?php if ($status === 'menunggu'): ?>

                                        <form method="POST" style="margin-bottom:5px;">
                                            <input type="hidden" name="peminjaman_id"
                                                value="<?= $peminjaman['id']; ?>">
                                            <input type="hidden" name="aksi" value="setujui">

                                            <button type="submit" class="btn-edit">
                                                Setujui
                                            </button>
                                        </form>

                                        <form method="POST"
                                            onsubmit="return confirm('Yakin ingin menolak pengajuan ini?');">

                                            <input type="hidden" name="peminjaman_id"
                                                value="<?= $peminjaman['id']; ?>">
                                            <input type="hidden" name="aksi" value="tolak">

                                            <button type="submit" class="btn-hapus">
                                                Tolak
                                            </button>
                                        </form>

                                    <?php elseif (
                                        $status === 'disetujui' &&
                                        $peminjaman['tanggal_pinjam'] === null
                                    ): ?>

                                        <form method="POST">

                                            <input type="hidden" name="peminjaman_id"
                                                value="<?= $peminjaman['id']; ?>">

                                            <input type="hidden" name="aksi" value="serahkan">

                                            <label>Tanggal Pinjam</label>
                                            <input type="date" name="tanggal_pinjam"
                                                value="<?= date('Y-m-d'); ?>" required>

                                            <label>Jatuh Tempo</label>
                                            <input type="date" name="tanggal_jatuh_tempo"
                                                value="<?= date('Y-m-d', strtotime('+7 days')); ?>"
                                                required>

                                            <button type="submit" class="btn-edit">
                                                Serahkan Buku
                                            </button>

                                        </form>

                                    <?php elseif (
                                        $status === 'disetujui' &&
                                        $peminjaman['tanggal_pinjam'] !== null
                                    ): ?>

                                        <span>Sudah diserahkan</span>

                                    <?php else: ?>

                                        <span>-</span>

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
