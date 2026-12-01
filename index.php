<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Kalau session masih berisi (sudah login), langsung lempar ke
// halaman dashboard/form mahasiswa sesuai NIM yang tersimpan di session
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && isset($_SESSION['nim'])) {
    header("Location: dashboard/dashboard_" . $_SESSION['nim'] . ".php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RentaPS Kelompok 3</title>
    <!-- Font sama persis dengan yang dipakai kelompok3.php, supaya tampilan senada -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
</head>
<body class="loginpage-body">
    <div class="authcard">
        <div class="authlogo">🎮</div>
        <div class="authbrand">RentaPS</div>
        <div class="authsubtitle">Login Kelompok 3</div>

        <?php if (isset($_GET['error'])): ?>
            <p class="autherror">❌ <?php echo htmlspecialchars($_GET['error']); ?></p>
        <?php endif; ?>

        <form action="proses_login.php" method="POST">
            <div class="authgroup">
                <label class="authlabel" for="nama">Nama Lengkap</label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    class="authinput"
                    placeholder="Masukkan nama lengkap Anda"
                    required
                >
            </div>
            <div class="authgroup">
                <label class="authlabel" for="nim">NIM</label>
                <input
                    type="text"
                    id="nim"
                    name="nim"
                    class="authinput"
                    placeholder="Masukkan NIM Anda"
                    inputmode="numeric"
                    required
                >
            </div>
            <button type="submit" class="authbtn">🔐 Login</button>
        </form>

        <div class="authfooter">RentaPS &copy; Kelompok 3 - Alfin, Adam, Hisyam</div>
    </div>
</body>
</html>
