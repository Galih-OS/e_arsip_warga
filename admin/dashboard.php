<?php
require '../config.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    die("Akses ditolak");
}

/* Statistik */
$totalArsip = $pdo->query("SELECT COUNT(*) FROM arsip_warga")->fetchColumn();
$totalUser = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2f3,#dfe9f3);
}

.admin-card{
    border:none;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
    transition:0.3s;
}

.admin-card:hover{
    transform:translateY(-5px);
}

.header-box{
    background: linear-gradient(135deg,#4e73df,#1cc88a);
    color:white;
    border-radius:20px;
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
<div class="col-lg-10">

<!-- HEADER -->
<div class="header-box mb-4">
    <h4>
        <i class="fa fa-user-shield"></i>
        Selamat Datang Admin, <?= htmlspecialchars($_SESSION['user']['username']); ?> 👋
    </h4>
    <div class="time-box">
        <i class="fa fa-clock"></i> <span id="realtime"></span>
    </div>
</div>

<!-- STATISTIK -->
<div class="row mb-4">

    <div class="col-md-6 mb-3">
        <div class="card admin-card p-4 text-center">
            <h5 class="text-primary">
                <i class="fa fa-folder-open"></i> Total Arsip
            </h5>
            <h2 class="mt-3 text-success"><?= $totalArsip ?></h2>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card admin-card p-4 text-center">
            <h5 class="text-warning">
                <i class="fa fa-users"></i> Total Pengguna
            </h5>
            <h2 class="mt-3 text-danger"><?= $totalUser ?></h2>
        </div>
    </div>

</div>

<!-- MENU CEPAT -->
<div class="card admin-card p-4">
    <h5 class="mb-3 text-secondary">
        <i class="fa fa-bolt"></i> Menu Cepat
    </h5>

    <div class="row g-3">

        <div class="col-md-4">
            <a href="manage_users.php" class="btn btn-primary btn-custom w-100">
                <i class="fa fa-users-cog"></i> Kelola Pengguna
            </a>
        </div>

        <div class="col-md-4">
            <a href="../logout.php" class="btn btn-danger btn-custom w-100">
                <i class="fa fa-sign-out-alt"></i> Logout
            </a>
        </div>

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