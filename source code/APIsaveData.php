<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama       = $_POST['nama'] ?? '';
    $jumlah     = $_POST['jumlah'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';
    $status     = $_POST['status'] ?? '';
    $tanggal    = date('Y-m-d');

    if ($nama && is_numeric($jumlah) && $status) {
        $jumlah = (float)$jumlah;

        $stmt = mysqli_prepare($koneksi, "
            INSERT INTO tabungan (nama, jumlah, keterangan, status, tanggal)
            VALUES (?, ?, ?, ?, ?)
        ");
        mysqli_stmt_bind_param($stmt, "sdsss", $nama, $jumlah, $keterangan, $status, $tanggal);
        $exec = mysqli_stmt_execute($stmt);

        if ($exec) {
            header("Location: riwayat.php");
        } else {
            echo "Gagal menyimpan data.";
        }
        mysqli_stmt_close($stmt);
    } else {
        echo "Data tidak lengkap atau format salah.";
    }
} else {
    echo "Akses tidak diizinkan.";
}
?>
