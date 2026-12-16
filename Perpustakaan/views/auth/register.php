
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Perpustakaan</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>

    <div class="login-container">
        <div class="login-card">

            <h1>Perpustakaan</h1>
            <p class="subtitle">Sistem Informasi Perpustakaan</p>

            <h2>Daftar Akun</h2>
            <p>Silakan isi formulir untuk membuat akun anggota.</p>

            <form action="/index.php?aksi=register" method="POST">

                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        placeholder="Masukkan nama lengkap"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimal 8 karakter"
                        minlength="8"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="konfirmasi_password">
                        Konfirmasi Password
                    </label>
                    <input
                        type="password"
                        id="konfirmasi_password"
                        name="konfirmasi_password"
                        placeholder="Ulangi password"
                        minlength="8"
                        required
                    >
                </div>

                <button type="submit">Daftar</button>

            </form>

            <p class="register-link">
                Sudah memiliki akun?
                <a href="login.php">Login sekarang</a>
            </p>

        </div>
    </div>
<script src="/public/js/script.js"></script>
</body>
</html>
