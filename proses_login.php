<?php
require_once 'login.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $nim  = isset($_POST['nim']) ? trim($_POST['nim']) : '';

    $login = new login();
    $login->proses_login_kelompok3($nama, $nim);
} else {
    header("Location: index.php");
    exit();
}
