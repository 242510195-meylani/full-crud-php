<?php 
session_start();

if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login dulu!');
            document.location.href = 'login.php';
          </script>";
    exit;
}

$title = 'Tambah Mahasiswa';

include 'layout/header.php';

// Cek apakah tombol tambah sudah ditekan
if (isset($_POST['tambah'])) {
    if (create_mahasiswa($_POST) > 0) {
        echo "<script>
                alert('Data Mahasiswa Berhasil Ditambahkan');
                document.location.href = 'mahasiswa.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Mahasiswa Gagal Ditambahkan');
                document.location.href = 'mahasiswa.php';
              </script>";
    }
}
?>

<div class="container mt-5">
    <h1>Tambah Mahasiswa</h1>
    <hr>
    
    <!-- Tambahkan enctype agar form bisa mengupload file foto -->
    <form action="" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="nama" class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Mahasiswa..." required>
        </div>

        <!-- Program Studi dan Jenis Kelamin berdampingan -->
        <div class="row mb-3">
            <div class="col-md-6">
                <label for="prodi" class="form-label">Program Studi</label>
                <select name="prodi" id="prodi" class="form-control" required>
                    <option value="">-- Pilih Program Studi --</option>
                    <option value="Teknik Informatika">Teknik Informatika</option>
                    <option value="Sistem Informasi">Sistem Informasi</option>
                    <option value="Teknik Elektro">Teknik Elektro</option>
                </select>
            </div>

            <div class="col-md-6">
                <label for="jk" class="form-label">Jenis Kelamin</label>
                <select name="jk" id="jk" class="form-control" required>
                    <option value="">-- Pilih Jenis Kelamin --</option>
                    <option value="Laki-Laki">Laki-Laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>
            <input type="number" class="form-control" id="telepon" name="telepon" placeholder="Nomor Telepon..." required>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" placeholder="Email..." required>
        </div>

        <div class="mb-3">
            <label for="foto" class="form-label">Foto</label>
            <input type="file" class="form-control" id="foto" name="foto" required>
        </div>

        <a href="mahasiswa.php" class="btn btn-secondary">Kembali</a>
        <button type="submit" name="tambah" class="btn btn-primary" style="float: right;">Tambah</button>
    </form>
</div>

<!-- Script CDN CKEditor Versi Full -->
<script src="https://cdn.ckeditor.com/4.19.0/full/ckeditor.js?v=2"></script>
<script>
    CKEDITOR.replace('alamat');
</script>

<!-- CSS untuk menyembunyikan peringatan versi tidak aman -->
<style>
    .cke_notification_warning {
        display: none !important;
    }
</style>

<?php include 'layout/footer.php'; ?>