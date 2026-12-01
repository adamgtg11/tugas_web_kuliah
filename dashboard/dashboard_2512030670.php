<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Proteksi: halaman dashboard cuma boleh diakses kalau sudah login
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: ../index.php");
    exit();
}
// Proteksi tambahan: pastikan NIM di session sesuai dengan pemilik dashboard ini
if (!isset($_SESSION['nim']) || $_SESSION['nim'] !== '2512030670') {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - 2512030670</title>
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../login.css">
</head>
<body class="loginpage-body">
    <div class="authcard">
        <div class="authlogo">🎮</div>
        <div class="dashbadge">✅ Login Berhasil</div>
        <div class="dashtitle">Selamat Datang!</div>
        <img src="../Alfin_670.jpg" alt="Foto Alfin Thoriq Rizky Nugroho" class="dashfoto">
        <div class="dashinfo">
            <p><span>Nama</span><strong>Alfin Thoriq Rizky Nugroho</strong></p>
            <p><span>NIM</span><strong>2512030670</strong></p>
        </div>
        <div class="dashactions">
            <a href="../kelompok3.php" class="authbtn">🎮 Masuk ke Website RentaPS</a>
            <a href="../proses_logout.php" class="authbtn authbtn-outline">🚪 Logout</a>
        </div>
    </div>
</body>
</html>
