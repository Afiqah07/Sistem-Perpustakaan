
<?php

session_start();

require_once __DIR__ . "/../../config/Database.php";
require_once __DIR__ . "/../../controllers/AuthController.php";
require_once __DIR__ . "/../../controllers/AuthMiddleware.php";

// Membuat koneksi database
$database = new Database();
$db = $database->getConnection();

// Memeriksa hak akses Anggota
$middleware = new AuthMiddleware($db);
$middleware->cekAnggota();

// Mengambil informasi anggota
$auth = new AuthController($db);
$user = $auth->getUserLogin();

$idAnggota = $user['id'];

// Mengambil ID buku dari halaman detail
$idBuku = isset($_GET['id_buku']) ? (int) $_GET['id_buku'] : 0;

// Menyiapkan pesan
$pesan = '';
$jenisPesan = '';

// Memeriksa pesan dari URL
if (isset($_GET['pesan']) && $_GET['pesan'] === 'berhasil') {
    $pesan = "Pengajuan peminjaman berhasil dikirim. Silakan menunggu persetujuan Admin.";
    $jenisPesan = 'success';
}

// Proses pengajuan peminjaman
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajukan_peminjaman'])) {

    $idBuku = (int) ($_POST['id_buku'] ?? 0);
    $jumlah = (int) ($_POST['jumlah'] ?? 0);
    $catatan = trim($_POST['catatan'] ?? '');

    if ($idBuku <= 0 || $jumlah <= 0) {

        $pesan = "Silakan pilih buku dan jumlah yang valid.";
        $jenisPesan = 'error';

    } else {

        try {

            // Memeriksa buku dan stok
            $stmt = $db->prepare(
                "SELECT id, judul, stok
                 FROM buku
                 WHERE id = :id"
            );

            $stmt->execute([':id' => $idBuku]);
            $buku = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$buku) {

                $pesan = "Buku tidak ditemukan.";
                $jenisPesan = 'error';

            } elseif ($buku['stok'] < $jumlah) {

                $pesan = "Stok buku tidak mencukupi.";
                $jenisPesan = 'error';

            } else {

                // Memulai transaksi database
                $db->beginTransaction();

                // Menyimpan data peminjaman
                $stmt = $db->prepare(
                    "INSERT INTO peminjaman
                    (user_id, catatan)
                    VALUES (:user_id, :catatan)"
                );

                $stmt->execute([
                    ':user_id' => $idAnggota,
                    ':catatan' => $catatan !== '' ? $catatan : null
                ]);

                // Mengambil ID peminjaman
                $idPeminjaman = $db->lastInsertId();

                // Menyimpan detail buku yang dipinjam
                $stmt = $db->prepare(
                    "INSERT INTO detail_peminjaman
                    (peminjaman_id, buku_id, jumlah)
                    VALUES (:peminjaman_id, :buku_id, :jumlah)"
                );

                $stmt->execute([
                    ':peminjaman_id' => $idPeminjaman,
                    ':buku_id' => $idBuku,
                    ':jumlah' => $jumlah
                ]);

                // Menyimpan transaksi
                $db->commit();

                // Mengarahkan kembali ke halaman peminjaman
                header("Location: peminjaman.php?pesan=berhasil");
                exit;
            }

        } catch (PDOException $e) {

            if ($db->inTransaction()) {
                $db->rollBack();
            }

            $pesan = "Terjadi kesalahan saat mengajukan peminjaman.";
            $jenisPesan = 'error';
        }
    }
}

// Mengambil daftar buku dari database
$stmt = $db->query(
    "SELECT id, judul, stok
     FROM buku
     ORDER BY judul ASC"
);

$daftarBuku = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mengambil daftar pengajuan milik anggota
$sql = "SELECT
            peminjaman.id,
            peminjaman.tanggal_pengajuan,
            peminjaman.tanggal_pinjam,
            peminjaman.tanggal_jatuh_tempo,
            peminjaman.status,
            buku.judul,
            detail_peminjaman.jumlah
        FROM peminjaman
        INNER JOIN detail_peminjaman
            ON peminjaman.id = detail_peminjaman.peminjaman_id
        INNER JOIN buku
            ON detail_peminjaman.buku_id = buku.id
        WHERE peminjaman.user_id = :user_id
        ORDER BY peminjaman.id DESC";

$stmt = $db->prepare($sql);
$stmt->execute([':user_id' => $idAnggota]);

