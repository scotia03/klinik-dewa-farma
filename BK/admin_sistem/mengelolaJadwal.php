<?php
session_start();
require 'db.php';

/* =========================
   FUNGSI DATABASE
========================= */
function getJadwalPeriksa($pdo) {
    $sql = "SELECT jp.id, d.nama AS nama_dokter, jp.hari, jp.jam_mulai, jp.jam_selesai, jp.statues
            FROM jadwal_periksa jp
            JOIN dokter d ON jp.id_dokter = d.id
            ORDER BY d.nama, jp.hari, jp.jam_mulai";
    return $pdo->query($sql)->fetchAll();
}

function getDaftarDokter($pdo) {
    return $pdo->query("SELECT id, nama FROM dokter ORDER BY nama")->fetchAll();
}

function tambahJadwal($pdo, $id_dokter, $hari, $jam_mulai, $jam_selesai, $statues) {
    $stmt = $pdo->prepare("
        INSERT INTO jadwal_periksa (id_dokter, hari, jam_mulai, jam_selesai, statues)
        VALUES (:id_dokter, :hari, :jam_mulai, :jam_selesai, :statues)
    ");
    $stmt->execute(compact('id_dokter','hari','jam_mulai','jam_selesai','statues'));
}

function editJadwal($pdo, $id, $id_dokter, $hari, $jam_mulai, $jam_selesai, $statues) {
    $stmt = $pdo->prepare("
        UPDATE jadwal_periksa
        SET id_dokter=:id_dokter, hari=:hari, jam_mulai=:jam_mulai,
            jam_selesai=:jam_selesai, statues=:statues
        WHERE id=:id
    ");
    $stmt->execute(compact('id','id_dokter','hari','jam_mulai','jam_selesai','statues'));
}

function hapusJadwal($pdo, $id) {
    $stmt = $pdo->prepare("DELETE FROM jadwal_periksa WHERE id=:id");
    $stmt->execute(['id'=>$id]);
}

/* =========================
   PROSES FORM
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tambah'])) {
        tambahJadwal(
            $pdo,
            $_POST['id_dokter'],
            $_POST['hari'],
            $_POST['jam_mulai'],
            $_POST['jam_selesai'],
            isset($_POST['statues']) ? 1 : 0
        );
        echo "<script>alert('Jadwal berhasil ditambahkan');</script>";
    }

    if (isset($_POST['edit'])) {
        editJadwal(
            $pdo,
            $_POST['id'],
            $_POST['id_dokter'],
            $_POST['hari'],
            $_POST['jam_mulai'],
            $_POST['jam_selesai'],
            isset($_POST['statues']) ? 1 : 0
        );
        echo "<script>alert('Jadwal berhasil diperbarui');</script>";
    }

    if (isset($_POST['hapus'])) {
        hapusJadwal($pdo, $_POST['id']);
        echo "<script>alert('Jadwal berhasil dihapus');</script>";
    }

    if (isset($_POST['toggle_status'])) {
        $stmt = $pdo->prepare("UPDATE jadwal_periksa SET statues=:s WHERE id=:id");
        $stmt->execute([
            's' => $_POST['current_status'] == 1 ? 0 : 1,
            'id' => $_POST['id']
        ]);
    }

    header("Location: ".$_SERVER['PHP_SELF']);
    exit;
}

$jadwalPeriksa = getJadwalPeriksa($pdo);
$daftarDokter  = getDaftarDokter($pdo);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Mengelola Jadwal Dokter</title>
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
    box-shadow:0 4px 6px rgba(0,0,0,.1);
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h4><i class="fas fa-hospital"></i> Poliklinik Sehat</h4>

    <a href="admin.php">
        <i class="fas fa-home me-2"></i>Beranda
    </a>
    <a href="mengelolaDokter.php">
        <i class="fas fa-user-md me-2"></i>Mengelola Dokter
    </a>
    <a href="mengelolaJadwal.php" class="active">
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

<!-- CONTENT -->
<div class="content">

<div class="container">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Mengelola Jadwal Dokter</h4>
        </div>
        <div class="card-body">
            <!-- Form Tambah Jadwal -->
            <h5>Tambah Jadwal Baru</h5>
            <form method="POST" class="mb-4">
                <div class="row">
                    <div class="col-md-3">
                        <select name="id_dokter" class="form-control" required>
                            <option value="">Pilih Dokter</option>
                            <?php foreach ($daftarDokter as $dokter): ?>
                                <option value="<?= $dokter['id'] ?>"><?= htmlspecialchars($dokter['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="hari" class="form-control" required>
                            <option value="">Hari</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <input type="time" name="jam_mulai" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <input type="time" name="jam_selesai" class="form-control" required>
                    </div>
                    <div class="col-md-1">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="statues" id="statuesTambah" value="1">
                            <label class="form-check-label" for="statuesTambah">
                                Aktif
                            </label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" name="tambah" class="btn btn-success btn-custom">Tambah Jadwal</button>
                    </div>
                </div>
            </form>

            <!-- Tabel Jadwal -->
            <h5>Daftar Jadwal</h5>
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-primary">
                        <tr>
                            <th>Nama Dokter</th>
                            <th>Hari</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($jadwalPeriksa)): ?>
                            <?php
                            $currentDokter = '';
                            $rowspan = 0;
                            $jadwalGrouped = [];
                            foreach ($jadwalPeriksa as $jadwal) {
                                $jadwalGrouped[$jadwal['nama_dokter']][] = $jadwal;
                            }
                            foreach ($jadwalGrouped as $namaDokter => $jadwals):
                                $rowspan = count($jadwals);
                                $first = true;
                                foreach ($jadwals as $jadwal):
                            ?>
                                <tr>
                                    <?php if ($first): ?>
                                        <td rowspan="<?= $rowspan ?>"><?= htmlspecialchars($namaDokter) ?></td>
                                        <?php $first = false; ?>
                                    <?php endif; ?>
                                    <td><?= htmlspecialchars($jadwal['hari']) ?></td>
                                    <td><?= htmlspecialchars($jadwal['jam_mulai']) ?></td>
                                    <td><?= htmlspecialchars($jadwal['jam_selesai']) ?></td>
                                    <td>
                                        <span class="badge bg-<?= $jadwal['statues'] == 1 ? 'success' : 'secondary' ?>">
                                            <?= $jadwal['statues'] == 1 ? 'Aktif' : 'Tidak Aktif' ?>
                                        </span>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="id" value="<?= $jadwal['id'] ?>">
                                            <input type="hidden" name="current_status" value="<?= $jadwal['statues'] ?>">
                                            <button type="submit" name="toggle_status" class="btn btn-sm btn-outline-<?= $jadwal['statues'] == 1 ? 'warning' : 'success' ?>" onclick="return confirm('Apakah Anda yakin ingin mengubah status jadwal ini?')">
                                                <?= $jadwal['statues'] == 1 ? 'Nonaktifkan' : 'Aktifkan' ?>
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <button class="btn btn-warning btn-sm" onclick="editJadwal(<?= $jadwal['id'] ?>, '<?= htmlspecialchars($jadwal['nama_dokter']) ?>', '<?= $jadwal['hari'] ?>', '<?= $jadwal['jam_mulai'] ?>', '<?= $jadwal['jam_selesai'] ?>', <?= $jadwal['statues'] ?>)">Edit</button>
                                        <form method="POST" style="display:inline;">
                                            <input type="hidden" name="id" value="<?= $jadwal['id'] ?>">
                                            <button type="submit" name="hapus" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">Belum ada jadwal.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Jadwal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Jadwal</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    <div class="mb-3">
                        <label for="editIdDokter" class="form-label">Dokter</label>
                        <select name="id_dokter" id="editIdDokter" class="form-control" required>
                            <?php foreach ($daftarDokter as $dokter): ?>
                                <option value="<?= $dokter['id'] ?>"><?= htmlspecialchars($dokter['nama']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editHari" class="form-label">Hari</label>
                        <select name="hari" id="editHari" class="form-control" required>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="editJamMulai" class="form-label">Jam Mulai</label>
                        <input type="time" name="jam_mulai" id="editJamMulai" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="editJamSelesai" class="form-label">Jam Selesai</label>
                        <input type="time" name="jam_selesai" id="editJamSelesai" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="statues" id="editStatues" value="1">
                            <label class="form-check-label" for="editStatues">
                                Aktif
                            </label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editJadwal(id, namaDokter, hari, jamMulai, jamSelesai, statues) {
    document.getElementById('editId').value = id;
    document.getElementById('editHari').value = hari;
    document.getElementById('editJamMulai').value = jamMulai;
    document.getElementById('editJamSelesai').value = jamSelesai;
    document.getElementById('editStatues').checked = statues == 1;
    // Set dokter (asumsi nama unik, tapi sebaiknya gunakan ID)
    const select = document.getElementById('editIdDokter');
    for (let i = 0; i < select.options.length; i++) {
        if (select.options[i].text === namaDokter) {
            select.selectedIndex = i;
            break;
        }
    }
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>

</body>
</html>
