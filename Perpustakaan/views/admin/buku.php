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

$dataForm = [
    'id' => '',
    'judul' => '',
    'penulis' => '',
    'penerbit' => '',
    'tahun_terbit' => '',
    'kategori_id' => '',
    'isbn' => '',
    'stok' => 0,
    'lokasi_rak' => '',
    'deskripsi' => ''
];

$stmtKategori = $db->query(
    "SELECT * FROM kategori ORDER BY nama_kategori ASC"
);
$daftarKategori = $stmtKategori->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $aksi = $_POST['aksi'] ?? '';

    try {

        if ($aksi === 'tambah' || $aksi === 'edit') {

            $judul = trim($_POST['judul'] ?? '');
            $penulis = trim($_POST['penulis'] ?? '');
            $penerbit = trim($_POST['penerbit'] ?? '');
            $tahun = $_POST['tahun_terbit'] ?? '';
            $kategoriId = (int) ($_POST['kategori_id'] ?? 0);
            $isbn = trim($_POST['isbn'] ?? '');
            $stok = $_POST['stok'] ?? '';
            $lokasiRak = trim($_POST['lokasi_rak'] ?? '');
            $deskripsi = trim($_POST['deskripsi'] ?? '');

            if (
                $judul === '' ||
                $penulis === '' ||
                $kategoriId <= 0 ||
                !is_numeric($stok) ||
                (int) $stok < 0 ||
                (string) (int) $stok !== (string) $stok
            ) {
                throw new Exception("Data buku tidak valid.");
            }

            $cekKategori = $db->prepare(
                "SELECT id FROM kategori WHERE id = :id"
            );
            $cekKategori->execute([':id' => $kategoriId]);

            if (!$cekKategori->fetch()) {
                throw new Exception("Kategori tidak ditemukan.");
            }

            $tahun = $tahun !== '' ? (int) $tahun : null;
            $penerbit = $penerbit !== '' ? $penerbit : null;
            $isbn = $isbn !== '' ? $isbn : null;
            $lokasiRak = $lokasiRak !== '' ? $lokasiRak : null;
            $deskripsi = $deskripsi !== '' ? $deskripsi : null;

            if ($aksi === 'tambah') {

                $sql = "INSERT INTO buku
                        (kategori_id, isbn, judul, penulis, penerbit,
                         tahun_terbit, stok, lokasi_rak, deskripsi)
                        VALUES
                        (:kategori_id, :isbn, :judul, :penulis, :penerbit,
                         :tahun, :stok, :lokasi_rak, :deskripsi)";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    ':kategori_id' => $kategoriId,
                    ':isbn' => $isbn,
                    ':judul' => $judul,
                    ':penulis' => $penulis,
                    ':penerbit' => $penerbit,
                    ':tahun' => $tahun,
                    ':stok' => (int) $stok,
                    ':lokasi_rak' => $lokasiRak,
                    ':deskripsi' => $deskripsi
                ]);

                $pesan = "Buku berhasil ditambahkan.";

            } else {

                $id = (int) ($_POST['id'] ?? 0);

                if ($id <= 0) {
                    throw new Exception("ID buku tidak valid.");
                }

                $sql = "UPDATE buku SET
                        kategori_id = :kategori_id,
                        isbn = :isbn,
                        judul = :judul,
                        penulis = :penulis,
                        penerbit = :penerbit,
                        tahun_terbit = :tahun,
                        stok = :stok,
                        lokasi_rak = :lokasi_rak,
                        deskripsi = :deskripsi
                        WHERE id = :id";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    ':kategori_id' => $kategoriId,
                    ':isbn' => $isbn,
                    ':judul' => $judul,
                    ':penulis' => $penulis,
                    ':penerbit' => $penerbit,
                    ':tahun' => $tahun,
                    ':stok' => (int) $stok,
                    ':lokasi_rak' => $lokasiRak,
                    ':deskripsi' => $deskripsi,
                    ':id' => $id
                ]);

                $pesan = "Data buku berhasil diperbarui.";
            }

            $dataForm = [
                'id' => '',
                'judul' => '',
                'penulis' => '',
                'penerbit' => '',
                'tahun_terbit' => '',
                'kategori_id' => '',
                'isbn' => '',
                'stok' => 0,
                'lokasi_rak' => '',
                'deskripsi' => ''
            ];

        } elseif ($aksi === 'hapus') {

            $id = (int) ($_POST['id'] ?? 0);

            if ($id <= 0) {
                throw new Exception("ID buku tidak valid.");
            }

            $stmt = $db->prepare(
                "DELETE FROM buku WHERE id = :id"
            );

            $stmt->execute([':id' => $id]);

            $pesan = "Buku berhasil dihapus.";

        }

    } catch (PDOException $e) {

        $pesan = "Terjadi kesalahan database. Periksa data atau hubungan buku dengan peminjaman.";

    } catch (Exception $e) {

        $pesan = $e->getMessage();
    }

    if ($pesan !== '' && isset($_POST['judul'])) {
        foreach ($dataForm as $key => $value) {
            if (isset($_POST[$key])) {
                $dataForm[$key] = $_POST[$key];
            }
        }
    }
}

