<?php
/**
 * Class Logout
 * Berisi method proses_logout_kelompok1 yang menangani proses
 * logout: menghapus/menghancurkan session login yang sudah
 * dibuat oleh class Login, lalu meredirect user kembali ke
 * halaman form login (index.php).
 *
 * File ini HANYA berisi class (tidak ada kode pemanggil object
 * di sini). Class ini dipanggil dari file proses_logout.php
 * lewat sebuah object, contoh:
 *      $logout = new Logout();
 *      $logout->proses_logout_kelompok1();
 */
class Logout
{
    /**
     * Method proses_logout_kelompok1
     * Menghancurkan seluruh data session (logged_in, nim, nama, dst).
     * Setelah session berhasil dihapus, method ini akan meredirect
     * ke index.php (form login). Karena session sudah kosong, saat
     * form mahasiswa/dashboard dicoba diakses lagi, proteksi di
     * masing-masing halaman akan otomatis melempar balik ke
     * form login.
     */
    public function proses_logout_kelompok3()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Kosongkan semua variabel session
        $_SESSION = [];

        // Hapus cookie session di sisi browser (kalau pakai cookie session)
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // Hancurkan session di sisi server
        session_destroy();

        // Setelah session terhapus, redirect ke form login
        header("Location: index.php");
        exit();
    }
}
