<?php
include 'config/app.php';
?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/dataTables.bootstrap5.min.css">
    <title><?= $title; ?></title>
</head>

<body>
    <div>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
            <div class="container">
                <!-- Brand / Judul di Kiri -->
                <a class="navbar-brand" href="index.php">CRUD PHP</a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <!-- Menu Navigasi & Tombol Keluar di Kiri -->
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        
                        <!-- Menu Barang -->
                        <?php if ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Operator Barang') : ?>
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Barang</a>
                        </li>
                        <?php endif; ?>

                        <!-- Menu Mahasiswa -->
                        <?php if ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Operator Mahasiswa') : ?>
                        <li class="nav-item">
                            <a class="nav-link" href="mahasiswa.php">Mahasiswa</a>
                        </li>
                        <?php endif; ?>

                        <!-- Menu Akun (Modal) - Khusus Admin -->
                        <?php if ($_SESSION['level'] == 'Admin') : ?>
                        <li class="nav-item">
                            <a class="nav-link" href="crud-modal.php">Modal</a>
                        </li>
                        <?php endif; ?>

                        <!-- Menu Keluar -->
                        <li class="nav-item">
                            <a class="nav-link" href="logout.php" onclick="return confirm('Yakin ingin keluar?');">Keluar</a>
                        </li>
                        
                    </ul>

                    <!-- Teks Level & Nama User di Kanan -->
                    <span class="navbar-text text-white">
                        <?= $_SESSION['level'] . ' - ' . $_SESSION['nama']; ?>
                    </span>
                </div>
            </div>
        </nav>
    </div>