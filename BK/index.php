<?php
require 'admin_sistem/db.php';

/* ===============================
   DATA JADWAL DOKTER AKTIF
================================ */
try {
    $stmt = $pdo->query("
        SELECT 
            d.nama AS nama_dokter,
            p.nama_poli,
            jp.hari,
            jp.jam_mulai,
            jp.jam_selesai
        FROM jadwal_periksa jp
        JOIN dokter d ON jp.id_dokter = d.id
        JOIN poli p ON d.id_poli = p.id
        WHERE jp.statues = 1
        ORDER BY jp.hari, jp.jam_mulai
        LIMIT 10
    ");
    $jadwal_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $jadwal_list = [];
}

/* ===============================
   STATISTIK JADWAL PER HARI
================================ */
$jadwal_per_hari = $pdo->query("
    SELECT hari, COUNT(*) AS jumlah
    FROM jadwal_periksa
    WHERE statues = 1
    GROUP BY hari
")->fetchAll(PDO::FETCH_ASSOC);

/* ===============================
   STATISTIK DOKTER PER POLI
================================ */
$dokter_per_poli = $pdo->query("
    SELECT p.nama_poli, COUNT(d.id) AS jumlah_dokter
    FROM dokter d
    JOIN poli p ON d.id_poli = p.id
    GROUP BY p.nama_poli
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Poliklinik</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{background:#f8f9fa;}
.navbar{background:linear-gradient(135deg,#71b7e6,#9b59b6);}
.card{
    border-radius:12px;
    box-shadow:0 4px 6px rgba(0,0,0,.1);
    cursor:pointer;
    transition:.3s;
}
.card:hover{transform:scale(1.03);}
.detail{display:none;}
</style>
</head>

<body>

<nav class="navbar navbar-dark">
<div class="container">
    <span class="navbar-brand fw-bold text-white">
        <i class="fas fa-hospital me-2"></i>Poliklinik Dewa Farma
    </span>
    <a href="loginAwal.php" class="text-white text-decoration-none">
        <i class="fas fa-sign-in-alt me-1"></i>Login
    </a>
</div>
</nav>

<div class="container mt-4">

<h3 class="text-center mb-3">Selamat Datang di Poliklinik Dewa Farma</h3>

<!-- INFO -->
<div class="row">
<div class="col-md-4">
<div class="card p-3" onclick="toggleDetail('a')">
<h5>Tips Hidup Sehat</h5>
<p>Makan bergizi & olahraga.</p>
<div id="a" class="detail">Tidur cukup dan minum air.</div>
</div>
</div>

<div class="col-md-4">
<div class="card p-3" onclick="toggleDetail('b')">
<h5>Pencegahan Penyakit</h5>
<p>Jaga kebersihan.</p>
<div id="b" class="detail">Cuci tangan & cek rutin.</div>
</div>
</div>

<div class="col-md-4">
<div class="card p-3" onclick="toggleDetail('c')">
<h5>Manfaat Vaksin</h5>
<p>Meningkatkan imun.</p>
<div id="c" class="detail">Cegah penyakit berat.</div>
</div>
</div>
</div>

<!-- JADWAL -->
<h4 class="mt-5">Jadwal Dokter</h4>

<?php if($jadwal_list): ?>
<table class="table table-striped mt-3">
<thead class="table-dark">
<tr>
<th>Dokter</th><th>Poli</th><th>Hari</th><th>Jam</th>
</tr>
</thead>
<tbody>
<?php foreach($jadwal_list as $j): ?>
<tr>
<td><?= htmlspecialchars($j['nama_dokter']) ?></td>
<td><?= htmlspecialchars($j['nama_poli']) ?></td>
<td><?= htmlspecialchars($j['hari']) ?></td>
<td><?= $j['jam_mulai'].' - '.$j['jam_selesai'] ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php else: ?>
<div class="alert alert-warning">Jadwal belum tersedia.</div>
<?php endif; ?>

<!-- CHART -->
<div class="row mt-5">
<div class="col-md-6"><canvas id="jadwalChart"></canvas></div>
<div class="col-md-6"><canvas id="poliChart"></canvas></div>
</div>

</div>

<script>
function toggleDetail(id){
    $('#' + id).slideToggle();
}

new Chart(jadwalChart,{
    type:'bar',
    data:{
        labels:<?= json_encode(array_column($jadwal_per_hari,'hari')) ?>,
        datasets:[{label:'Jumlah Jadwal',data:<?= json_encode(array_column($jadwal_per_hari,'jumlah')) ?>}]
    }
});

new Chart(poliChart,{
    type:'pie',
    data:{
        labels:<?= json_encode(array_column($dokter_per_poli,'nama_poli')) ?>,
        datasets:[{data:<?= json_encode(array_column($dokter_per_poli,'jumlah_dokter')) ?>}]
    }
});
</script>

</body>
</html>
