<?php

require_once "models/Denda.php";

$denda = new Denda();

echo $denda->hitungDenda(3);

echo "<br><br>";

echo $denda->tampilkanInfo();