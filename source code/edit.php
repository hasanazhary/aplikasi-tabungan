<?php
include 'koneksi.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    echo "ID tidak ditemukan.";
    exit;
}

$query = mysqli_query($koneksi, "SELECT * FROM tabungan WHERE id = $id");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "Data tidak ditemukan.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Tabungan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #1c1c1c;
            color: #ffffff;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #00e676;
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            max-width: 500px;
            margin: auto;
            background: rgba(255, 255, 255, 0.05);
            padding: 25px;
            border-radius: 12px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border-radius: 8px;
            border: none;
            font-size: 1rem;
            background-color: rgba(255,255,255,0.15);
            color: #fff;
        }

        input:focus, select:focus, textarea:focus {
            outline: none;
            background-color: rgba(255,255,255,0.3);
        }

        button {
            width: 100%;
            padding: 12px;
            font-weight: 700;
            font-size: 1.1rem;
            color: #0f2027;
            background-color: #00e676;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #00c853;
        }

        a.back {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #00e676;
        }

        a.back:hover {
            color: #00ff95;
        }
    </style>
</head>
<body>

<h2>✏️ Edit Tabungan</h2>

<form action="APIeditData.php" method="POST">
    <input type="hidden" name="id" value="<?= $data['id'] ?>">

    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" required value="<?= htmlspecialchars($data['nama']) ?>">

    <label for="jumlah">Jumlah</label>
    <input type="number" id="jumlah" name="jumlah" min="1" required value="<?= $data['jumlah'] ?>">

    <label for="keterangan">Keterangan</label>
    <textarea id="keterangan" name="keterangan" rows="3"><?= htmlspecialchars($data['keterangan']) ?></textarea>

    <label for="status">Status</label>
    <select id="status" name="status" required>
        <option value="Lunas" <?= $data['status'] == 'Lunas' ? 'selected' : '' ?>>Lunas</option>
        <option value="Belum Lunas" <?= $data['status'] == 'Belum Lunas' ? 'selected' : '' ?>>Belum Lunas</option>
    </select>

    <button type="submit">💾 Simpan Perubahan</button>
</form>

<a href="riwayat.php" class="back"> Kembali ke Riwayat</a>

</body>
</html>
