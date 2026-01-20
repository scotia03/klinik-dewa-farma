<?php
session_start();
require_once 'db.php';

/* ===============================
   INISIALISASI FORM
================================ */
$id_poli   = $_POST['id_poli']   ?? '';
$id_dokter = $_POST['id_dokter'] ?? '';
$id_jadwal = $_POST['id_jadwal'] ?? '';
$keluhan   = $_POST['keluhan']   ?? '';

/* ===============================
   DATA POLI
================================ */
$poli_list = $pdo->query("SELECT * FROM poli")->fetchAll(PDO::FETCH_ASSOC);

/* ===============================
   DATA DOKTER
================================ */
$dokter_list = [];
if ($id_poli) {
    $stmt = $pdo->prepare("SELECT * FROM dokter WHERE id_poli=:id");
    $stmt->execute(['id'=>$id_poli]);
    $dokter_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* ===============================
   DATA JADWAL
================================ */
$jadwal_list = [];
if ($id_dokter) {
    $stmt = $pdo->prepare("SELECT * FROM jadwal_periksa WHERE id_dokter=:id AND statues=1");
    $stmt->execute(['id'=>$id_dokter]);
    $jadwal_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* ===============================
   DETAIL PENDAFTARAN
================================ */
$detail_pendaftaran = null;
if (isset($_SESSION['id'])) {
    $stmt = $pdo->prepare("
        SELECT dp.no_antrian, p.nama_poli, d.nama nama_dokter,
               jp.hari, jp.jam_mulai, jp.jam_selesai, dp.tanggal tanggal_daftar
        FROM daftar_poli dp
        JOIN jadwal_periksa jp ON dp.id_jadwal = jp.id
        JOIN dokter d ON jp.id_dokter = d.id
        JOIN poli p ON d.id_poli = p.id
        WHERE dp.id_pasien=:id
        ORDER BY dp.tanggal DESC LIMIT 1
    ");
    $stmt->execute(['id'=>$_SESSION['id']]);
    $detail_pendaftaran = $stmt->fetch(PDO::FETCH_ASSOC);
}

/* ===============================
   SIMPAN PENDAFTARAN
================================ */
if ($_SERVER['REQUEST_METHOD']=='POST' && $id_poli && $id_dokter && $id_jadwal && $keluhan) {
    $no_antrian = rand(1000,9999);

    $stmt = $pdo->prepare("
        INSERT INTO daftar_poli (id_pasien,id_jadwal,keluhan,no_antrian,tanggal)
        VALUES (:pasien,:jadwal,:keluhan,:antrian,NOW())
    ");
    $stmt->execute([
        'pasien'=>$_SESSION['id'],
        'jadwal'=>$id_jadwal,
        'keluhan'=>$keluhan,
        'antrian'=>$no_antrian
    ]);

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pendaftaran Poli</title>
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
    border-radius:12px;
    box-shadow:0 4px 6px rgba(0,0,0,.1);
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
    <a href="daftarPoli.php" class="active">
        <i class="fas fa-calendar-plus me-2"></i>Daftar Poli
    </a>
    <a href="riwayatPoli.php">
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

<div class="row">
<!-- FORM -->
<div class="col-md-8">
<div class="card p-4">
<h4 class="mb-3 text-center">Form Pendaftaran Poli</h4>

<form method="POST">
<select name="id_poli" class="form-select mb-3" onchange="this.form.submit()" required>
<option value="">Pilih Poli</option>
<?php foreach($poli_list as $p): ?>
<option value="<?= $p['id'] ?>" <?= $p['id']==$id_poli?'selected':'' ?>>
<?= $p['nama_poli'] ?>
</option>
<?php endforeach; ?>
</select>

<?php if($id_poli): ?>
<select name="id_dokter" class="form-select mb-3" onchange="this.form.submit()" required>
<option value="">Pilih Dokter</option>
<?php foreach($dokter_list as $d): ?>
<option value="<?= $d['id'] ?>" <?= $d['id']==$id_dokter?'selected':'' ?>>
<?= $d['nama'] ?>
</option>
<?php endforeach; ?>
</select>
<?php endif; ?>

<?php if($id_dokter): ?>
<select name="id_jadwal" class="form-select mb-3" required>
<option value="">Pilih Jadwal</option>
<?php foreach($jadwal_list as $j): ?>
<option value="<?= $j['id'] ?>">
<?= $j['hari']." ".$j['jam_mulai']." - ".$j['jam_selesai'] ?>
</option>
<?php endforeach; ?>
</select>
<?php endif; ?>

<textarea name="keluhan" class="form-control mb-3" placeholder="Keluhan" required><?= $keluhan ?></textarea>

<button class="btn btn-success w-100">Daftar Sekarang</button>
</form>
</div>
</div>

<!-- DETAIL -->
<div class="col-md-4">
<div class="card p-3">
<h5>Detail Pendaftaran</h5>

<?php if($detail_pendaftaran): ?>
<p><strong>No Antrian:</strong> <?= $detail_pendaftaran['no_antrian'] ?></p>
<p><strong>Poli:</strong> <?= $detail_pendaftaran['nama_poli'] ?></p>
<p><strong>Dokter:</strong> <?= $detail_pendaftaran['nama_dokter'] ?></p>
<p><strong>Hari:</strong> <?= $detail_pendaftaran['hari'] ?></p>
<p><strong>Jam:</strong> <?= $detail_pendaftaran['jam_mulai']." - ".$detail_pendaftaran['jam_selesai'] ?></p>
<p><strong>Tanggal:</strong> <?= date('d-m-Y H:i',strtotime($detail_pendaftaran['tanggal_daftar'])) ?></p>
<button class="btn btn-outline-primary btn-sm" onclick="window.print()">Cetak</button>
<?php else: ?>
<p class="text-muted">Belum ada pendaftaran.</p>
<?php endif; ?>

</div>
</div>

</div>
</div>
</div>

</body>
</html>
