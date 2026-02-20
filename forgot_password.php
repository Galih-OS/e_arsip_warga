<?php
require 'config.php';

$error = "";
$success = "";
$step = 1; // 1 = input email, 2 = reset password
$user_id = null;

/* STEP 1 - CEK EMAIL */
if(isset($_POST['check_email'])){

    if($_POST['csrf'] !== $_SESSION['csrf']){
        die("CSRF Invalid");
    }

    $email = trim($_POST['email']);

    $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if(!$user){
        $error = "Email tidak ditemukan.";
    } else {
        $step = 2;
        $user_id = $user['id'];
        $_SESSION['reset_user'] = $user_id;
    }
}

/* STEP 2 - RESET PASSWORD */
if(isset($_POST['reset_password'])){

    if($_POST['csrf'] !== $_SESSION['csrf']){
        die("CSRF Invalid");
    }

    if(!isset($_SESSION['reset_user'])){
        die("Akses tidak valid");
    }

    $password = $_POST['password'];

    if(strlen($password) < 6){
        $error = "Password minimal 6 karakter.";
        $step = 2;
    } else {

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("UPDATE users SET password=? WHERE id=?");
        $stmt->execute([$hash, $_SESSION['reset_user']]);

        unset($_SESSION['reset_user']);

        $success = "Password berhasil diubah. Silakan login.";
        $step = 1;
        unset($_SESSION['reset_user']);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Lupa Password</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#89f7fe,#66a6ff);
    min-height:100vh;
}
.forgot-card{
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(12px);
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,0.15);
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
<div class="col-md-5">

<div class="forgot-card p-4">

<h3 class="text-center mb-4 text-primary">
<i class="fa fa-key"></i> Reset Password
</h3>

<?php if(isset($success)): ?>
<div class="alert alert-success">
<i class="fa fa-check-circle"></i> <?= $success ?>
</div>
<?php endif; ?>

<?php if($error): ?>
<div class="alert alert-danger">
<i class="fa fa-times-circle"></i> <?= $error ?>
</div>
<?php endif; ?>

<?php if($step == 1): ?>

<p class="text-muted text-center mb-3">
Masukkan email yang terdaftar.
</p>

<form method="POST">
<input type="hidden" name="csrf" value="<?= csrf_token(); ?>">

<div class="mb-3">
<label>Email</label>
<input type="email" class="form-control" name="email" required>
</div>

<div class="row mt-3">
    <div class="col-6">
        <button name="check_email" class="btn btn-primary btn-custom w-100">
            <i class="fa fa-search"></i> Validasi
        </button>
    </div>
    <div class="col-6">
        <a href="login.php" class="btn btn-outline-secondary btn-custom w-100">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

</form>

<?php endif; ?>


<?php if($step == 2): ?>

<p class="text-muted text-center mb-3">
Email valid ✔ Silakan masukkan password baru.
</p>

<form method="POST">
<input type="hidden" name="csrf" value="<?= csrf_token(); ?>">

<div class="mb-3">
<label>Password Baru</label>
<div class="input-group">
<input type="password" class="form-control" name="password" id="password" required>
<button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
<i class="fa fa-eye"></i>
</button>
</div>
<small class="text-muted">Minimal 6 karakter</small>
</div>

<button name="reset_password" class="btn btn-success btn-custom w-100">
<i class="fa fa-check"></i> Reset Password
</button>

</form>

<?php endif; ?>

</div>
</div>
</div>

<script>
function togglePassword(){
    const pass = document.getElementById("password");
    pass.type = pass.type === "password" ? "text" : "password";
}

setTimeout(function(){
    let alertBox = document.querySelector('.alert');
    if(alertBox){
        alertBox.remove();
    }
},4000);
</script>

</body>
</html>