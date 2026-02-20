<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>E-Arsip Warga RT 4 Tambak Wedi</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- AOS Animate On Scroll -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">

<style>
body{
    font-family: 'Roboto', sans-serif;
    background: linear-gradient(135deg, #89f7fe 0%, #66a6ff 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.portal-card{
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(12px);
    border-radius: 20px;
    padding: 50px 30px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.2);
    max-width: 500px;
    width: 100%;
    text-align: center;
}

.portal-card h1{
    font-weight: 700;
    color: #0d6efd;
}

.portal-card p{
    font-size: 1.2rem;
    color: #555;
    margin-bottom: 30px;
}

.btn-custom{
    border-radius: 12px;
    padding: 12px 25px;
    font-weight: 600;
    transition: 0.3s;
    margin: 5px;
}

.btn-custom:hover{
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}
</style>
</head>

<body>

<div class="portal-card" data-aos="fade-up">
    <h1 data-aos="fade-down" data-aos-delay="100">E-Arsip Warga</h1>
     <p data-aos="fade-up" data-aos-delay="200">Digital RT.004 | RW 001 | Tambak Wedi</p>    
    <div data-aos="fade-up" data-aos-delay="300">
        <a href="login.php" class="btn btn-primary btn-custom">
            <i class="fa fa-sign-in-alt"></i> Login
        </a>
        <a href="register.php" class="btn btn-success btn-custom">
            <i class="fa fa-user-plus"></i> Register
        </a>
    </div>
    <br>
    <p data-aos="fade-up" data-aos-delay="200">Jika Belum Memiliki Akun Silahkan Registrasi</p>    
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
AOS.init({
    duration: 1000,
    once: true
});
</script>

</body>
</html>