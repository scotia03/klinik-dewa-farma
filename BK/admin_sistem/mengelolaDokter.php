<?php
include 'db.php';

/* ===============================
   PROSES TAMBAH DOKTER
================================ */
if (isset($_POST['tambah_dokter'])) {
    $id = $_POST['id'];
    $nip = $_POST['nip'];
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $no_hp = $_POST['no_hp'];
    $password = $_POST['password'];
    $id_poli = $_POST['id_poli'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $query = "INSERT INTO dokter (id, nip, nama, alamat, no_hp, password, id_poli)
                  VALUES ('$id', '$nip', '$nama', '$alamat', '$no_hp', '$hashed_password', '$id_poli')";
        $pdo->exec($query);
        $message = "Dokter berhasil ditambahkan!";
    } catch (Exception $e) {
        $message = "Dokter gagal ditambahkan: " . $e->getMessage();
    }
}

/* ===============================
   QUERY DATA
================================ */
$query_dokter = "
    SELECT dokter.*, poli.nama_poli 
    FROM dokter 
    JOIN poli ON dokter.id_poli = poli.id
";
$result_dokter = $pdo->query($query_dokter);

$query_poli = "SELECT * FROM poli";
$result_poli = $pdo->query($query_poli);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Mengelola Dokter</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background: #f8f9fa;
            display: flex;
            min-height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            background: linear-gradient(135deg, #71b7e6, #9b59b6);
            color: #fff;
            position: fixed;
            height: 100vh;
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
            background: rgba(255,255,255,0.2);
        }

        /* ===== CONTENT ===== */
        .content {
            margin-left: 260px;
            padding: 30px;
            width: 100%;
        }

        .card {
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
    </style>

    <script>
        window.onload = function () {
            <?php if (isset($message)) { ?>
                alert("<?= $message ?>");
            <?php } ?>
        };
    </script>
</head>
<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <h4><i class="fas fa-hospital"></i> Poliklinik Sehat</h4>

    <a href="admin.php">
        <i class="fas fa-home me-2"></i>Beranda
    </a>
    <a href="mengelolaDokter.php" class="active">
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

    <hr>
    <a href="logoutAdmin.php">
        <i class="fas fa-sign-out-alt me-2"></i>Logout
    </a>
</div>

<!-- ===== CONTENT ===== -->
<div class="content">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Mengelola Dokter</h4>
        </div>
        <div class="card-body">

            <!-- FORM TAMBAH -->
            <h5>Tambah Dokter Baru</h5>
            <form method="POST" class="mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="id" class="form-control mb-3" placeholder="ID" required>
                        <input type="text" name="nip" class="form-control mb-3" placeholder="NIP" required>
                        <input type="text" name="nama" class="form-control mb-3" placeholder="Nama Dokter" required>
                        <input type="text" name="alamat" class="form-control mb-3" placeholder="Alamat" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="no_hp" class="form-control mb-3" placeholder="Nomor HP" required>
                        <input type="password" name="password" class="form-control mb-3" placeholder="Password" required>
                        <select name="id_poli" class="form-control mb-3" required>
                            <option value="">Pilih Poli</option>
                            <?php foreach ($result_poli as $row): ?>
                                <option value="<?= $row['id'] ?>">
                                    <?= htmlspecialchars($row['nama_poli']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <button type="submit" name="tambah_dokter" class="btn btn-success">
                            Tambah Dokter
                        </button>
                    </div>
                </div>
            </form>

            <!-- TABEL DATA -->
            <h5>Data Dokter</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>ID</th>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>No HP</th>
                            <th>Poli</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($result_dokter as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['id']) ?></td>
                                <td><?= htmlspecialchars($row['nip']) ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['alamat']) ?></td>
                                <td><?= htmlspecialchars($row['no_hp']) ?></td>
                                <td><?= htmlspecialchars($row['nama_poli']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

</body>
</html>
