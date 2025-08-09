<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $hapus = mysqli_query($koneksi, "DELETE FROM tabungan WHERE id = $id");

    if ($hapus) {
        echo "Data berhasil dihapus.";
    } else {
        echo "Gagal menghapus data.";
    }
} else {
    echo "ID tidak ditemukan.";
}
?>
