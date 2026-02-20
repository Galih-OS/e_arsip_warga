<?php
require 'config.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='warga'){
    die("Akses ditolak");
}

/* Hitung total arsip milik user */
$stmt = $pdo->prepare("SELECT COUNT(*) FROM arsip_warga WHERE user_id=?");
$stmt->execute([$_SESSION['user']['id']]);
$total = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Warga</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2f3,#dfe9f3);
}

.dashboard-card{
    border:none;
    border-radius:18px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    transition:0.3s;
}

.dashboard-card:hover{
    transform:translateY(-5px);
}

.welcome-box{
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    color:white;
    border-radius:18px;
    padding:25px;
}

.btn-custom{
    border-radius:12px;
    padding:10px;
}

.time-box{
    font-size:14px;
    opacity:0.9;
}
</style>
</head>

<body>

<div class="container mt-5 mb-5">
<div class="row justify-content-center">
<div class="col-md-9">

<!-- Welcome Section -->
<div class="welcome-box mb-4">
    <h4><i class="fa fa-user-circle"></i> 
        Selamat Datang, <?= htmlspecialchars($_SESSION['user']['username']); ?> 👋
    </h4>
    <div class="time-box">
        <i class="fa fa-clock"></i> <span id="realtime"></span>
    </div>
</div>

<!-- Statistik -->
<div class="row mb-4">

<div class="col-md-6 mb-3">
    <div class="card dashboard-card p-4 text-center">
        <h5 class="text-primary">
            <i class="fa fa-folder-open"></i> Total Arsip Anda
        </h5>
        <h2 class="mt-3 text-success"><?= $total ?></h2>
    </div>
</div>

<div class="col-md-6 mb-3">
    <div class="card dashboard-card p-4 text-center">
        <h5 class="text-warning">
            <i class="fa fa-shield-alt"></i> Status Akun
        </h5>
        <h4 class="mt-3 text-success">Aktif</h4>
    </div>
</div>

</div>

<!-- Quick Action -->
<div class="card dashboard-card p-4">
    <h5 class="mb-3 text-secondary">
        <i class="fa fa-bolt"></i> Menu Cepat
    </h5>

    <div class="d-grid gap-3">
        <a href="warga/tambah.php" class="btn btn-primary btn-custom">
            <i class="fa fa-upload"></i> Upload Arsip Baru
        </a>

        <a href="warga/preview.php" class="btn btn-success btn-custom">
            <i class="fa fa-eye"></i> Lihat Arsip Saya
        </a>

        <a href="logout.php" class="btn btn-danger btn-custom">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>

</div>
</div>
</div>

<script>
function updateTime(){
    const now = new Date();
    document.getElementById("realtime").innerHTML =
        now.toLocaleDateString() + " - " + now.toLocaleTimeString();
}
setInterval(updateTime,1000);
updateTime();
</script>

</body>
</html>