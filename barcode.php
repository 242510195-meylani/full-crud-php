<?php
// File: barcode.php (Native GD Barcode / Text Generator)
$text = isset($_GET['text']) ? $_GET['text'] : '0';
$size = isset($_GET['size']) ? (int)$_GET['size'] : 50;

// Membuat canvas gambar dengan lebar 200 dan tinggi dinamis
$width = max(150, strlen($text) * 12 + 40);
$image = imagecreate($width, $size);

// Warna dasar (Putih) dan warna teks/garis (Hitam)
$white = imagecolorallocate($image, 255, 255, 255);
$black = imagecolorallocate($image, 0, 0, 0);

// Mengisi latar belakang putih
imagefilledrectangle($image, 0, 0, $width, $size, $white);

// Menggambar simulasi garis-garis barcode sederhana berdasarkan string angka
$start_x = 15;
for ($i = 0; $i < strlen($text); $i++) {
    $char = $text[$i];
    // Membuat ketebalan garis beda-beda tipis tiap digit angka
    $bar_width = ((int)$char % 2 == 0) ? 4 : 2; 
    imagefilledrectangle($image, $start_x, 8, $start_x + $bar_width, $size - 18, $black);
    $start_x += $bar_width + 4;
}

// Menuliskan teks angka di bagian bawah barcode
imagestring($image, 4, 15, $size - 16, $text, $black);

// Output sebagai gambar PNG
header('Content-Type: image/png');
imagepng($image);
imagedestroy($image);
?>