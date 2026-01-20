<?php
session_start();
require 'db.php';

// Cek login
if (!isset($_SESSION['nama'])) {
    echo "Anda harus login terlebih dahulu.";
    exit();
}

$nama_pengguna = $_SESSION['nama'];

function getRiwayatPemeriksaan($pdo, $nama_pengguna) {
    $sql = "SELECT 
                dp.tanggal AS tanggal_pendaftaran,
                p.nama,
                pr.tgl_periksa,
                pr.catatan,
                pr.biaya_periksa,
                dp.no_antrian,
                GROUP_CONCAT(o.nama_obat SEPARATOR ', ') AS obat
            FROM periksa pr
            JOIN daftar_poli dp ON pr.id_daftar_poli = dp.id
            JOIN pasien p ON dp.id_pasien = p.id
            LEFT JOIN detail_periksa dpr ON pr.id = dpr.id_periksa
            LEFT JOIN obat o ON dpr.id_obat = o.id
            WHERE p.nama = :nama
            GROUP BY pr.id
            ORDER BY pr.tgl_periksa DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['nama' => $nama_pengguna]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$riwayat_list = getRiwayatPemeriksaan($pdo, $nama_pengguna);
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

<!-- ===== SIDEBAR PASIEN ===== -->
<div class="sidebar">
    <h4><i class="fas fa-user"></i> Pasien</h4>

    <a href="dashbordPasien.php">
        <i class="fas fa-home me-2"></i>Dashboard
    </a>
    <a href="daftarPoli.php">
        <i class="fas fa-calendar-plus me-2"></i>Daftar Poli
    </a>
    <a href="riwayatPoli.php" class="active">
        <i class="fas fa-history me-2"></i>Riwayat Poli
    </a>

    <hr>
    <a href="logoutPasien.php">
        <i class="fas fa-sign-out-alt me-2"></i>Logout
    </a>
</div>

<!-- ===== CONTENT ===== -->
<div class="content">
    <div class="container-fluid">

    <h3 class="text-center mb-3">Riwayat Pemeriksaan</h3>
    <p class="text-center">Pasien: <strong><?= htmlspecialchars($nama_pengguna) ?></strong></p>

        <?php if(!empty($riwayat_list)): ?>
            <div class="table-responsive">
            <table class="table table-bordered table-striped text-center">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>Tanggal Daftar</th>
                    <th>Nama</th>
                    <th>No Antrian</th>
                    <th>Tanggal Periksa</th>
                    <th>Catatan</th>
                    <th>Obat</th>
                    <th>Biaya</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($riwayat_list as $i=>$r): ?>
                    <tr>
                        <td><?= $i+1 ?></td>
                        <td><?= htmlspecialchars($r['tanggal_pendaftaran']) ?></td>
                        <td><?= htmlspecialchars($r['nama']) ?></td>
                        <td><?= htmlspecialchars($r['no_antrian']) ?></td>
                        <td><?= htmlspecialchars($r['tgl_periksa']) ?></td>
                        <td><?= htmlspecialchars($r['catatan']) ?></td>
                        <td>
                            <?= $r['obat'] 
                                ? htmlspecialchars($r['obat']) 
                                : '<span class="text-muted">-</span>' ?>
                        </td>
                        <td>Rp<?= number_format($r['biaya_periksa'],0,',','.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            </table>
            </div>
            <?php else: ?>
                <div class="alert alert-warning text-center">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Belum ada riwayat pemeriksaan.
                </div>
        <?php endif; ?>

    </div>
</div>

</body>
</html>
