<?php

include 'database.php';

//fungsi menampilkan (read)
function select($query)
{
    global $db;

    $result = mysqli_query($db, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

// ==========================================
// FUNGSI-FUNGSI UNTUK MODUL BARANG
// ==========================================

// fungsi menambahkan data barang
function create_barang($post) 
{
    global $db;

    $nama   = strip_tags($post['nama']);
    $jumlah = strip_tags($post['jumlah']);
    $harga  = strip_tags($post['harga']);
    $barcode = rand(100000, 999999);

    // query tambah data
    $query = "INSERT INTO barang VALUES(null, '$nama', '$jumlah', '$harga', '$barcode', CURRENT_TIMESTAMP())";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi mengubah data barang (update)
function update_barang($post)
{
    global $db;

    $id_barang = $post['id_barang'];
    $nama = $post['nama'];
    $jumlah = $post['jumlah'];
    $harga = $post['harga'];

    //query ubah data
    $query = "UPDATE barang SET nama = '$nama', jumlah = '$jumlah', harga = '$harga' WHERE id_barang = $id_barang";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi menghapus data barang
function delete_barang($id_barang)
{
    global $db; 

    $query = "DELETE FROM barang WHERE id_barang = $id_barang";
    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

//fungsi menambahkan mahasiswa (create mahasiswa)
function create_mahasiswa($post)
{
    global $db;

    $nama    = $post['nama']; 
    $prodi   = htmlspecialchars($post['prodi']);
    $jk      = htmlspecialchars($post['jk']);
    $telepon = htmlspecialchars($post['telepon']);
    $alamat  = strip_tags($post['alamat']); // Ditambahkan
    $email   = htmlspecialchars($post['email']);
    
    // Upload foto
    $foto = upload_file();
    if (!$foto) {
        return false;
    }

    //query tambah data mahasiswa disesuaikan urutan kolom tabelnya
    $query = "INSERT INTO mahasiswa VALUES(null, '$nama', '$prodi', '$jk', '$telepon', '$alamat', '$email', '$foto')";

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}


//fungsi upload file foto
function upload_file()
{
    $namaFile = $_FILES['foto']['name'];
    $ukuranFile = $_FILES['foto']['size'];
    $error = $_FILES['foto']['error'];
    $tmpName = $_FILES['foto']['tmp_name'];

    // cek apakah tidak ada foto yang diupload
    if ($error === 4) {
        echo "<script>
                alert('Pilih foto terlebih dahulu!');
              </script>";
        return false;
    }

    // cek apakah yang diupload adalah foto/gambar
    $ekstensiValid = ['jpg', 'jpeg', 'png'];
    $ekstensiFile = explode('.', $namaFile);
    $ekstensiFile = strtolower(end($ekstensiFile));

    if (!in_array($ekstensiFile, $ekstensiValid)) {
        echo "<script>
                alert('Yang anda upload bukan file gambar (jpg/jpeg/png)!');
              </script>";
        return false;
    }

    // cek jika ukuran file terlalu besar (maksimal 2MB)
    if ($ukuranFile > 2048000) {
        echo "<script>
                alert('Ukuran gambar terlalu besar (Maksimal 2MB)!');
              </script>";
        return false;
    }

    $namaFileBaru = uniqid();
    $namaFileBaru .= '.';
    $namaFileBaru .= $ekstensiFile;

    move_uploaded_file($tmpName, 'assets/img/' . $namaFileBaru);

    return $namaFileBaru;
}

//fungsi menghapus data mahasiswa
function delete_mahasiswa($id_mahasiswa)
{
    global $db;

    // Ambil foto lama untuk dihapus dari folder assets/img/
    $mahasiswa = select("SELECT * FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa")[0];
    if (file_exists("assets/img/" . $mahasiswa['foto'])) {
        unlink("assets/img/" . $mahasiswa['foto']);
    }

    $query = "DELETE FROM mahasiswa WHERE id_mahasiswa = $id_mahasiswa";
    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// ==========================================
// FUNGSI-FUNGSI UNTUK MODUL AKUN
// ==========================================
// Jika tombol tambah ditekan
function create_akun($post)
{
    global $db;

    $nama     = htmlspecialchars($post['nama']);
    $username = htmlspecialchars($post['username']);
    $email    = htmlspecialchars($post['email']);
    $password = htmlspecialchars($post['password']);
    $level    = htmlspecialchars($post['level']);

    // Enkripsi password menggunakan password_hash
    $password_terenkripsi = password_hash($password, PASSWORD_DEFAULT);

    // Query insert ke database
    $query = "INSERT INTO akun VALUES(null, '$nama', '$username', '$email', '$password_terenkripsi', '$level')";
    
    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}

// Fungsi ubah akun
function update_akun($post)
{
    global $db;

    $id_akun  = $post['id_akun'];
    $nama     = strip_tags($post['nama']);
    $username = strip_tags($post['username']);
    $email    = strip_tags($post['email']);
    $level    = strip_tags($post['level']);

    // Cek apakah password diisi atau dikosongkan
    if (empty($post['password'])) {
        $query = "UPDATE akun SET nama = '$nama', username = '$username', email = '$email', level = '$level' WHERE id_akun = $id_akun";
    } else {
        $password = strip_tags($post['password']);
        // Enkripsi password baru
        $password = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE akun SET nama = '$nama', username = '$username', email = '$email', password = '$password', level = '$level' WHERE id_akun = $id_akun";
    }

    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}
//fungsi menghapus data akun
function delete_akun($id_akun)
{
    global $db;

    $query = "DELETE FROM akun WHERE id_akun = $id_akun";
    mysqli_query($db, $query);

    return mysqli_affected_rows($db);
}