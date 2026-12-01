<?php
/**
 * proses_logout.php
 * Nama file ini sengaja dibedakan dari Logout.php supaya jelas
 * pemisahan tugasnya:
 *   - Logout.php        -> berisi CLASS Logout (definisi method logout)
 *   - proses_logout.php -> berisi kode yang MEMANGGIL object dari
 *                          class tersebut lalu menjalankan method-nya
 *
 * File inilah yang dipanggil dari menu/tombol "Logout" di setiap
 * halaman dashboard (lihat href="../proses_logout.php").
 */

require_once 'logout.php';

$logout = new logout();
$logout->proses_logout_kelompok3();
