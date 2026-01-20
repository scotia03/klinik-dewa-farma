<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infomasi kesehatan</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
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
        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            cursor: pointer;
        }
        .card:hover {
            transform: scale(1.03);
        }
        .content {
            flex: 1;
        }
        .detail {
            display: none;
            margin-top: 10px;
        }
        footer {
            margin-top: auto;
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
                    <li class="nav-item"><a class="nav-link text-white" href="informasikesehatan.php">Informasi Kesehatan</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="jadwalPeriksa.php">Jadwal Dokter</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="#kontak">Kontak</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="../loginAwal.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <div class="container mt-5">
        <h2 class="text-center mb-4">Informasi Kesehatan</h2>
        <div class="search-container mb-4">
            <input type="text" id="search" class="form-control" placeholder="Cari informasi kesehatan...">
        </div>
        <div class="row" id="articles">
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://via.placeholder.com/300" class="card-img-top" alt="Artikel">
                    <div class="card-body">
                        <h5 class="card-title">Tips Hidup Sehat</h5>
                        <p class="card-text">Menjaga kesehatan tubuh dengan pola makan seimbang.</p>
                        <a href="#" class="btn btn-primary">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="https://via.placeholder.com/300" class="card-img-top" alt="Artikel">
                    <div class="card-body">
                        <h5 class="card-title">Manfaat Olahraga</h5>
                        <p class="card-text">Olahraga rutin meningkatkan kesehatan jantung dan kebugaran.</p>
                        <a href="#" class="btn btn-primary">Baca Selengkapnya</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <footer class="text-center py-3 bg-dark text-white" id="kontak">
        <p>Hubungi kami: poliklinik@example.com | 0812-3456-7890</p>
    </footer>
    
    <script>
        function toggleDetail(id) {
            $('#' + id).slideToggle();
        }
    </script>
</body>
</html>