if (isset($_GET['edit']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {

    $idEdit = (int) $_GET['edit'];

    $stmtEdit = $db->prepare(
        "SELECT * FROM buku WHERE id = :id"
    );

    $stmtEdit->execute([':id' => $idEdit]);

    $bukuEdit = $stmtEdit->fetch(PDO::FETCH_ASSOC);

    if ($bukuEdit) {
        $dataForm = $bukuEdit;
    } else {
        $pesan = "Data buku tidak ditemukan.";
    }
}

$sql = "SELECT
            b.*,
            k.nama_kategori
        FROM buku b
        LEFT JOIN kategori k ON b.kategori_id = k.id
        ORDER BY b.id DESC";

$stmtBuku = $db->query($sql);
$daftarBuku = $stmtBuku->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Perpustakaan</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>

<div class="admin-container">

    <aside class="sidebar">
        <h2>Perpustakaan</h2>
        <p class="sidebar-subtitle">Panel Admin</p>

        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="buku.php" class="active">Data Buku</a>
            <a href="kategori.php">Data Kategori</a>
            <a href="anggota.php">Data Anggota</a>
            <a href="peminjaman.php">Peminjaman</a>
            <a href="pengembalian.php">Pengembalian</a>
            <a href="denda.php">Data Denda</a>
        </nav>

        <a href="/index.php?aksi=logout" class="logout">Logout</a>
    </aside>

    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Data Buku</h1>
                <p>Kelola koleksi buku perpustakaan.</p>
            </div>
        </header>

        <?php if ($pesan !== ''): ?>
            <p class="alert">
                <?= htmlspecialchars($pesan); ?>
            </p>
        <?php endif; ?>

        <!-- Form Tambah dan Edit Buku -->
        <section class="table-section">

            <div class="table-header">
                <h2>
                    <?= $dataForm['id'] ? 'Edit Buku' : 'Tambah Buku'; ?>
                </h2>
            </div>

            <form method="POST">

                <input type="hidden"
                    name="aksi"
                    value="<?= $dataForm['id'] ? 'edit' : 'tambah'; ?>">

                <?php if ($dataForm['id']): ?>
                    <input type="hidden" name="id"
                        value="<?= (int) $dataForm['id']; ?>">
                <?php endif; ?>

                <label>Judul Buku</label>
                <input type="text" name="judul"
                    value="<?= htmlspecialchars($dataForm['judul'] ?? ''); ?>"
                    required>

                <label>Penulis</label>
                <input type="text" name="penulis"
                    value="<?= htmlspecialchars($dataForm['penulis'] ?? ''); ?>"
                    required>

                <label>Penerbit</label>
                <input type="text" name="penerbit"
                    value="<?= htmlspecialchars($dataForm['penerbit'] ?? ''); ?>">

                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit"
                    min="1901" max="2155"
                    value="<?= htmlspecialchars((string) ($dataForm['tahun_terbit'] ?? '')); ?>">

                <label>Kategori</label>
                <select name="kategori_id" required>
                    <option value="">-- Pilih Kategori --</option>

                    <?php foreach ($daftarKategori as $kategori): ?>
                        <option value="<?= (int) $kategori['id']; ?>"
                            <?= (string) $dataForm['kategori_id'] === (string) $kategori['id'] ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($kategori['nama_kategori']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label>ISBN</label>
                <input type="text" name="isbn"
                    value="<?= htmlspecialchars($dataForm['isbn'] ?? ''); ?>">

                <label>Stok</label>
                <input type="number" name="stok"
                    min="0"
                    value="<?= htmlspecialchars((string) ($dataForm['stok'] ?? 0)); ?>"
                    required>

                <label>Lokasi Rak</label>
                <input type="text" name="lokasi_rak"
                    value="<?= htmlspecialchars($dataForm['lokasi_rak'] ?? ''); ?>">

                <label>Deskripsi</label>
                <textarea name="deskripsi"><?= htmlspecialchars($dataForm['deskripsi'] ?? ''); ?></textarea>

                <button type="submit" class="btn-tambah">
                    <?= $dataForm['id'] ? 'Simpan Perubahan' : 'Tambah Buku'; ?>
                </button>

                <?php if ($dataForm['id']): ?>
                    <a href="buku.php">Batal Edit</a>
                <?php endif; ?>

            </form>

        </section>

        <!-- Daftar Buku -->
        <section class="table-section">

            <div class="table-header">
                <h2>Daftar Buku</h2>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($daftarBuku)): ?>

                        <tr>
                            <td colspan="8" style="text-align:center;">
                                Belum ada data buku.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($daftarBuku as $index => $buku): ?>

                            <tr>
                                <td><?= $index + 1; ?></td>

                                <td>
                                    <?= htmlspecialchars($buku['judul']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($buku['penulis']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($buku['penerbit'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars((string) ($buku['tahun_terbit'] ?? '-')); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($buku['nama_kategori'] ?? '-'); ?>
                                </td>

                                <td>
                                    <?= (int) $buku['stok']; ?>
                                </td>

                                <td>
                                    <a class="btn-edit"
                                        href="buku.php?edit=<?= (int) $buku['id']; ?>">
                                        Edit
                                    </a>

                                    <form method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus buku ini?');">

                                        <input type="hidden"
                                            name="aksi" value="hapus">

                                        <input type="hidden"
                                            name="id"
                                            value="<?= (int) $buku['id']; ?>">

                                        <button type="submit" class="btn-hapus">
                                            Hapus
                                        </button>

                                    </form>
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
<script src="/public/js/script.js"></script>
</body>
</html>
