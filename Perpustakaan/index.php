<?php

require_once "models/Pengembalian.php";

$pengembalian = new Pengembalian(
    1,
    1,
    "2026-12-16",
    5000,
    "Buku dikembalikan terlambat."
);

echo $pengembalian->tampilkanInfo();

echo "<br><br>";

echo $pengembalian->prosesPengembalian();

echo "<br>";

echo "Total denda: Rp" .
     number_format($pengembalian->getTotalDenda(), 0, ',', '.');