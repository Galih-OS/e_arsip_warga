<?php
require 'config.php';

/* Notifikasi logout */
$logoutMsg = false;
if(isset($_GET['msg']) && $_GET['msg']=="logout"){
    $logoutMsg = true;
}

/* Notifikasi reset password */
$resetMsg = false;
if(isset($_GET['msg']) && $_GET['msg']=="reset_success"){
    $resetMsg = true;
}

if($_SERVER['REQUEST_METHOD']=="POST"){

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
    $stmt->execute([$_POST['username']]);
    $user = $stmt->fetch();

    if($user && password_verify($_POST['password'],$user['password'])){
        $_SESSION['user'] = $user;

        if($user['role']=="admin"){
            header("Location: admin/dashboard.php");
        } else {
            header("Location: dashboard.php");
        }
        exit;
    } else {
        $error = "Login gagal, username atau password salah.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#89f7fe,#66a6ff);
    min-height:100vh;
}

.login-card{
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

<div class="login-card p-4">

<h3 class="text-center mb-4 text-primary">
    <i class="fa fa-sign-in-alt"></i> Login Akun</h3><br>
    <p style="text-align: center;">Sistem Informasi E-Arsip Warga RT 4 Tambak Wedi</p>
</h3>

<!-- NOTIFIKASI RESET BERAHASIL -->
<?php if($resetMsg): ?>
<div class="alert alert-success">
<i class="fa fa-check-circle"></i> Password berhasil diubah. Silakan login.
</div>
<?php endif; ?>

<!-- NOTIFIKASI LOGOUT -->
<?php if($logoutMsg): ?>
<div class="alert alert-success">
<i class="fa fa-check-circle"></i> Anda berhasil logout
</div>
<?php endif; ?>

<!-- NOTIFIKASI ERROR -->
<?php if(isset($error)): ?>
<div class="alert alert-danger">
<i class="fa fa-times-circle"></i> <?= $error ?>
</div>
<?php endif; ?>

<form method="POST">

<div class="mb-3">
<label>Username</label>
<input class="form-control" name="username" required>
</div>

<div class="mb-3">
<label>Password</label>
<div class="input-group">
<input type="password" class="form-control" name="password" id="password" required>
<button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
<i class="fa fa-eye"></i>
</button>
</div>
</div>

<div class="row mt-3">
    <div class="col-6">
        <button class="btn btn-primary btn-custom w-100">
            <i class="fa fa-sign-in-alt"></i> Login
        </button>
    </div>

    <div class="col-6">
        <a href="index.php" class="btn btn-outline-secondary btn-custom w-100">
            <i class="fa fa-home"></i> Home
        </a>
    </div>
</div>

<br>
    <div class="row justify-content-center">
        <div  class="col-6 text-center">
            <a href="register.php">
            <i class="fa fa-user-plus"></i> Belum punya akun?   
            </a>
        </div>

        <div  class="col-6 text-center">
            <a href="forgot_password.php" class="col-6">
            <i class="fa fa-key"></i> Lupa Password
            </a>
        </div>
    </div>
</div>

</form>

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