<?php
session_start();
require_once 'db.php';

/* ===============================
   AMBIL DATA JADWAL & STATISTIK
================================ */
$query_jadwal = $pdo->prepare("
    SELECT jp.id, d.nama AS nama_dokter, p.nama_poli, jp.hari, jp.jam_mulai, jp.jam_selesai
    FROM jadwal_periksa jp
    JOIN dokter d ON jp.id_dokter = d.id
    JOIN poli p ON d.id_poli = p.id
    WHERE jp.statues = '1'
    ORDER BY jp.hari, jp.jam_mulai
");
$query_jadwal->execute();
$jadwal_list = $query_jadwal->fetchAll(PDO::FETCH_ASSOC);

$jadwal_per_hari = $pdo->query("
    SELECT hari, COUNT(*) jumlah 
    FROM jadwal_periksa 
    WHERE statues='1'
    GROUP BY hari
    ORDER BY FIELD(hari,'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')
")->fetchAll(PDO::FETCH_ASSOC);

$dokter_per_poli = $pdo->query("
    SELECT p.nama_poli, COUNT(d.id) jumlah_dokter
    FROM poli p LEFT JOIN dokter d ON p.id=d.id_poli
    GROUP BY p.id
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Pasien</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
.detail{display:none;}
</style>
</head>

<body>

<!-- ===== SIDEBAR PASIEN ===== -->
<div class="sidebar">
    <h4><i class="fas fa-user"></i> Pasien</h4>

    <a href="dashbordPasien.php" class="active">
        <i class="fas fa-home me-2"></i>Dashboard
    </a>
    <a href="daftarPoli.php">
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

<h2 class="text-center mb-3">
    Selamat Datang, <?= htmlspecialchars($_SESSION['nama']) ?>!
</h2>
<p class="text-center">Informasi jadwal dokter dan statistik poliklinik</p>

<!-- ===== INFO KESEHATAN ===== -->
<div class="row mt-4">
    <h4>Informasi Kesehatan</h4>

    <div class="col-md-4">
        <div class="card p-3" onclick="toggleDetail('d1')">
            <h5>Tips Hidup Sehat</h5>
            <p>Makan bergizi & olahraga rutin</p>
            <div id="d1" class="detail">Tidur cukup, kelola stres, minum air putih.</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3" onclick="toggleDetail('d2')">
            <h5>Pencegahan Penyakit</h5>
            <p>Jaga kebersihan diri</p>
            <div id="d2" class="detail">Cuci tangan, pakai masker, cek kesehatan.</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3" onclick="toggleDetail('d3')">
            <h5>Vaksinasi</h5>
            <p>Perkuat sistem imun</p>
            <div id="d3" class="detail">Cegah penyakit menular sejak dini.</div>
        </div>
    </div>
</div>

<!-- ===== JADWAL ===== -->
<div class="row mt-5">
<h4>Jadwal Dokter Tersedia</h4>

<?php if($jadwal_list): ?>
<div class="table-responsive">
<table class="table table-striped table-hover">
<thead class="table-dark">
<tr>
    <th>Dokter</th>
    <th>Poli</th>
    <th>Hari</th>
    <th>Jam</th>
</tr>
</thead>
<tbody>
<?php foreach($jadwal_list as $j): ?>
<tr>
    <td><?= htmlspecialchars($j['nama_dokter']) ?></td>
    <td><?= htmlspecialchars($j['nama_poli']) ?></td>
    <td><?= htmlspecialchars($j['hari']) ?></td>
    <td><?= $j['jam_mulai']." - ".$j['jam_selesai'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php else: ?>
<div class="alert alert-warning">Tidak ada jadwal tersedia.</div>
<?php endif; ?>
</div>

<!-- ===== CHART ===== -->
<div class="row mt-5">
    <div class="col-md-6">
        <canvas id="jadwalChart"></canvas>
    </div>
    <div class="col-md-6">
        <canvas id="poliChart"></canvas>
    </div>
</div>

</div>

<script>
function toggleDetail(id){ document.getElementById(id).classList.toggle('d-none'); }

// Chart Jadwal
new Chart(document.getElementById('jadwalChart'),{
    type:'bar',
    data:{
        labels:<?= json_encode(array_column($jadwal_per_hari,'hari')) ?>,
        datasets:[{label:'Jumlah Jadwal',data:<?= json_encode(array_column($jadwal_per_hari,'jumlah')) ?>}]
    }
});

// Chart Poli
new Chart(document.getElementById('poliChart'),{
    type:'pie',
    data:{
        labels:<?= json_encode(array_column($dokter_per_poli,'nama_poli')) ?>,
        datasets:[{data:<?= json_encode(array_column($dokter_per_poli,'jumlah_dokter')) ?>}]
    }
});
</script>

</body>
</html>
