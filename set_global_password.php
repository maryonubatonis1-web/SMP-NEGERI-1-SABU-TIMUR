<?php
require_once 'config.php';

$global_password = 'spenza2006';
$hash = password_hash($global_password, PASSWORD_DEFAULT);

$conn->query("UPDATE users SET password = '$hash'");

echo "SEMUA PASSWORD BERHASIL DISET SAMA!<br>";
echo "Password global: <b>spenza2006</b>";
