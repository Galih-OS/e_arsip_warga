<?php
require '../config.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'warga'){
    die("Akses ditolak");
}

if(!isset($_GET['id'])){
    header("Location: preview.php?msg=notfound");
    exit;
}

$id = $_GET['id'];

/* Cek kepemilikan data */
$stmt = $pdo->prepare("SELECT * FROM arsip_warga WHERE id=? AND user_id=?");
$stmt->execute([$id, $_SESSION['user']['id']]);
$data = $stmt->fetch();

if(!$data){
    header("Location: preview.php?msg=notfound");
    exit;
}

/* PROSES UPDATE */
if($_SERVER['REQUEST_METHOD']=="POST"){

    $nama = $_POST['nama'];
    $alamat_saat = $_POST['alamat_saat'];
    $alamat_dom = $_POST['alamat_dom'];
    $tempat = $_POST['tempat'];
    $tanggal = $_POST['tanggal'];
    $lat = $_POST['lat'];
    $long = $_POST['long'];

    $kk = $data['file_kk'];
    $rumah = $data['foto_rumah'];

    /* VALIDASI FILE */
    $allowed = ['image/jpeg','image/png','application/pdf'];

    if(!empty($_FILES['kk']['name'])){
        if(in_array($_FILES['kk']['type'],$allowed)){
            $kk = time()."_".$_FILES['kk']['name'];
            move_uploaded_file($_FILES['kk']['tmp_name'], "../uploads/kk/".$kk);
        }
    }

    if(!empty($_FILES['rumah']['name'])){
        if(in_array($_FILES['rumah']['type'],$allowed)){
            $rumah = time()."_".$_FILES['rumah']['name'];
            move_uploaded_file($_FILES['rumah']['tmp_name'], "../uploads/rumah/".$rumah);
        }
    }

    $update = $pdo->prepare("UPDATE arsip_warga SET
        nama_kepala_keluarga=?,
        alamat_saat_ini=?,
        alamat_domisili=?,
        tempat_lahir=?,
        tanggal_lahir=?,
        gps_lat=?,
        gps_long=?,
        file_kk=?,
        foto_rumah=?
        WHERE id=? AND user_id=?");

    $result = $update->execute([
        $nama,$alamat_saat,$alamat_dom,$tempat,$tanggal,
        $lat,$long,$kk,$rumah,
        $id,$_SESSION['user']['id']
    ]);

    if($result){
        header("Location: preview.php?msg=updated");
    } else {
        header("Location: preview.php?msg=error");
    }
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Arsip</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-4">
<h3>Edit Arsip</h3>

<form method="POST" enctype="multipart/form-data">
<input class="form-control mb-2" name="nama" value="<?= htmlspecialchars($data['nama_kepala_keluarga']); ?>">
<textarea class="form-control mb-2" name="alamat_saat"><?= htmlspecialchars($data['alamat_saat_ini']); ?></textarea>
<textarea class="form-control mb-2" name="alamat_dom"><?= htmlspecialchars($data['alamat_domisili']); ?></textarea>
<input class="form-control mb-2" name="tempat" value="<?= htmlspecialchars($data['tempat_lahir']); ?>">
<input type="date" class="form-control mb-2" name="tanggal" value="<?= $data['tanggal_lahir']; ?>">
<input class="form-control mb-2" name="lat" value="<?= $data['gps_lat']; ?>">
<input class="form-control mb-2" name="long" value="<?= $data['gps_long']; ?>">

<label>Upload KK (opsional)</label>
<input type="file" class="form-control mb-2" name="kk">

<label>Upload Foto Rumah (opsional)</label>
<input type="file" class="form-control mb-2" name="rumah">

<button class="btn btn-success">Update</button>
<a href="preview.php" class="btn btn-secondary">Batal</a>
</form>

</div>
</body>
</html>