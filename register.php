<?php
require 'config.php';

$error = "";
$success = "";

if($_SERVER['REQUEST_METHOD']=="POST"){

    if($_POST['csrf'] !== $_SESSION['csrf']){
        die("CSRF Invalid");
    }

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(strlen($password) < 6){
        $error = "Password minimal 6 karakter.";
    } else {

        $check = $pdo->prepare("SELECT id FROM users WHERE username=? OR email=?");
        $check->execute([$username,$email]);

        if($check->rowCount() > 0){
            $error = "Username atau email sudah digunakan.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users(username,email,password) VALUES(?,?,?)");
            $stmt->execute([$username,$email,$hash]);

            // Tampilkan pesan sukses
            $success = "Registrasi berhasil! Silakan <a href='login.php'>login</a>.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#89f7fe,#66a6ff);
    min-height:100vh;
}

.register-card{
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

<div class="register-card p-4">

<h3 class="text-center mb-4 text-primary">
<i class="fa fa-user-plus"></i> Registrasi Warga
</h3>

<?php if($error): ?>
<div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if($success): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form method="POST">

<input type="hidden" name="csrf" value="<?= csrf_token(); ?>">

<div class="mb-3">
<label>Username</label>
<input class="form-control" name="username" required>
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" class="form-control" name="email" required>
</div>

<div class="mb-3">
<label>Password</label>
<div class="input-group">
<input type="password" class="form-control" name="password" id="password" required>
<button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
<i class="fa fa-eye"></i>
</button>
</div>
<small class="text-muted">Minimal 6 karakter</small>
</div>

<div class="d-grid gap-2 mt-3">
<button type="submit" class="btn btn-primary btn-custom">
<i class="fa fa-check"></i> Daftar
</button>

<a href="login.php" class="btn btn-light btn-custom">
<i class="fa fa-arrow-left"></i> Sudah punya akun? Login
</a>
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

// Auto-hide alert setelah 4 detik
setTimeout(function(){
    let alertBox = document.querySelector('.alert');
    if(alertBox){
        alertBox.remove();
    }
},4000);
</script>

</body>
</html>