<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poliklinik - Pilih Login</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            color: white;
            position: relative;
        }
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
            transition: transform 0.3s;
            height: 100%;
        }
        .card:hover {
            transform: scale(1.05);
        }
        .welcome-text {
            font-size: 1.2rem;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .equal-height {
            display: flex;
            align-items: stretch;
        }
        /* Tombol X */
        .close-btn {
            position: absolute;
            top: 15px;
            right: 15px;
            font-size: 24px;
            color: white;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .close-btn:hover {
            color: #ffcccc;
        }
    </style>
</head>
<body>
    <!-- Tombol X untuk kembali -->
    <a href="index.php" class="close-btn">&times;</a>

    <div class="container text-center">
        <h1 class="mb-3">Selamat Datang di Poliklinik</h1>
        <p class="welcome-text">Silakan pilih peran Anda untuk masuk ke sistem</p>
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card p-4 mb-3 bg-light text-dark">
                    <h3 class="mb-3">Login Pasien</h3>
                    <p>Lakukan pendaftaran dan melihat rekam medis.</p>
                    <a href="admin_sistem/loginPasien.php" class="btn btn-primary">Masuk sebagai Pasien</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-4 bg-light text-dark">
                    <h3 class="mb-3">Login Dokter</h3>
                    <p>Akses jadwal dan data pasien dengan mudah.</p>
                    <a href="admin_sistem/loginDokter.php" class="btn btn-success">Masuk sebagai Dokter</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
