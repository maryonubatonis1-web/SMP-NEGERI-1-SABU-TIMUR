<?php
require_once 'config.php';

$global_password = '2026';
$hash = password_hash($global_password, PASSWORD_DEFAULT);

$conn->query("UPDATE users SET password = '$hash'");

echo "SEMUA PASSWORD BERHASIL DISET SAMA!<br>";
echo "Password global: <b>2026</b>";
