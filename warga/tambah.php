<?php
require '../config.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='warga'){
    die("Akses ditolak");
}

if($_SERVER['REQUEST_METHOD']=="POST"){

    $kk = time()."_".$_FILES['kk']['name'];
    $rumah = time()."_".$_FILES['rumah']['name'];

    move_uploaded_file($_FILES['kk']['tmp_name'], "../uploads/kk/".$kk);
    move_uploaded_file($_FILES['rumah']['tmp_name'], "../uploads/rumah/".$rumah);

    $stmt = $pdo->prepare("INSERT INTO arsip_warga
    (user_id,nama_kepala_keluarga,alamat_saat_ini,alamat_domisili,tempat_lahir,tanggal_lahir,gps_lat,gps_long,file_kk,foto_rumah)
    VALUES(?,?,?,?,?,?,?,?,?,?)");

    $stmt->execute([
        $_SESSION['user']['id'],
        $_POST['nama'],
        $_POST['alamat_saat'],
        $_POST['alamat_dom'],
        $_POST['tempat'],
        $_POST['tanggal'],
        $_POST['lat'],
        $_POST['long'],
        $kk,
        $rumah
    ]);

    header("Location: preview.php?msg=success");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Upload Arsip</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    min-height:100vh;
}
.card-custom{
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(10px);
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
}
.form-control{
    border-radius:12px;
}
.btn-custom{
    border-radius:12px;
    padding:10px;
}
</style>

</head>
<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:100vh;">
<div class="card card-custom p-4 w-100" style="max-width:900px;">

<h3 class="text-center mb-4">
<i class="fa fa-folder-open text-primary"></i>
Upload Arsip Warga
</h3>

<form method="POST" enctype="multipart/form-data">

<div class="row">

<div class="col-md-6 mb-3">
<label>Nama Kepala Keluarga</label>
<input class="form-control" name="nama" required>
</div>

<div class="col-md-6 mb-3">
<label>Tempat Lahir</label>
<input class="form-control" name="tempat">
</div>

<div class="col-md-6 mb-3">
<label>Tanggal Lahir</label>
<input type="date" class="form-control" name="tanggal">
</div>

<div class="col-md-6 mb-3">
<label>Alamat Saat Ini</label>
<textarea class="form-control" name="alamat_saat" rows="2"></textarea>
</div>

<div class="col-md-6 mb-3">
<label>Alamat Domisili</label>
<textarea class="form-control" name="alamat_dom" rows="2"></textarea>
</div>

<div class="col-md-6 mb-3">
<label>Latitude GPS</label>
<input class="form-control" id="lat" name="lat">
</div>

<div class="col-md-6 mb-3">
<label>Longitude GPS</label>
<input class="form-control" id="long" name="long">
</div>

<div class="col-md-6 mb-3">
<label>Upload KK (PDF/JPG/PNG)</label>
<input type="file" class="form-control" name="kk" required>
</div>

<div class="col-md-6 mb-3">
<label>Upload Foto Rumah Depan Rumah</label>
<input type="file" class="form-control" name="rumah" required>
</div>

</div>

<div class="d-grid gap-2 mt-3">
<button class="btn btn-primary btn-custom">
<i class="fa fa-save"></i> Simpan Arsip
</button>
<a href="preview.php" class="btn btn-light btn-custom">
<i class="fa fa-arrow-left"></i> Kembali
</a>
<button type="button" onclick="getLocation()" class="btn btn-success btn-custom">
<i class="fa fa-map-marker-alt"></i> Ambil Lokasi Otomatis
</button>
</div>

</form>

</div>
</div>

<script>
function getLocation(){
    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(function(position){
            document.getElementById("lat").value = position.coords.latitude;
            document.getElementById("long").value = position.coords.longitude;
        });
    }else{
        alert("Browser tidak mendukung GPS");
    }
}
</script>

</body>
</html>