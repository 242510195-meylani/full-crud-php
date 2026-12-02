<?php
session_start();

// Cek status login
if (!isset($_SESSION['login'])) {
    echo "<script>
            alert('Login dulu!');
            document.location.href = 'login.php';
          </script>";
    exit;
}

// Cek hak akses: Hanya Admin dan Operator Mahasiswa yang boleh mengubah data mahasiswa
if ($_SESSION["level"] != 'Admin' && $_SESSION["level"] != 'Operator Mahasiswa') {
    echo "<script>
            alert('Perhatian anda tidak punya hak akses');
            document.location.href = 'mahasiswa.php';
          </script>";
    exit;
}

$title = 'Ubah Mahasiswa';

include 'layout/header.php';

// mengambil id_mahasiswa dari url
$id_mahasiswa = (int)$_GET['id_mahasiswa'];

$mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];

// Cek apakah tombol ubah ditekan
if (isset($_POST['ubah'])) {
    $id_mhs  = mysqli_real_escape_string($db, $_POST['id_mahasiswa']);
    $nama    = mysqli_real_escape_string($db, $_POST['nama']);
    $prodi   = mysqli_real_escape_string($db, $_POST['prodi']);
    $jk      = mysqli_real_escape_string($db, $_POST['jk']);
    $telepon = mysqli_real_escape_string($db, $_POST['telepon']);
    $alamat  = mysqli_real_escape_string($db, $_POST['alamat']); // Ditambahkan

    // Query update data mahasiswa
    $query = "UPDATE mahasiswa SET nama = '$nama', prodi = '$prodi', jk = '$jk', telepon = '$telepon', alamat = '$alamat' WHERE id_mahasiswa = $id_mhs";
    $ubah = mysqli_query($db, $query);

    if ($ubah) {
        echo "<script>
                alert('Data Mahasiswa Berhasil Diubah');
                document.location.href = 'mahasiswa.php';
              </script>";
    } else {
        echo "<script>
                alert('Data Mahasiswa Gagal Diubah');
                document.location.href = 'mahasiswa.php';
              </script>";
    }
}
?>

<div class="container mt-5">
    <h1>Ubah Mahasiswa</h1>
    <hr>
    <form action="" method="post">

        <input type="hidden" name="id_mahasiswa" value="<?= $mahasiswa['id_mahasiswa']; ?>">

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Mahasiswa</label>
            <input type="text" class="form-control" id="nama" name="nama" value="<?= $mahasiswa['nama']; ?>" placeholder="Nama Mahasiswa..." required>
        </div>

        <div class="mb-3">
            <label for="prodi" class="form-label">Program Studi</label>
            <select name="prodi" id="prodi" class="form-control" required>
                <?php $prodi = $mahasiswa['prodi']; ?>
                <option value="Teknik Informatika" <?= ($prodi == 'Teknik Informatika') ? 'selected' : null ?>>Teknik Informatika</option>
                <option value="Sistem Informasi" <?= ($prodi == 'Sistem Informasi') ? 'selected' : null ?>>Sistem Informasi</option>
                <option value="Teknik Elektro" <?= ($prodi == 'Teknik Elektro') ? 'selected' : null ?>>Teknik Elektro</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="jk" class="form-label">Jenis Kelamin</label>
            <select name="jk" id="jk" class="form-control" required>
                <?php $jk = $mahasiswa['jk']; ?>
                <option value="Laki-laki" <?= ($jk == 'Laki-laki') ? 'selected' : null ?>>Laki-laki</option>
                <option value="Perempuan" <?= ($jk == 'Perempuan') ? 'selected' : null ?>>Perempuan</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="telepon" class="form-label">Telepon</label>
            <input type="number" class="form-control" id="telepon" name="telepon" value="<?= $mahasiswa['telepon']; ?>" placeholder="Nomor Telepon..." required>
        </div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control" rows="3" required><?= $mahasiswa['alamat']; ?></textarea>
        </div>

        <button type="submit" name="ubah" class="btn btn-primary" style="float: right;">Ubah</button>
    </form>
</div>

<script src="https://cdn.ckeditor.com/4.19.0/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('alamat');
</script>

<?php include 'layout/footer.php'; ?>