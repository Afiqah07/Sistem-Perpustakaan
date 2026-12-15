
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

// Mengambil kata kunci pencarian
$keyword = trim($_GET['keyword'] ?? '');

// Mengambil data buku dan kategori
$sql = "SELECT
            buku.id,
            buku.judul,
            buku.penulis,
            buku.tahun_terbit,
            buku.stok,
            kategori.nama_kategori
        FROM buku
        LEFT JOIN kategori
        ON buku.kategori_id = kategori.id";

if ($keyword !== '') {
    $sql .= " WHERE buku.judul LIKE :keyword
              OR buku.penulis LIKE :keyword";
}

$sql .= " ORDER BY buku.judul ASC";

$stmt = $db->prepare($sql);

if ($keyword !== '') {
    $stmt->execute([
        ':keyword' => "%{$keyword}%"
    ]);
} else {
    $stmt->execute();
}

$daftarBuku = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku - Perpustakaan</title>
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
                <h1>Katalog Buku</h1>
                <p>Temukan buku yang ingin Anda baca dan pinjam.</p>
            </div>
        </header>

        <!-- Daftar Buku -->
        <section class="table-section">

            <div class="table-header">
                <h2>Daftar Koleksi Buku</h2>
            </div>

            <!-- Pencarian Buku -->
            <form method="GET" action="" class="search-form">
                <input
                    type="text"
                    name="keyword"
                    placeholder="Cari judul atau penulis buku..."
                    value="<?php echo htmlspecialchars($keyword); ?>"
                >

                <button type="submit">Cari Buku</button>
            </form>

            <div class="book-grid">

                <?php if (count($daftarBuku) > 0): ?>

                    <?php foreach ($daftarBuku as $buku): ?>

                        <div class="book-card">

                            <div class="book-cover">
                                <span>BUKU</span>
                            </div>

                            <div class="book-info">

                                <h3>
                                    <?php echo htmlspecialchars($buku['judul']); ?>
                                </h3>

                                <p>
                                    Penulis:
                                    <?php echo htmlspecialchars($buku['penulis']); ?>
                                </p>

                                <p>
                                    Kategori:
                                    <?php echo htmlspecialchars($buku['nama_kategori'] ?? 'Belum ada kategori'); ?>
                                </p>

                                <p>
                                    Tahun:
                                    <?php echo htmlspecialchars($buku['tahun_terbit'] ?? '-'); ?>
                                </p>

                                <p>
                                    Stok:
                                    <?php echo (int) $buku['stok']; ?>
                                </p>

                                <?php if ((int) $buku['stok'] > 0): ?>

                                    <span class="status status-disetujui">
                                        Tersedia
                                    </span>

                                <?php else: ?>

                                    <span class="status status-ditolak">
                                        Stok Habis
                                    </span>

                                <?php endif; ?>

                                <a
                                    href="detail_buku.php?id=<?php echo (int) $buku['id']; ?>"
                                    class="btn-detail"
                                >
                                    Lihat Detail
                                </a>

                            </div>

                        </div>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>
                        Buku tidak ditemukan.
                    </p>

                <?php endif; ?>

            </div>

        </section>

    </main>

</div>

</body>
</html>
