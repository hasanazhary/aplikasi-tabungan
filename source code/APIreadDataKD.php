<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT id, nama, jumlah, keterangan, status FROM tabungan ORDER BY id DESC");

if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        echo $row['id'] . "<br>";
        echo $row['nama'] . "<br>";
        echo $row['jumlah'] . "<br>";
        echo $row['keterangan'] . "<br>";
        echo $row['status'];
        echo "||";
    }
} else {
    echo "GAGAL QUERY!";
}
?>
