<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
            display: flex;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            color: #fff;
            padding: 20px;
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.2);
        }

        /* ===== CONTENT ===== */
        .content {
            margin-left: 260px;
            padding: 30px;
            width: 100%;
        }

        .box-container {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            margin-bottom: 40px;
        }

        .box {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            width: 200px;
            text-align: center;
            margin: 10px;
            transition: transform 0.3s;
            cursor: pointer;
        }

        .box:hover {
            transform: scale(1.05);
        }

        .box h3 {
            font-size: 2em;
            color: #007BFF;
        }

        .chart-container {
            width: 80%;
            margin: auto;
        }
    </style>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <h4><i class="fas fa-hospital"></i> Poliklinik Sehat</h4>

    <a href="admin.php" class="active">
        <i class="fas fa-home me-2"></i>Beranda
    </a>
    <a href="mengelolaDokter.php">
        <i class="fas fa-user-md me-2"></i>Mengelola Dokter
    </a>
    <a href="mengelolaJadwal.php">
        <i class="fas fa-calendar-alt me-2"></i>Mengelola Jadwal
    </a>
    <a href="mengelolaPasien.php">
        <i class="fas fa-user-injured me-2"></i>Mengelola Pasien
    </a>
    <a href="mengelolaPoli.php">
        <i class="fas fa-hospital me-2"></i>Mengelola Poli
    </a>
    <a href="mengelolaObat.php">
        <i class="fas fa-pills me-2"></i>Mengelola Obat
    </a>
    <hr class="text-white">
    <a href="logoutAdmin.php">
        <i class="fas fa-sign-out-alt me-2"></i>Logout
    </a>
</div>

<!-- ===== CONTENT ===== -->
<div class="content">
    <h1 class="text-center mb-4">Dashboard Admin</h1>

    <div class="box-container">
        <div class="box">
            <h3>10</h3>
            <p>Total Dokter</p>
        </div>
        <div class="box">
            <h3>50</h3>
            <p>Total Pasien</p>
        </div>
        <div class="box">
            <h3>5</h3>
            <p>Total Poli</p>
        </div>
        <div class="box">
            <h3>100</h3>
            <p>Total Obat</p>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="dataChart"></canvas>
    </div>
</div>

<script>
    const data = {
        labels: ['Dokter', 'Pasien', 'Poli', 'Obat'],
        datasets: [{
            label: 'Jumlah Data',
            data: [10, 50, 5, 100],
            backgroundColor: ['#007BFF', '#28A745', '#FFC107', '#DC3545']
        }]
    };

    new Chart(document.getElementById('dataChart'), {
        type: 'bar',
        data: data,
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

</body>
</html>
