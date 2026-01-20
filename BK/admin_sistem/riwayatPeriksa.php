<?php
session_start();
require 'db.php';

/* ===============================
   AMBIL ID DOKTER DARI SESSION
================================ */
$id_dokter = null;
if (isset($_SESSION['nip'])) {
    $stmt = $pdo->prepare("SELECT id FROM dokter WHERE nip = :nip");
    $stmt->execute([':nip' => $_SESSION['nip']]);
    $dokter = $stmt->fetch(PDO::FETCH_ASSOC);
    $id_dokter = $dokter ? $dokter['id'] : null;
}

/* ===============================
   FUNGSI RIWAYAT PEMERIKSAAN
================================ */
function getRiwayatPemeriksaan($pdo, $id_dokter) {
    $sql = "SELECT 
                dp.tanggal AS tanggal_pendaftaran,
                p.nama AS nama_pasien,
                pr.tgl_periksa,
                pr.catatan,
                pr.biaya_periksa,
                GROUP_CONCAT(o.nama_obat SEPARATOR ', ') AS obat
            FROM periksa pr
            JOIN daftar_poli dp ON pr.id_daftar_poli = dp.id
            JOIN jadwal_periksa jp ON dp.id_jadwal = jp.id
            JOIN pasien p ON dp.id_pasien = p.id
            LEFT JOIN detail_periksa dpr ON pr.id = dpr.id_periksa
            LEFT JOIN obat o ON dpr.id_obat = o.id
            WHERE jp.id_dokter = :id_dokter
            GROUP BY pr.id
            ORDER BY pr.tgl_periksa DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_dokter' => $id_dokter]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}


$riwayatPemeriksaan = getRiwayatPemeriksaan($pdo, $id_dokter);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Pemeriksaan</title>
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

.sidebar a.active,
.sidebar a:hover{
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
</head>

<body>

<!-- ===== SIDEBAR DOKTER ===== -->
<div class="sidebar">
    <h4><i class="fas fa-hospital"></i> Poliklinik Sehat</h4>

    <a href="dashbordDokter.php">
        <i class="fas fa-home me-2"></i>Dashboard
    </a>
    <a href="catatan_kesehatan.php">
        <i class="fas fa-stethoscope me-2"></i>Periksa Pasien
    </a>
    <a href="riwayatPeriksa.php" class="active">
        <i class="fas fa-history me-2"></i>Riwayat Pemeriksaan
    </a>

    <hr>
    <a href="logout.php">
        <i class="fas fa-sign-out-alt me-2"></i>Logout
    </a>
</div>

<!-- ===== CONTENT ===== -->
<div class="content">

<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0">Riwayat Pemeriksaan</h4>
        </div>
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-striped text-center">
                    <thead class="table-primary">
                        <tr>
                            <th>Tanggal Pendaftaran</th>
                            <th>Nama Pasien</th>
                            <th>Tanggal Periksa</th>
                            <th>Catatan</th>
                            <th>Obat</th>
                            <th>Biaya</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php if (!empty($riwayatPemeriksaan)): ?>
                        <?php foreach ($riwayatPemeriksaan as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['tanggal_pendaftaran']) ?></td>
                            <td><?= htmlspecialchars($row['nama_pasien']) ?></td>
                            <td><?= htmlspecialchars($row['tgl_periksa']) ?></td>
                            <td><?= htmlspecialchars($row['catatan']) ?></td>
                            <td>
                                <?= $row['obat'] 
                                    ? htmlspecialchars($row['obat']) 
                                    : '<span class="text-muted">-</span>' ?>
                            </td>
                            <td>Rp<?= number_format($row['biaya_periksa'],0,',','.') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center">
                                Belum ada riwayat pemeriksaan
                            </td>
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
