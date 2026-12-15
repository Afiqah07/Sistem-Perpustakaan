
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

// Mengambil ID buku dari URL
$idBuku = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Mengambil detail buku dari database
$sql = "SELECT
            buku.id,
            buku.judul,
            buku.penulis,
            buku.penerbit,
            buku.tahun_terbit,
            buku.isbn,
            buku.stok,
            buku.lokasi_rak,
            buku.deskripsi,
            kategori.nama_kategori
        FROM buku
        LEFT JOIN kategori
        ON buku.kategori_id = kategori.id
        WHERE buku.id = :id";

$stmt = $db->prepare($sql);
$stmt->execute([':id' => $idBuku]);

$buku = $stmt->fetch(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Buku - Perpustakaan</title>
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
            <a href="katalog.php" class="active">Katalog Buku</a>
            <a href="peminjaman.php">Peminjaman</a>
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
                <h1>Detail Buku</h1>
                <p>Informasi lengkap koleksi buku perpustakaan.</p>
            </div>
        </header>

        <?php if ($buku !== false): ?>

            <section class="book-detail-card">

                <div class="book-detail-cover">
                    <span>BUKU</span>
                </div>

                <div class="book-detail-info">

                    <h2>
                        <?php echo htmlspecialchars($buku['judul']); ?>
                    </h2>

                    <p>
                        <strong>Penulis:</strong>
                        <?php echo htmlspecialchars($buku['penulis']); ?>
                    </p>

                    <p>
                        <strong>Penerbit:</strong>
                        <?php echo htmlspecialchars($buku['penerbit'] ?? '-'); ?>
                    </p>

                    <p>
                        <strong>Kategori:</strong>
                        <?php echo htmlspecialchars($buku['nama_kategori'] ?? 'Belum ada kategori'); ?>
                    </p>

                    <p>
                        <strong>Tahun Terbit:</strong>
                        <?php echo htmlspecialchars((string) ($buku['tahun_terbit'] ?? '-')); ?>
                    </p>

                    <p>
                        <strong>ISBN:</strong>
                        <?php echo htmlspecialchars($buku['isbn'] ?? '-'); ?>
                    </p>

                    <p>
                        <strong>Lokasi Rak:</strong>
                        <?php echo htmlspecialchars($buku['lokasi_rak'] ?? '-'); ?>
                    </p>

                    <p>
                        <strong>Stok:</strong>
                        <?php echo (int) $buku['stok']; ?> buku
                    </p>

                    <div class="book-description">
                        <strong>Deskripsi Buku:</strong>

                        <p>
                            <?php echo htmlspecialchars($buku['deskripsi'] ?? 'Belum ada deskripsi.'); ?>
                        </p>
                    </div>

                    <div class="book-detail-actions">

                        <?php if ((int) $buku['stok'] > 0): ?>

                            <span class="status status-disetujui">
                                Buku Tersedia
                            </span>

                            <a
                                href="peminjaman.php?id_buku=<?php echo (int) $buku['id']; ?>"
                                class="btn-detail"
                            >
                                Ajukan Peminjaman
                            </a>

                        <?php else: ?>

                            <span class="status status-ditolak">
                                Stok Buku Habis
                            </span>

                        <?php endif; ?>

                        <a href="katalog.php" class="btn-kembali">
                            Kembali ke Katalog
                        </a>

                    </div>

                </div>

            </section>

        <?php else: ?>

            <section class="table-section">
                <h2>Buku Tidak Ditemukan</h2>
                <p>ID buku yang Anda pilih tidak tersedia.</p>

                <a href="katalog.php" class="btn-detail">
                    Kembali ke Katalog
                </a>
            </section>

        <?php endif; ?>

    </main>

</div>

</body>
</html>
