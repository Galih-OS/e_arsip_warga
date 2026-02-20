<?php
require '../config.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){
    die("Akses ditolak");
}

if(!isset($_GET['id'])){
    header("Location: manage_users.php");
    exit;
}

$user_id = (int) $_GET['id'];

/* Ambil data user */
$stmtUser = $pdo->prepare("SELECT username FROM users WHERE id=?");
$stmtUser->execute([$user_id]);
$user = $stmtUser->fetch();

if(!$user){
    die("User tidak ditemukan");
}

/* Ambil data arsip warga */
$stmt = $pdo->prepare("SELECT * FROM arsip_warga WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$data = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Preview Arsip Warga</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#e3f2fd,#f8f9fa);
}

.main-card{
    background:#ffffff;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

.custom-card{
    border:none;
    border-radius:16px;
    box-shadow:0 5px 20px rgba(0,0,0,0.06);
    transition:0.3s;
}

.custom-card:hover{
    transform:translateY(-4px);
}

.btn-custom{
    border-radius:12px;
    padding:6px 14px;
}

.section-title{
    color:#0d6efd;
    font-weight:600;
}
</style>

</head>
<body>

<div class="container mt-5 mb-5">
<div class="row justify-content-center">
<div class="col-md-9">

<div class="main-card p-4">

<h3 class="mb-4 text-center section-title">
<i class="fa fa-folder-open"></i> 
Preview Arsip: <?= htmlspecialchars($user['username']); ?>
</h3>

<div class="d-flex justify-content-between mb-3">
    <a href="manage_users.php" class="btn btn-secondary btn-custom">
        <i class="fa fa-arrow-left"></i> Kembali
    </a>
</div>

<?php if(count($data) == 0): ?>
    <div class="alert alert-warning text-center">
        <i class="fa fa-info-circle"></i> Warga ini belum mengupload arsip.
    </div>
<?php endif; ?>

<?php foreach($data as $row): ?>
<div class="card custom-card mb-4">
    <div class="card-body">

        <h5 class="text-primary">
            <i class="fa fa-user"></i>
            <?= htmlspecialchars($row['nama_kepala_keluarga']); ?>
        </h5>

        <hr>

        <p><strong><i class="fa fa-home text-success"></i> Alamat Saat Ini:</strong><br>
        <?= nl2br(htmlspecialchars($row['alamat_saat_ini'])); ?></p>

        <p><strong><i class="fa fa-map-marker-alt text-danger"></i> Alamat Domisili:</strong><br>
        <?= nl2br(htmlspecialchars($row['alamat_domisili'])); ?></p>

        <p><strong><i class="fa fa-calendar text-warning"></i> Tempat/Tanggal Lahir:</strong>
        <?= htmlspecialchars($row['tempat_lahir']); ?>,
        <?= htmlspecialchars($row['tanggal_lahir']); ?></p>

        <p>
            <strong><i class="fa fa-location-dot text-info"></i> Lokasi GPS:</strong>
            <a target="_blank"
               href="https://www.google.com/maps?q=<?= $row['gps_lat']; ?>,<?= $row['gps_long']; ?>"
               class="text-decoration-none">
               Lihat di Maps
            </a>
        </p>

        <div class="row mt-3">
            <div class="col-md-6 mb-3">
                <div class="p-3 bg-light rounded">
                    <strong><i class="fa fa-file text-primary"></i> File KK:</strong><br>
                    <?php if($row['file_kk']): ?>
                        <a href="../uploads/kk/<?= htmlspecialchars($row['file_kk']); ?>" 
                           target="_blank"
                           class="btn btn-info btn-sm btn-custom mt-2">
                           Lihat KK
                        </a>
                    <?php else: ?>
                        <span class="text-danger">Tidak ada file</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-6 mb-3">
                <div class="p-3 bg-light rounded text-center">
                    <strong><i class="fa fa-image text-success"></i> Foto Rumah:</strong><br>
                        <?php if($row['foto_rumah']): ?>
                            <img src="../uploads/rumah/<?= htmlspecialchars($row['foto_rumah']); ?>"
                                class="img-fluid rounded mt-2 shadow-sm zoom-img"
                                style="max-height:180px; cursor:pointer;"
                                data-bs-toggle="modal"
                                data-bs-target="#imageModal"
                                onclick="showImage(this.src)">
                        <?php else: ?>
                            <span class="text-danger">Tidak ada foto</span>
                        <?php endif; ?>
                </div>
            </div>
        </div>

    </div>
</div>
<?php endforeach; ?>

</div>
</div>
</div>
</div>
<!-- Modal Zoom Gambar -->
<div class="modal fade" id="imageModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark">
      <div class="modal-body text-center">
        <img id="modalImage" src="" class="img-fluid rounded">
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showImage(src){
    document.getElementById("modalImage").src = src;
}
</script>

</body>
</html>