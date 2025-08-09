<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id         = $_POST['id'] ?? '';
    $nama       = $_POST['nama'] ?? '';
    $jumlah     = $_POST['jumlah'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';
    $status     = $_POST['status'] ?? '';

    if ($id && $nama && is_numeric($jumlah) && $status) {
        $jumlah = (float)$jumlah;

        $stmt = mysqli_prepare($koneksi, "
            UPDATE tabungan 
            SET nama = ?, jumlah = ?, keterangan = ?, status = ?
            WHERE id = ?
        ");
        mysqli_stmt_bind_param($stmt, "sdssi", $nama, $jumlah, $keterangan, $status, $id);
        $exec = mysqli_stmt_execute($stmt);

        if ($exec) {
            header("Location: riwayat.php");
        } else {
            echo "Gagal menyimpan perubahan.";
        }

        mysqli_stmt_close($stmt);
    } else {
        echo "Data tidak lengkap.";
    }
} else {
    echo "Akses tidak diizinkan.";
}
?>
