<?php
include 'koneksi.php';

// Ambil ID dari POST
$id = $_POST['id'];

// Cek koneksi
if (!$koneksi) {
    echo "Koneksi ke database gagal.";
    exit;
}

// Cek apakah data dengan ID tersebut ada
$cek_kode = mysqli_query($koneksi, "SELECT * FROM tabungan WHERE id = '$id'");
$cek = mysqli_num_rows($cek_kode);

if ($cek > 0) {
    $hapus = mysqli_query($koneksi, "DELETE FROM tabungan WHERE id = '$id'");
    echo "Data berhasil dihapus.";
} else {
    echo "Data tidak ditemukan.";
}
?>
