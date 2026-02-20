<?php
require '../config.php';

if(!isset($_SESSION['user']) || $_SESSION['user']['role']!='admin'){
    die("Akses ditolak");
}

/* Hapus user */
if(isset($_GET['delete'])){
    $id = (int) $_GET['delete'];

    if($id != $_SESSION['user']['id']){
        $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
        $stmt->execute([$id]);
    }

    header("Location: manage_users.php");
    exit;
}

/* Pencarian */
$search = "";
if(isset($_GET['search'])){
    $search = trim($_GET['search']);
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username LIKE ? OR email LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$search%","%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
}
$users = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Kelola Pengguna</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#eef2f3,#dfe9f3);
}

.card-custom{
    border:none;
    border-radius:20px;
    box-shadow:0 8px 25px rgba(0,0,0,0.08);
}

.table thead{
    background:#4e73df;
    color:white;
}

.btn-custom{
    border-radius:10px;
}

.search-box{
    max-width:300px;
}
</style>
</head>

<body>

<div class="container mt-5 mb-5">

<div class="card card-custom p-4">

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h4 class="mb-0 text-primary">
        <i class="fa fa-users-cog"></i> Kelola Pengguna
    </h4>

    <a href="dashboard.php" class="btn btn-secondary btn-custom">
        <i class="fa fa-arrow-left"></i> Kembali
    </a>
</div>

<!-- Search -->
<form method="GET" class="mb-3">
    <div class="input-group search-box">
        <input type="text" name="search" class="form-control" placeholder="Cari user..." value="<?= htmlspecialchars($search) ?>">
        <button class="btn btn-primary">
            <i class="fa fa-search"></i>
        </button>
    </div>
</form>

<div class="table-responsive">
<table class="table table-bordered table-hover align-middle">

<thead>
<tr>
    <th>ID</th>
    <th>Username</th>
    <th>Email</th>
    <th>Role</th>
    <th width="160">Aksi</th>
</tr>
</thead>

<tbody>
<?php if(count($users) > 0): ?>
    <?php foreach($users as $u): ?>
    <tr>
        <td><?= $u['id'] ?></td>
        <td><?= htmlspecialchars($u['username']) ?></td>
        <td><?= htmlspecialchars($u['email']) ?></td>
        <td>
            <?php if($u['role']=="admin"): ?>
                <span class="badge bg-danger">Admin</span>
            <?php else: ?>
                <span class="badge bg-success">Warga</span>
            <?php endif; ?>
        </td>

        <!-- 🔥 KOLOM AKSI SUDAH DITAMBAHKAN PREVIEW -->
        <td>
            <div class="d-flex gap-1">

                <!-- Tombol Preview -->
                <a href="preview_user.php?id=<?= $u['id'] ?>" 
                   class="btn btn-sm btn-info btn-custom">
                   <i class="fa fa-eye"></i>
                </a>

                <!-- Tombol Hapus -->
                <?php if($u['id'] != $_SESSION['user']['id']): ?>
                <a href="?delete=<?= $u['id'] ?>" 
                   onclick="return confirm('Yakin hapus user ini?')"
                   class="btn btn-sm btn-danger btn-custom">
                   <i class="fa fa-trash"></i>
                </a>
                <?php else: ?>
                    <span class="text-muted small">-</span>
                <?php endif; ?>

            </div>
        </td>

    </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="5" class="text-center text-muted">Tidak ada data</td>
</tr>
<?php endif; ?>
</tbody>

</table>
</div>

</div>
</div>

</body>
</html>