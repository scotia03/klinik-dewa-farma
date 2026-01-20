<?php
// Mengimpor koneksi database PDO
require_once 'db.php';

// Variabel untuk menampilkan pesan
$error = '';
$success = '';

// Mengecek jika form telah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Mendapatkan data dari form
    $nama = isset($_POST['nama']) ? $_POST['nama'] : '';
    $password = isset($_POST['password']) ? password_hash($_POST['password'], PASSWORD_DEFAULT) : '';
    $id_poli = isset($_POST['id_poli']) ? $_POST['id_poli'] : null;
    $no_hp = isset($_POST['no_hp']) ? $_POST['no_hp'] : '';
    $alamat = isset($_POST['alamat']) ? $_POST['alamat'] : '';
    

    // Validasi input
    if (empty($nama) || empty($password) || empty($id_poli) || empty($no_hp) || empty($alamat)) {
        $error = 'Semua kolom harus diisi.';
    } else {
        try {
            // Menggunakan prepared statement untuk menghindari SQL injection
            $stmt = $pdo->prepare("UPDATE dokter SET nama = ?, password = ?, id_poli = ?, no_hp = ?, alamat = ? WHERE nama = ?");
            $stmt->execute([$nama, $password, $id_poli, $no_hp, $alamat, $nama]);

            $success = "Data berhasil diperbaharui!";
        } catch (PDOException $e) {
            $error = "Gagal memperbaharui data. Error: " . $e->getMessage();
        }
    }
}

// Mendapatkan daftar poli dari tabel poli
try {
    $stmt = $pdo->query("SELECT * FROM poli");
    $polies = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Gagal mengambil data poli. Error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Profil Dokter</title>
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
        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        h1 {
            text-align: center;
            color: #007BFF;
            margin-bottom: 30px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        form label {
            font-size: 1rem;
            font-weight: bold;
        }

        form input, form select {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        form input:focus, form select:focus {
            border-color: #007BFF;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
            outline: none;
        }

        form button {
            padding: 12px;
            background: #007BFF;
            color: white;
            border: none;
            border-radius: 30px;
            font-size: 1rem;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        form button:hover {
            background: #0056b3;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            text-align: center;
        }

        .alert.error {
            background: #f8d7da;
            color: #721c24;
        }

        .alert.success {
            background: #d4edda;
            color: #155724;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand text-white" href="dashbordDokter.php">Poliklinik Sehat</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link text-white" href="updateDokter.php">Perbarui Data Dokter</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="catatan_kesehatan.php">Periksa Pasien</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="riwayatPeriksa.php">Riwayat Pasien</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="logout.php">Log Out</a></li>
                </ul>
            </div>
        </div>
    </nav>

<div class="form-container">
    <h1>Update Profil Dokter</h1>

    <!-- Pesan Error atau Sukses -->
    <?php if (!empty($error)): ?>
        <div class="alert error">
            <?= $error; ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
        <div class="alert success">
            <?= $success; ?>
        </div>
    <?php endif; ?>

    <!-- Formulir Pembaruan Profil -->
        <form method="POST" action="">
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Dokter:</label>
                <input type="text" class="form-control" id="nama" name="nama" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password Baru:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="mb-3">
                <label for="id_poli" class="form-label">Poli:</label>
                <select name="id_poli" id="id_poli" class="form-control" required>
                    <option value="">Pilih Poli</option>
                    <?php foreach ($polies as $poli): ?>
                        <option value="<?= $poli['id']; ?>"> <?= htmlspecialchars($poli['nama_poli']); ?> </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label for="no_hp" class="form-label">No. Telepon:</label>
                <input type="text" class="form-control" id="no_hp" name="no_hp" required>
            </div>
            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat:</label>
                <textarea class="form-control" id="alamat" name="alamat" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
        </form>
</div>

</body>
</html>
