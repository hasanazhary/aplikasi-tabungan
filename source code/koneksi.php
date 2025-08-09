<?php
$servername = "localhost";
$username = "hasa_hasanazhary512@gmail.com";
$password = "hasanazhary5125758";
$dbname = "hasa_hasanazhary512";

$koneksi = mysqli_connect($servername, $username, $password, $dbname);

if (!$koneksi) {
    die("Connection Failed: " . mysqli_connect_error());
}
?>
