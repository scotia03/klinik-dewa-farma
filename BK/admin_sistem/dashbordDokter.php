<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Dokter</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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

/* ===== BOX ===== */
.box-container{
    display:flex;
    justify-content:space-around;
    flex-wrap:wrap;
    margin-bottom:40px;
}

.box{
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 4px 6px rgba(0,0,0,0.1);
    width:200px;
    text-align:center;
    margin:10px;
    cursor:pointer;
    transition:transform .3s;
}

.box:hover{
    transform:scale(1.05);
}

.box h3{
    font-size:2em;
    color:#007BFF;
}

.chart-container{
    width:80%;
    margin:auto;
}
</style>
</head>

<body>

<!-- ===== SIDEBAR ===== -->
<div class="sidebar">
    <h4><i class="fas fa-hospital"></i> Poliklinik Sehat</h4>

    <a href="dashbordDokter.php" class="active">
        <i class="fas fa-home me-2"></i>Dashboard
    </a>
    <a href="catatan_kesehatan.php">
        <i class="fas fa-stethoscope me-2"></i>Periksa Pasien
    </a>
    <a href="riwayatPeriksa.php">
        <i class="fas fa-history me-2"></i>Riwayat Pasien
    </a>

    <hr>
    <a href="logout.php">
        <i class="fas fa-sign-out-alt me-2"></i>Logout
    </a>
</div>

<!-- ===== CONTENT ===== -->
<div class="content">

    <div class="box-container">
        <div class="box" onclick="showDetails('Total Pasien: 50 pasien telah terdaftar.')">
            <h3>50</h3>
            <p>Total Pasien</p>
        </div>
        <div class="box" onclick="showDetails('Total Obat: 100 jenis obat tersedia.')">
            <h3>100</h3>
            <p>Total Obat</p>
        </div>
    </div>

    <div class="chart-container">
        <canvas id="dataChart"></canvas>
    </div>

</div>

<script>
function showDetails(message){
    alert(message);
}

const data = {
    labels: ['Pasien','Obat'],
    datasets: [{
        label: 'Jumlah Data',
        data: [50,100],
        backgroundColor: ['#007BFF','#28A745']
    }]
};

new Chart(document.getElementById('dataChart'), {
    type: 'bar',
    data: data,
    options: {
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

</body>
</html>
