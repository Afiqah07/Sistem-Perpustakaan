document.addEventListener("DOMContentLoaded", function () {

    // 1. Menampilkan dan menyembunyikan password
    const tombolPassword = document.querySelectorAll(".toggle-password");

    tombolPassword.forEach(function (tombol) {
        tombol.addEventListener("click", function () {
            const input = tombol.parentElement.querySelector("input");

            if (!input) return;

            if (input.type === "password") {
                input.type = "text";
                tombol.textContent = "Sembunyikan";
            } else {
                input.type = "password";
                tombol.textContent = "Tampilkan";
            }
        });
    });


    // 2. Konfirmasi penghapusan data
    const tombolHapus = document.querySelectorAll(".btn-hapus");

    tombolHapus.forEach(function (tombol) {
        tombol.addEventListener("click", function (event) {
            const konfirmasi = confirm(
                "Apakah kamu yakin ingin menghapus data ini?"
            );

            if (!konfirmasi) {
                event.preventDefault();
            }
        });
    });


    // 3. Konfirmasi logout
    const tombolLogout = document.querySelectorAll(".btn-logout");

    tombolLogout.forEach(function (tombol) {
        tombol.addEventListener("click", function (event) {
            const konfirmasi = confirm(
                "Apakah kamu yakin ingin logout?"
            );

            if (!konfirmasi) {
                event.preventDefault();
            }
        });
    });


    // 4. Menutup pesan notifikasi
    const tombolTutup = document.querySelectorAll(".btn-tutup");

    tombolTutup.forEach(function (tombol) {
        tombol.addEventListener("click", function () {
            const pesan = tombol.closest(".alert");

            if (pesan) {
                pesan.remove();
            }
        });
    });

});
