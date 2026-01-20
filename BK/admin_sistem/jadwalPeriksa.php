<?php
require_once 'db.php';

// Inisialisasi variabel
$error = '';
$schedules = [];
$nama_dokter = '';

// Proses pencarian jika formulir dikirimkan
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $nama_dokter = trim($_POST['nama_dokter']);
    
    if (!empty($nama_dokter)) {
        try {
            // Ambil ID dokter berdasarkan nama
            $stmt = $pdo->prepare("SELECT id FROM dokter WHERE nama LIKE ?");
            $stmt->execute(['%' . $nama_dokter . '%']);
            $dokter = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($dokter) {
                $id_dokter = $dokter['id'];
                
                // Ambil jadwal dokter yang aktif
                $stmt = $pdo->prepare("SELECT * FROM jadwal_periksa WHERE id_dokter = ? AND statues = 1 ORDER BY hari, jam_mulai");
                $stmt->execute([$id_dokter]);
                $schedules = $stmt->fetchAll(PDO::FETCH_ASSOC);
            } else {
                $error = "Dokter tidak ditemukan.";
            }
        } catch (PDOException $e) {
            $error = "Terjadi kesalahan: " . $e->getMessage();
        }
    } else {
        $error = "Silakan masukkan nama dokter.";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pencarian Jadwal Dokter</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body {
            background: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        .navbar {
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
        }
        .search-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .search-btn {
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            border: none;
        }
        .search-btn:hover {
            opacity: 0.9;
        }
        .card {
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }
        footer {
            margin-top: auto;
            background:rgb(3, 3, 3);
            color: white;
            padding: 15px 0;
            text-align: center;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand text-white" href="../index.php">Poliklinik Sehat</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-white" href="informasiKesehatan.php">Informasi Kesehatan</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="jadwalPeriksa.php">Jadwal Dokter</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="#kontak">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="../loginAwal.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container mt-5">
        <h2 class="text-center mb-4">Cari Jadwal Dokter</h2>
        <div class="search-container mx-auto" style="max-width: 600px;">
            <form method="POST" class="d-flex">
                <input type="text" name="nama_dokter" class="form-control me-2" placeholder="Masukkan nama dokter" required>
                <button type="submit" name="search" class="btn btn-primary search-btn">Cari</button>
            </form>
        </div>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger mt-3 text-center"> <?= $error; ?> </div>
        <?php endif; ?>

        <?php if (!empty($schedules)): ?>
            <table class="table table-bordered mt-4 text-center">
                <thead class="table-dark">
                    <tr>
                        <th>Hari</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($schedules as $schedule): ?>
                        <tr>
                            <td><?= htmlspecialchars($schedule['hari']); ?></td>
                            <td><?= htmlspecialchars($schedule['jam_mulai']); ?></td>
                            <td><?= htmlspecialchars($schedule['jam_selesai']); ?></td>
                            <td><span class="badge bg-success">Aktif</span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="alert alert-warning mt-3 text-center">Tidak ada jadwal.</div>
        <?php endif; ?>
    </div>

    <footer class="text-center py-3 bg-dark text-white" id="kontak">
        <p>Hubungi kami: poliklinik@example.com | 0812-3456-7890</p>
    </footer>
</body>
</html>
