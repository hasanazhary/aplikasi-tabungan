<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Input Tabungan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #fff;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
        }

        h2 {
            color: #00e676;
            margin-bottom: 20px;
            text-align: center;
        }

        form {
            background: rgba(255, 255, 255, 0.07);
            padding: 25px;
            border-radius: 12px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.4);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
        }

        select, input[type="number"], input[type="text"], textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 18px;
            border-radius: 8px;
            border: none;
            font-size: 1rem;
            box-sizing: border-box;
            background-color: rgba(255,255,255,0.15);
            color: #fff;
            transition: background-color 0.3s;
        }

        select:focus, input[type="number"]:focus, input[type="text"]:focus, textarea:focus {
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

        .back-link {
            margin-top: 20px;
            display: block;
            text-align: center;
            color: #00e676;
            text-decoration: none;
            font-weight: bold;
            font-size: 1rem;
        }

        .back-link:hover {
            color: #00c853;
        }
    </style>
</head>
<body>
    <h2>📝 Input Tabungan Baru</h2>

    <form method="POST" action="APIsaveData.php">
        <label for="nama">Nama</label>
        <input type="text" id="nama" name="nama" required placeholder="Masukkan nama">

        <label for="jumlah">Jumlah (Rp)</label>
        <input type="number" id="jumlah" name="jumlah" min="1" required placeholder="Masukkan jumlah tabungan">

        <label for="keterangan">Keterangan</label>
        <textarea id="keterangan" name="keterangan" rows="3" placeholder="Optional..."></textarea>

        <label for="status">Status</label>
        <select id="status" name="status" required>
            <option value="" disabled selected>Pilih Status</option>
            <option value="Lunas">Lunas</option>
            <option value="Belum Lunas">Belum Lunas</option>
        </select>

        <button type="submit">Simpan Tabungan</button>
    </form>

    <a href="index.php" class="back-link">← Kembali ke Dashboard</a>
</body>
</html>
