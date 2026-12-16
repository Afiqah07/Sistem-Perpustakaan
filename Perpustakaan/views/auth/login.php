
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan</title>
    <link rel="stylesheet" href="/public/css/style.css">
</head>
<body>

    <div class="login-container">
        <div class="login-card">

            <h1>Perpustakaan</h1>
            <p class="subtitle">Sistem Informasi Perpustakaan</p>

            <h2>Login</h2>
            <p>Silakan masuk ke akun Anda.</p>

            <form action="/index.php?aksi=login" method="POST">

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
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <button type="submit">Masuk</button>

            </form>

            <p class="register-link">
                Belum memiliki akun?
                <a href="/index.php?aksi=register">Daftar sekarang</a>
            </p>

        </div>
    </div>
<script src="/public/js/script.js"></script>
</body>
</html>
