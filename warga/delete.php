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

$stmt = $pdo->prepare("DELETE FROM arsip_warga WHERE id=? AND user_id=?");
$result = $stmt->execute([$id, $_SESSION['user']['id']]);

if($result){
    header("Location: preview.php?msg=deleted");
} else {
    header("Location: preview.php?msg=error");
}
exit;