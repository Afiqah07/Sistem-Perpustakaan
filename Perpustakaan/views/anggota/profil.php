
<?php

// Data profil sementara sebelum database tersedia
$anggota = [
    "nama" => "Afiqah Nur Syafitri",
    "nim" => "60200125087",
    "email" => "afiqah@gmail.com",
    "programStudi" => "Teknik Informatika",
    "fakultas" => "Sains dan Teknologi",
    "angkatan" => "2025",
    "domisili" => "Gowa"
];

// Pesan sementara jika formulir dikirim
$pesan = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nama = trim($_POST["nama"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $domisili = trim($_POST["domisili"] ?? "");

    if ($nama === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $pesan = "Nama atau format email tidak valid.";
    } else {
        $anggota["nama"] = $nama;
        $anggota["email"] = $email;
        $anggota["domisili"] = $domisili;

        $pesan = "Perubahan profil berhasil ditampilkan.";
    }
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Perpustakaan</title>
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
            <a href="notifikasi.php">Notifikasi</a>
            <a href="profil.php" class="active">Profil Saya</a>
        </nav>

        <a href="/views/auth/login.php" class="logout">Logout</a>
    </aside>

    <!-- Konten Utama -->
    <main class="main-content">

        <header class="dashboard-header">
            <div>
                <h1>Profil Saya</h1>
                <p>Lihat dan perbarui informasi akun anggota Anda.</p>
            </div>
        </header>

        <?php if ($pesan !== ""): ?>
            <div class="profile-message">
                <?php echo htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <!-- Informasi Profil -->
        <section class="profile-section">

            <div class="profile-header">
                <div class="profile-avatar">
                    <?php echo strtoupper(substr($anggota["nama"], 0, 1)); ?>
                </div>

                <div>
                    <h2><?php echo htmlspecialchars($anggota["nama"]); ?></h2>
                    <p>Anggota Perpustakaan</p>
                </div>
            </div>

            <div class="profile-information">

                <h3>Informasi Akun</h3>

                <div class="profile-grid">

                    <div class="profile-item">
                        <label>Nama Lengkap</label>
                        <p><?php echo htmlspecialchars($anggota["nama"]); ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Nomor Induk Mahasiswa</label>
                        <p><?php echo htmlspecialchars($anggota["nim"]); ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Email</label>
                        <p><?php echo htmlspecialchars($anggota["email"]); ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Program Studi</label>
                        <p><?php echo htmlspecialchars($anggota["programStudi"]); ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Fakultas</label>
                        <p><?php echo htmlspecialchars($anggota["fakultas"]); ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Angkatan</label>
                        <p><?php echo htmlspecialchars($anggota["angkatan"]); ?></p>
                    </div>

                    <div class="profile-item">
                        <label>Domisili</label>
                        <p><?php echo htmlspecialchars($anggota["domisili"]); ?></p>
                    </div>

                </div>

            </div>

        </section>

        <!-- Form Edit Profil -->
        <section class="table-section">

            <div class="table-header">
                <h2>Ubah Informasi Profil</h2>
            </div>

            <form method="POST" action="" class="profile-form">

                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="<?php echo htmlspecialchars($anggota["nama"]); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?php echo htmlspecialchars($anggota["email"]); ?>"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="domisili">Domisili</label>
                    <input
                        type="text"
                        id="domisili"
                        name="domisili"
                        value="<?php echo htmlspecialchars($anggota["domisili"]); ?>"
                    >
                </div>

                <p class="form-note">
                    NIM dan program studi tidak dapat diubah melalui formulir ini.
                </p>

                <button type="submit">Simpan Perubahan</button>

            </form>

        </section>

    </main>

</div>

</body>
</html>
