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

// Mengambil id_mahasiswa dari URL
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

// Jalankan fungsi delete_mahasiswa
if (delete_mahasiswa($id_mahasiswa) > 0) {
    echo "<script>
            alert('Data Mahasiswa Berhasil Dihapus');
            document.location.href = 'mahasiswa.php';
          </script>";
} else {
    echo "<script>
            alert('Data Mahasiswa Gagal Dihapus');
            document.location.href = 'mahasiswa.php';
          </script>";
}