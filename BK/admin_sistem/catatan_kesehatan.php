<?php
session_start();
require 'db.php';

/* ===============================
   CEK LOGIN DOKTER
================================ */
if (!isset($_SESSION['nip'])) {
    header('Location: loginDokter.php');
    exit;
}

/* ===============================
   FUNGSI DATABASE
================================ */
function getDaftarPasien($pdo, $id_dokter) {
    $sql = "SELECT dp.id AS id_daftar_poli, p.nama, dp.no_antrian, dp.keluhan, dp.tanggal
            FROM daftar_poli dp
            JOIN pasien p ON dp.id_pasien = p.id
            JOIN jadwal_periksa jp ON dp.id_jadwal = jp.id
            WHERE jp.id_dokter = :id_dokter
            AND NOT EXISTS (
                SELECT * FROM periksa WHERE periksa.id_daftar_poli = dp.id
            )
            ORDER BY dp.tanggal ASC, dp.no_antrian ASC";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id_dokter' => $id_dokter]);
    return $stmt->fetchAll();
}

function getDaftarObat($pdo) {
    return $pdo->query("SELECT id, nama_obat, harga FROM obat")->fetchAll();
}

function simpanPemeriksaan($pdo, $id_daftar_poli, $tgl_periksa, $catatan, $biaya) {
    $stmt = $pdo->prepare("
        INSERT INTO periksa (id_daftar_poli, tgl_periksa, catatan, biaya_periksa)
        VALUES (:id, :tgl, :catatan, :biaya)
    ");
    $stmt->execute([
        'id' => $id_daftar_poli,
        'tgl' => $tgl_periksa,
        'catatan' => $catatan,
        'biaya' => $biaya
    ]);
    return $pdo->lastInsertId();
}

function simpanDetailPeriksa($pdo, $id_periksa, $id_obat) {
    $stmt = $pdo->prepare("
        INSERT INTO detail_periksa (id_periksa, id_obat)
        VALUES (:id_periksa, :id_obat)
    ");
    $stmt->execute(compact('id_periksa','id_obat'));
}

/* ===============================
   PROSES SIMPAN PEMERIKSAAN
================================ */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_daftar_poli = $_POST['id_daftar_poli'] ?? null;
    $tgl_periksa    = $_POST['tgl_periksa'] ?? null;
    $catatan        = $_POST['catatan'] ?? '';
    $obat_ids       = $_POST['obat'] ?? [];

    if ($id_daftar_poli && $tgl_periksa && !empty($obat_ids)) {
        try {
            $pdo->beginTransaction();

            $total_obat = 0;
            foreach ($obat_ids as $id_obat) {
                $stmt = $pdo->prepare("SELECT harga FROM obat WHERE id=:id");
                $stmt->execute(['id'=>$id_obat]);
                $total_obat += $stmt->fetchColumn();
            }

            $total_biaya = $total_obat + 100000;
            $id_periksa = simpanPemeriksaan($pdo, $id_daftar_poli, $tgl_periksa, $catatan, $total_biaya);

            foreach ($obat_ids as $id_obat) {
                simpanDetailPeriksa($pdo, $id_periksa, $id_obat);
            }

            $pdo->commit();
            echo "<script>alert('Data pemeriksaan berhasil disimpan');</script>";
        } catch (Exception $e) {
            $pdo->rollBack();
            echo "<script>alert('Gagal menyimpan pemeriksaan');</script>";
        }
    }
}

/* ===============================
   AMBIL DATA DOKTER
================================ */
$stmt = $pdo->prepare("SELECT id FROM dokter WHERE nip=:nip");
$stmt->execute(['nip'=>$_SESSION['nip']]);
$id_dokter = $stmt->fetchColumn();

$daftarPasien = getDaftarPasien($pdo, $id_dokter);
$daftarObat   = getDaftarObat($pdo);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Periksa Pasien</title>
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
</style>
</head>

<body>

<!-- ===== SIDEBAR DOKTER ===== -->
<div class="sidebar">
   <h4><i class="fas fa-hospital"></i> Poliklinik Sehat</h4>

    <a href="dashbordDokter.php">
        <i class="fas fa-home me-2"></i>Dashboard
    </a>
    <a href="catatan_kesehatan.php" class="active">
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

<h2 class="text-center mb-4">Daftar Pasien yang Akan Diperiksa</h2>

<?php if (!empty($daftarPasien)): ?>
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead class="table-primary">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Antrian</th>
    <th>Keluhan</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
<?php foreach ($daftarPasien as $i=>$p): ?>
<tr>
    <td><?= $i+1 ?></td>
    <td><?= htmlspecialchars($p['nama']) ?></td>
    <td><?= $p['no_antrian'] ?></td>
    <td><?= htmlspecialchars($p['keluhan']) ?></td>
    <td><?= $p['tanggal'] ?></td>
    <td>
        <button class="btn btn-primary btn-sm"
            onclick="periksaPasien(<?= $p['id_daftar_poli'] ?>,'<?= htmlspecialchars($p['nama']) ?>')">
            Periksa
        </button>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
</div>
<?php else: ?>
<div class="alert alert-info text-center">
    Tidak ada pasien yang perlu diperiksa
</div>
<?php endif; ?>

</div>

<!-- ===== MODAL ===== -->
<div class="modal fade" id="periksaModal">
<div class="modal-dialog">
<div class="modal-content">
<form method="POST">
<div class="modal-header">
    <h5 class="modal-title">Form Pemeriksaan</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body">
    <input type="hidden" name="id_daftar_poli" id="modal_id">

    <label>Nama Pasien</label>
    <input type="text" class="form-control mb-2" id="modal_nama" readonly>

    <label>Tanggal</label>
    <input type="date" name="tgl_periksa" class="form-control mb-2" required>

    <label>Catatan</label>
    <textarea name="catatan" class="form-control mb-2" required></textarea>

    <label>Obat</label>
    <?php foreach($daftarObat as $o): ?>
        <div class="form-check">
            <input type="checkbox" name="obat[]" value="<?= $o['id'] ?>" class="form-check-input">
            <label class="form-check-label">
                <?= $o['nama_obat'] ?> (Rp<?= number_format($o['harga'],0,',','.') ?>)
            </label>
        </div>
    <?php endforeach; ?>
</div>
<div class="modal-footer">
    <button class="btn btn-success">Simpan</button>
</div>
</form>
</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function periksaPasien(id,nama){
    document.getElementById('modal_id').value=id;
    document.getElementById('modal_nama').value=nama;
    new bootstrap.Modal(document.getElementById('periksaModal')).show();
}
</script>

</body>
</html>
