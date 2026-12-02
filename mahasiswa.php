<?php
session_start();

// Cek status login
if (!isset($_SESSION["login"])) {
    echo "<script>
            alert('login dulu dong');
            document.location.href = 'login.php';
          </script>";
    exit;
}

$title = "Daftar Mahasiswa";
include 'layout/header.php'; 

// Ambil data mahasiswa dari database
$data_mahasiswa = select("SELECT * FROM mahasiswa ORDER BY id_mahasiswa DESC"); 
?>

<div class="container mt-5">
    <h1>Data Mahasiswa</h1>
    <hr>
    
    <!-- Tombol Tambah & Download: Hanya Admin atau Operator Mahasiswa yang bisa melihat/menggunakan -->
    <?php if ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Operator Mahasiswa' || $_SESSION['level'] == 1 || $_SESSION['level'] == 3) : ?>

        <a href="tambah-mahasiswa.php" class="btn btn-primary mb-1"><i class="fas fa-plus-circle"></i> Tambah</a>
        
        <a href="download-excel-mahasiswa.php" class="btn btn-success mb-1"><i class="fas fa-file-excel"></i> Download Excel</a>

        <a href="download-pdf-mahasiswa.php" class="btn btn-danger mb-1"><i class="fas fa-file-pdf"></i> Download PDF</a>

    <?php endif; ?>

    <table class="table table-bordered table-striped" id="example">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Prodi</th>
                <th>Jenis Kelamin</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($data_mahasiswa as $mahasiswa) : ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= $mahasiswa['nama']; ?></td>
                <td><?= $mahasiswa['prodi']; ?></td>
                <td><?= $mahasiswa['jk']; ?></td>
                <td><?= $mahasiswa['telepon']; ?></td>
                <td width="30%" class="text-center">
                    
                    <!-- Tombol Detail (Bisa diakses semua level yang login) -->
                    <a href="detail-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-secondary btn-sm">
                        <i class="fas fa-eye"></i> Detail
                    </a>

                    <!-- Pengecekan Hak Akses Khusus Tombol Ubah & Hapus -->
                    <?php if ($_SESSION['level'] == 'Admin' || $_SESSION['level'] == 'Operator Mahasiswa' || $_SESSION['level'] == 1 || $_SESSION['level'] == 3) : ?>
                        <!-- Jika punya akses, arahkan ke halaman ubah/hapus -->
                        <a href="ubah-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-success btn-sm">
                            <i class="fas fa-edit"></i> Ubah
                        </a>
                        <a href="hapus-mahasiswa.php?id_mahasiswa=<?= $mahasiswa['id_mahasiswa']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    <?php else : ?>
                        <!-- Jika operator lain nekat klik, munculkan alert "tidak punya hak akses" -->
                        <button onclick="alert('Perhatian anda tidak punya hak akses untuk mengubah data ini!');" class="btn btn-success btn-sm">
                            <i class="fas fa-edit"></i> Ubah
                        </button>
                        <button onclick="alert('Perhatian anda tidak punya hak akses untuk menghapus data ini!');" class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    <?php endif; ?>

                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include 'layout/footer.php'; ?>