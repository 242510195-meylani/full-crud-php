<?php
session_start();

if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login dulu!');
            document.location.href = 'login.php';
          </script>";
    exit;
}

include 'config/controller.php';

// Mengambil id_akun dari URL
$id_akun = (int)$_GET['id_akun'];

// Jalankan fungsi delete_akun
if (delete_akun($id_akun) > 0) {
    echo "<script>
            alert('Data Akun Berhasil Dihapus');
            document.location.href = 'crud-modal.php';
          </script>";
} else {
    echo "<script>
            alert('Data Akun Gagal Dihapus');
            document.location.href = 'crud-modal.php';
          </script>";
}