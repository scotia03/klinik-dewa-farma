<?php
session_start();
include 'db.php';

$status_message = "";

/* ===============================
   PROSES TAMBAH POLI
================================ */
if (isset($_POST['tambah_poli'])) {
    $nama_poli = $_POST['nama_poli'];
    $keterangan = $_POST['keterangan'];

    try {
        $query = "INSERT INTO poli (nama_poli, keterangan)
                  VALUES ('$nama_poli', '$keterangan')";
        $pdo->exec($query);
        $status_message = "Data poli berhasil ditambahkan!";
    } catch (Exception $e) {
        $status_message = "Gagal menambahkan data poli: " . $e->getMessage();
    }
}

/* ===============================
   AMBIL DATA POLI
================================ */
$result_poli = $pdo->query("SELECT * FROM poli");
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Mengelola Poli</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<style>
body{
    background:#f8f9fa;
    display:flex;
    min-height:100vh;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:260px;
    background:linear-gradient(135deg,#71b7e6,#9b59b6);
    color:#fff;
    position:fixed;
    height:100vh;
    padding:20px;
}

.sidebar h4{
    text-align:center;
    margin-bottom:30px;
    font-weight:bold;
}

.sidebar a{
    color:#fff;
    text-decoration:none;
    display:block;
    padding:12px 15px;
    border-radius:6px;
    margin-bottom:8px;
}

.sidebar a:hover,
.sidebar a.active{
    background:rgba(255,255,255,0.2);
}

/* ===== CONTENT ===== */
.content{
    margin-left:260px;
    padding:30px;
    width:100%;
}

.card{
    border-radius:10px;
    box-shadow:0 4px 6px rgba(0,0,0,0.1);
}
</style>

<script>
window.onload = function(){
<?php if ($status_message): ?>
    alert("<?= addslashes($status_message) ?>");
<?php endif; ?>
}
</script>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <h4><i class="fas fa-hospital"></i> Poliklinik Sehat</h4>

    <a href="admin.php">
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
    <a href="mengelolaPoli.php" class="active">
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

<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Mengelola Poli</h4>
        </div>

        <div class="card-body">

            <!-- FORM TAMBAH POLI -->
            <h5>Tambah Poli Baru</h5>
            <form method="POST" class="mb-4">
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" name="nama_poli" class="form-control mb-3" placeholder="Nama Poli" required>
                    </div>
                    <div class="col-md-6">
                        <input type="text" name="keterangan" class="form-control mb-3" placeholder="Keterangan" required>
                        <button type="submit" name="tambah_poli" class="btn btn-success">
                            Tambah Poli
                        </button>
                    </div>
                </div>
            </form>

            <!-- TABEL DATA POLI -->
            <h5>Data Poli</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>No</th>
                            <th>Nama Poli</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if ($result_poli->rowCount() > 0): ?>
                        <?php $no=1; foreach ($result_poli as $row): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= htmlspecialchars($row['nama_poli']) ?></td>
                            <td><?= htmlspecialchars($row['keterangan']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="3" class="text-center">Belum ada data poli</td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

</div>

</body>
</html>
