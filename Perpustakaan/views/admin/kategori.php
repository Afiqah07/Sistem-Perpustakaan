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
    'nama_kategori' => '',
    'deskripsi' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $aksi = $_POST['aksi'] ?? '';

    try {

        if ($aksi === 'tambah' || $aksi === 'edit') {

            $namaKategori = trim($_POST['nama_kategori'] ?? '');
            $deskripsi = trim($_POST['deskripsi'] ?? '');

            if ($namaKategori === '') {
                throw new Exception("Nama kategori wajib diisi.");
            }

            $deskripsi = $deskripsi !== '' ? $deskripsi : null;

            if ($aksi === 'tambah') {

                $sql = "INSERT INTO kategori
                        (nama_kategori, deskripsi)
                        VALUES (:nama, :deskripsi)";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    ':nama' => $namaKategori,
                    ':deskripsi' => $deskripsi
                ]);

                $pesan = "Kategori berhasil ditambahkan.";

            } else {

                $id = (int) ($_POST['id'] ?? 0);

                if ($id <= 0) {
                    throw new Exception("ID kategori tidak valid.");
                }

                $sql = "UPDATE kategori
                        SET nama_kategori = :nama,
                            deskripsi = :deskripsi
                        WHERE id = :id";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    ':nama' => $namaKategori,
                    ':deskripsi' => $deskripsi,
                    ':id' => $id
                ]);

                $pesan = "Kategori berhasil diperbarui.";
            }

            $dataForm = [
                'id' => '',
                'nama_kategori' => '',
                'deskripsi' => ''
            ];

        } elseif ($aksi === 'hapus') {

            $id = (int) ($_POST['id'] ?? 0);

            if ($id <= 0) {
                throw new Exception("ID kategori tidak valid.");
            }

            $stmt = $db->prepare(
                "DELETE FROM kategori WHERE id = :id"
            );

            $stmt->execute([':id' => $id]);

            $pesan = "Kategori berhasil dihapus.";
        }

    } catch (PDOException $e) {

        $pesan = "Kategori tidak dapat diproses. Pastikan nama kategori tidak duplikat dan kategori tidak sedang digunakan oleh buku.";

    } catch (Exception $e) {

        $pesan = $e->getMessage();
    }

    if (
        $pesan !== '' &&
        isset($_POST['nama_kategori']) &&
        $aksi !== 'hapus'
    ) {
        $dataForm = [
            'id' => $_POST['id'] ?? '',
            'nama_kategori' => $_POST['nama_kategori'] ?? '',
            'deskripsi' => $_POST['deskripsi'] ?? ''
        ];
    }
}

if (isset($_GET['edit']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {

    $idEdit = (int) $_GET['edit'];

    $stmtEdit = $db->prepare(
        "SELECT * FROM kategori WHERE id = :id"
    );

    $stmtEdit->execute([':id' => $idEdit]);

    $kategoriEdit = $stmtEdit->fetch(PDO::FETCH_ASSOC);

    if ($kategoriEdit) {
        $dataForm = $kategoriEdit;
    } else {
        $pesan = "Kategori tidak ditemukan.";
    }
}

$stmtKategori = $db->query(
    "SELECT * FROM kategori ORDER BY id DESC"
);

$daftarKategori = $stmtKategori->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori - Perpustakaan</title>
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
            <a href="kategori.php" class="active">Data Kategori</a>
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
                <h1>Data Kategori</h1>
                <p>Kelola kategori koleksi buku perpustakaan.</p>
            </div>
        </header>

        <?php if ($pesan !== ''): ?>
            <p class="alert">
                <?= htmlspecialchars($pesan); ?>
            </p>
        <?php endif; ?>

        <!-- Form Tambah dan Edit Kategori -->
        <section class="table-section">

            <div class="table-header">
                <h2>
                    <?= $dataForm['id'] ? 'Edit Kategori' : 'Tambah Kategori'; ?>
                </h2>
            </div>

            <form method="POST">

                <input type="hidden"
                    name="aksi"
                    value="<?= $dataForm['id'] ? 'edit' : 'tambah'; ?>">

                <?php if ($dataForm['id']): ?>
                    <input type="hidden"
                        name="id"
                        value="<?= (int) $dataForm['id']; ?>">
                <?php endif; ?>

                <label>Nama Kategori</label>
                <input type="text"
                    name="nama_kategori"
                    value="<?= htmlspecialchars($dataForm['nama_kategori'] ?? ''); ?>"
                    placeholder="Masukkan nama kategori"
                    required>

                <label>Deskripsi</label>
                <textarea name="deskripsi"
                    placeholder="Masukkan deskripsi kategori"><?= htmlspecialchars($dataForm['deskripsi'] ?? ''); ?></textarea>

                <button type="submit" class="btn-tambah">
                    <?= $dataForm['id'] ? 'Simpan Perubahan' : 'Tambah Kategori'; ?>
                </button>

                <?php if ($dataForm['id']): ?>
                    <a href="kategori.php">Batal Edit</a>
                <?php endif; ?>

            </form>

        </section>

        <!-- Daftar Kategori -->
        <section class="table-section">

            <div class="table-header">
                <h2>Daftar Kategori</h2>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Kategori</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($daftarKategori)): ?>

                        <tr>
                            <td colspan="4" style="text-align:center;">
                                Belum ada data kategori.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($daftarKategori as $index => $kategori): ?>

                            <tr>
                                <td><?= $index + 1; ?></td>

                                <td>
                                    <?= htmlspecialchars($kategori['nama_kategori']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($kategori['deskripsi'] ?? '-'); ?>
                                </td>

                                <td>
                                    <a href="kategori.php?edit=<?= (int) $kategori['id']; ?>"
                                        class="btn-edit">
                                        Edit
                                    </a>

                                    <form method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">

                                        <input type="hidden"
                                            name="aksi"
                                            value="hapus">

                                        <input type="hidden"
                                            name="id"
                                            value="<?= (int) $kategori['id']; ?>">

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
