<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Singkat Tabungan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #ffffff;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #00e676;
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 10px;
            overflow: hidden;
            color: #fff;
        }

        th, td {
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            text-align: left;
        }

        th {
            background: #00c853;
        }

        tr:nth-child(even) {
            background-color: rgba(255, 255, 255, 0.05);
        }

        a.back {
            display: block;
            text-align: center;
            margin-top: 25px;
            text-decoration: none;
            color: #00e676;
            font-weight: bold;
        }

        a.back:hover {
            color: #00ff95;
        }

        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .btn-hapus {
            background: #ff5252;
            color: white;
        }

        .btn-edit {
            background: #ffc107;
            color: black;
            margin-left: 5px;
        }

        @media (max-width: 768px) {
            table, th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    <h2>📋 Riwayat Tabungan Singkat</h2>

    <table id="riwayatTable">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <!-- Data dari JS -->
        </tbody>
    </table>

    <a href="index.php" class="back">← Kembali ke Dashboard</a>

    <script>
        fetch('APIreadData.php')
            .then(response => response.json())
            .then(data => {
                console.log("✅ Data dari API:", data); // DEBUG
                const tbody = document.querySelector('#riwayatTable tbody');

                if (!Array.isArray(data) || data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="6" style="text-align:center">Belum ada data tabungan.</td></tr>`;
                    return;
                }

                data.forEach((item, index) => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${index + 1}</td>
                        <td>${item.nama}</td>
                        <td>Rp ${parseInt(item.jumlah).toLocaleString('id-ID')}</td>
                        <td>${item.keterangan}</td>
                        <td>${item.status}</td>
                        <td>
                            <button class="btn btn-hapus" onclick="hapusData(${item.id})">Hapus</button>
                            <button class="btn btn-edit" onclick="editData(${item.id})">Edit</button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
            })
            .catch(error => {
                alert('❌ Gagal mengambil data dari API.\n\n' + error);
                console.error('DETAIL ERROR:', error);
            });

        function hapusData(id) {
            if (confirm('Yakin ingin menghapus data ini?')) {
                fetch(`APIdeleteData.php?id=${id}`, { method: 'GET' })
                    .then(response => response.text())
                    .then(result => {
                        alert(result);
                        location.reload();
                    })
                    .catch(err => {
                        alert('Gagal menghapus data.');
                        console.error(err);
                    });
            }
        }

        function editData(id) {
            window.location.href = `edit.php?id=${id}`;
        }
    </script>

</body>
</html>
