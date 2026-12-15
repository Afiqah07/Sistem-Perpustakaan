<?php

$passwordBaru = "Afiqah29";

$hash = password_hash($passwordBaru, PASSWORD_DEFAULT);

echo $hash;