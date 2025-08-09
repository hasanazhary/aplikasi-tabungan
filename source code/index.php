<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'koneksi.php';

$bulan_ini = date('Y-m');

$query_bulan_ini = mysqli_query($koneksi, "
    SELECT * FROM tabungan 
    WHERE kategori = 'tabungan' 
    AND DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'
");

$query_total = mysqli_query($koneksi, "
    SELECT SUM(jumlah) AS total 
    FROM tabungan 
    WHERE kategori = 'tabungan'
");

$query_bonus = mysqli_query($koneksi, "
    SELECT SUM(jumlah) AS total_bonus 
    FROM tabungan 
    WHERE kategori = 'bonus'
");

$total_semua = 0;
if ($row_total = mysqli_fetch_assoc($query_total)) {
    $total_semua = $row_total['total'];
}

$total_bonus = 0;
if ($row_bonus = mysqli_fetch_assoc($query_bonus)) {
    $total_bonus = $row_bonus['total_bonus'];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Tabungan</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
            color: #ffffff;
            margin: 0;
            padding: 0;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 220px;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.05);
            padding: 30px 20px;
            box-shadow: 4px 0 12px rgba(0, 0, 0, 0.3);
        }

        .sidebar h3 {
            margin-top: 0;
            font-size: 18px;
            margin-bottom: 20px;
            color: #00e676;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li {
            margin-bottom: 15px;
        }

        .sidebar ul li a {
            color: #ffffff;
            text-decoration: none;
            font-weight: bold;
            transition: 0.2s;
        }

        .sidebar ul li a:hover {
            color: #00e676;
        }

        .container {
            margin-left: 260px;
            padding: 30px;
            margin-top: 40px;
        }

        h2, h3 {
            text-align: center;
            margin-bottom: 20px;
        }

        h3 {
            font-size: 20px;
            color: #00e676;
        }

        .totals {
            margin-top: 30px;
            text-align: center;
        }

        .totals p {
            background-color: rgba(255, 255, 255, 0.07);
            margin: 10px auto;
            padding: 10px 20px;
            border-radius: 10px;
            width: fit-content;
            color: #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        }

        canvas {
            max-width: 100%;
            height: auto !important;
        }

        @media screen and (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
                box-shadow: none;
                padding: 20px;
            }

            .container {
                margin-left: 0;
                padding: 20px;
            }

            .totals p {
                width: 100%;
                max-width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="sidebar">
    <h3>📁 Menu</h3>
    <ul>
        <li><a href="index.php">🏠 Dashboard</a></li>
        <li><a href="riwayat.php">📜 Riwayat Tabungan</a></li>
        <li><a href="nabung.php">➕ Ayo Nabung</a></li>
    </ul>
</div>

<div class="container">
    <h2>📊 Dashboard Tabungan</h2>

    <canvas id="tabunganChart" width="400" height="200"></canvas>

    <div class="totals">
        <p>💰 <strong>Total Tabungan:</strong> Rp <?= number_format($total_semua, 0, ',', '.') ?></p>
        <p>🎁 <strong>Total Bonus:</strong> Rp <?= number_format($total_bonus, 0, ',', '.') ?></p>
    </div>
</div>

<script>
    const ctx = document.getElementById('tabunganChart').getContext('2d');
    const tabunganChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Total Tabungan'],
            datasets: [{
                label: 'Jumlah Tabungan',
                data: [<?= $total_semua ?>],
                backgroundColor: '#00e676',
                borderRadius: 8,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                title: {
                    display: true,
                    text: 'Total Tabungan Keseluruhan',
                    color: '#ffffff',
                    font: {
                        size: 18
                    }
                }
            },
            scales: {
                x: {
                    ticks: { color: '#ffffff' },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: '#ffffff',
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    },
                    grid: { color: 'rgba(255,255,255,0.1)' }
                }
            }
        }
    });
</script>

</body>
</html>