$daftarPeminjaman = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku - Perpustakaan</title>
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
            <a href="peminjaman.php" class="active">Peminjaman</a>
            <a href="riwayat.php">Riwayat Peminjaman</a>
            <a href="notifikasi.php">Notifikasi</a>
            <a href="profil.php">Profil Saya</a>
        </nav>

        <a href="/index.php?aksi=logout" class="logout">Logout</a>
    </aside>

    <!-- Konten Utama -->
    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Peminjaman Buku</h1>
                <p>Ajukan peminjaman dan pantau status pengajuan Anda.</p>
            </div>
        </header>

        <!-- Pesan -->
        <?php if ($pesan !== ''): ?>
            <div class="form-message <?php echo htmlspecialchars($jenisPesan); ?>">
                <?php echo htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <!-- Form Pengajuan -->
        <section class="table-section">

            <div class="table-header">
                <h2>Formulir Pengajuan Peminjaman</h2>
            </div>

            <form method="POST" action="" class="loan-form">

                <div class="form-group">
                    <label for="id_buku">Pilih Buku</label>

                    <select name="id_buku" id="id_buku" required>
                        <option value="">-- Pilih Buku --</option>

                        <?php foreach ($daftarBuku as $buku): ?>

                            <option
                                value="<?php echo (int) $buku['id']; ?>"
                                <?php echo ($idBuku === (int) $buku['id']) ? 'selected' : ''; ?>
                                <?php echo ((int) $buku['stok'] <= 0) ? 'disabled' : ''; ?>
                            >
                                <?php echo htmlspecialchars($buku['judul']); ?>
                                (Stok: <?php echo (int) $buku['stok']; ?>)
                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="form-group">
                    <label for="jumlah">Jumlah Buku</label>

                    <input
                        type="number"
                        name="jumlah"
                        id="jumlah"
                        min="1"
                        value="<?php echo isset($_POST['jumlah']) ? (int) $_POST['jumlah'] : 1; ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="tanggal_pengajuan">Tanggal Pengajuan</label>

                    <input
                        type="date"
                        id="tanggal_pengajuan"
                        value="<?php echo date('Y-m-d'); ?>"
                        readonly
                    >
                </div>

                <div class="form-group">
                    <label for="catatan">Catatan (Opsional)</label>

                    <textarea
                        name="catatan"
                        id="catatan"
                        rows="3"
                        placeholder="Tambahkan catatan jika diperlukan..."
                    ><?php echo htmlspecialchars($_POST['catatan'] ?? ''); ?></textarea>
                </div>

                <button type="submit" name="ajukan_peminjaman">
                    Ajukan Peminjaman
                </button>

                <p class="form-note">
                    Pengajuan akan menunggu persetujuan Admin.
                    Stok belum berkurang sebelum buku diserahkan.
                </p>

            </form>

        </section>

        <!-- Daftar Pengajuan -->
        <section class="table-section">

            <div class="table-header">
                <h2>Daftar Pengajuan Saya</h2>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Buku</th>
                            <th>Jumlah</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (count($daftarPeminjaman) > 0): ?>

                            <?php foreach ($daftarPeminjaman as $index => $peminjaman): ?>

                                <?php
                                $status = $peminjaman['status'];

                                $classStatus = '';

                                if ($status === 'menunggu') {
                                    $classStatus = 'status-menunggu';
                                } elseif ($status === 'disetujui') {
                                    $classStatus = 'status-disetujui';
                                } elseif ($status === 'ditolak') {
                                    $classStatus = 'status-ditolak';
                                } elseif ($status === 'dikembalikan') {
                                    $classStatus = 'status-disetujui';
                                }
                                ?>

                                <tr>
                                    <td><?php echo $index + 1; ?></td>

                                    <td>
                                        <?php echo htmlspecialchars($peminjaman['judul']); ?>
                                    </td>

                                    <td>
                                        <?php echo (int) $peminjaman['jumlah']; ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($peminjaman['tanggal_pengajuan']); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($peminjaman['tanggal_pinjam'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($peminjaman['tanggal_jatuh_tempo'] ?? '-'); ?>
                                    </td>

                                    <td>
                                        <span class="status <?php echo $classStatus; ?>">
                                            <?php echo htmlspecialchars(ucfirst($status)); ?>
                                        </span>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="7">
                                    Belum ada pengajuan peminjaman.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

</body>
</html>
