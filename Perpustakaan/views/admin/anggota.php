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
    'nama' => '',
    'email' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $aksi = $_POST['aksi'] ?? '';

    try {

        if ($aksi === 'tambah' || $aksi === 'edit') {

            $nama = trim($_POST['nama'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($nama === '' || $email === '') {
                throw new Exception("Nama dan email wajib diisi.");
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception("Format email tidak valid.");
            }

            if ($aksi === 'tambah') {

                if (strlen($password) < 8) {
                    throw new Exception("Password minimal 8 karakter.");
                }

                $passwordHash = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $sql = "INSERT INTO users
                        (nama, email, password, role)
                        VALUES (:nama, :email, :password, 'anggota')";

                $stmt = $db->prepare($sql);

                $stmt->execute([
                    ':nama' => $nama,
                    ':email' => $email,
                    ':password' => $passwordHash
                ]);

                $pesan = "Anggota berhasil ditambahkan.";

            } else {

                $id = (int) ($_POST['id'] ?? 0);

                if ($id <= 0) {
                    throw new Exception("ID anggota tidak valid.");
                }

                if ($password !== '' && strlen($password) < 8) {
                    throw new Exception("Password baru minimal 8 karakter.");
                }

                // Memastikan akun yang diubah adalah Anggota
                $cekAnggota = $db->prepare(
                    "SELECT id FROM users
                     WHERE id = :id AND role = 'anggota'"
                );

                $cekAnggota->execute([':id' => $id]);

                if (!$cekAnggota->fetch()) {
                    throw new Exception("Data anggota tidak ditemukan.");
                }

                if ($password !== '') {

                    $passwordHash = password_hash(
                        $password,
                        PASSWORD_DEFAULT
                    );

                    $sql = "UPDATE users
                            SET nama = :nama,
                                email = :email,
                                password = :password
                            WHERE id = :id
                            AND role = 'anggota'";

                    $stmt = $db->prepare($sql);

                    $stmt->execute([
                        ':nama' => $nama,
                        ':email' => $email,
                        ':password' => $passwordHash,
                        ':id' => $id
                    ]);

                } else {

                    $sql = "UPDATE users
                            SET nama = :nama,
                                email = :email
                            WHERE id = :id
                            AND role = 'anggota'";

                    $stmt = $db->prepare($sql);

                    $stmt->execute([
                        ':nama' => $nama,
                        ':email' => $email,
                        ':id' => $id
                    ]);
                }

                $pesan = "Data anggota berhasil diperbarui.";
            }

            $dataForm = [
                'id' => '',
                'nama' => '',
                'email' => ''
            ];

        } elseif ($aksi === 'hapus') {

            $id = (int) ($_POST['id'] ?? 0);

            if ($id <= 0) {
                throw new Exception("ID anggota tidak valid.");
            }

            $stmt = $db->prepare(
                "DELETE FROM users
                 WHERE id = :id AND role = 'anggota'"
            );

            $stmt->execute([':id' => $id]);

            if ($stmt->rowCount() > 0) {
                $pesan = "Anggota berhasil dihapus.";
            } else {
                $pesan = "Anggota tidak ditemukan.";
            }
        }

    } catch (PDOException $e) {

        $pesan = "Terjadi kesalahan database. Email mungkin sudah digunakan atau anggota masih memiliki riwayat transaksi.";

    } catch (Exception $e) {

        $pesan = $e->getMessage();
    }

    if (
        $pesan !== '' &&
        isset($_POST['nama']) &&
        $aksi !== 'hapus'
    ) {
        $dataForm = [
            'id' => $_POST['id'] ?? '',
            'nama' => $_POST['nama'] ?? '',
            'email' => $_POST['email'] ?? ''
        ];
    }
}

if (isset($_GET['edit']) && $_SERVER['REQUEST_METHOD'] !== 'POST') {

    $idEdit = (int) $_GET['edit'];

    $stmtEdit = $db->prepare(
        "SELECT id, nama, email
         FROM users
         WHERE id = :id AND role = 'anggota'"
    );

    $stmtEdit->execute([':id' => $idEdit]);

    $anggotaEdit = $stmtEdit->fetch(PDO::FETCH_ASSOC);

    if ($anggotaEdit) {
        $dataForm = $anggotaEdit;
    } else {
        $pesan = "Data anggota tidak ditemukan.";
    }
}

$stmtAnggota = $db->query(
    "SELECT id, nama, email, created_at
     FROM users
     WHERE role = 'anggota'
     ORDER BY id DESC"
);

$daftarAnggota = $stmtAnggota->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - Perpustakaan</title>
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
            <a href="anggota.php" class="active">Data Anggota</a>
            <a href="peminjaman.php">Peminjaman</a>
            <a href="pengembalian.php">Pengembalian</a>
            <a href="denda.php">Data Denda</a>
        </nav>

        <a href="/index.php?aksi=logout" class="logout">Logout</a>
    </aside>

    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Data Anggota</h1>
                <p>Kelola informasi anggota perpustakaan.</p>
            </div>
        </header>

        <?php if ($pesan !== ''): ?>
            <p class="alert">
                <?= htmlspecialchars($pesan); ?>
            </p>
        <?php endif; ?>

        <!-- Form Tambah dan Edit Anggota -->
        <section class="table-section">

            <div class="table-header">
                <h2>
                    <?= $dataForm['id'] ? 'Edit Anggota' : 'Tambah Anggota'; ?>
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

                <label>Nama Anggota</label>
                <input type="text"
                    name="nama"
                    value="<?= htmlspecialchars($dataForm['nama'] ?? ''); ?>"
                    required>

                <label>Email</label>
                <input type="email"
                    name="email"
                    value="<?= htmlspecialchars($dataForm['email'] ?? ''); ?>"
                    required>

                <label>
                    Password
                    <?= $dataForm['id'] ? '(Kosongkan jika tidak diubah)' : ''; ?>
                </label>

                <input type="password"
                    name="password"
                    <?= $dataForm['id'] ? '' : 'required'; ?>
                    minlength="8"
                    placeholder="<?= $dataForm['id'] ? 'Password baru (opsional)' : 'Minimal 8 karakter'; ?>">

                <button type="submit" class="btn-tambah">
                    <?= $dataForm['id'] ? 'Simpan Perubahan' : 'Tambah Anggota'; ?>
                </button>

                <?php if ($dataForm['id']): ?>
                    <a href="anggota.php">Batal Edit</a>
                <?php endif; ?>

            </form>

        </section>

        <!-- Daftar Anggota -->
        <section class="table-section">

            <div class="table-header">
                <h2>Daftar Anggota</h2>
            </div>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Anggota</th>
                            <th>Email</th>
                            <th>Tanggal Registrasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($daftarAnggota)): ?>

                        <tr>
                            <td colspan="5" style="text-align:center;">
                                Belum ada data anggota.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($daftarAnggota as $index => $anggota): ?>

                            <tr>
                                <td><?= $index + 1; ?></td>

                                <td>
                                    <?= htmlspecialchars($anggota['nama']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($anggota['email']); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($anggota['created_at'] ?? '-'); ?>
                                </td>

                                <td>
                                    <a href="anggota.php?edit=<?= (int) $anggota['id']; ?>"
                                        class="btn-edit">
                                        Edit
                                    </a>

                                    <form method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus anggota ini?');">

                                        <input type="hidden"
                                            name="aksi"
                                            value="hapus">

                                        <input type="hidden"
                                            name="id"
                                            value="<?= (int) $anggota['id']; ?>">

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
