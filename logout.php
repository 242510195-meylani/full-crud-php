<?php
session_start();

// Hapus semua variabel session
$_SESSION = [];

// Hancurkan session yang aktif
session_unset();
session_destroy();

// Arahkan kembali ke halaman login
header("Location: login.php");
exit;
?>