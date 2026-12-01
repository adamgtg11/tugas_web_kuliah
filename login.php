<?php
/**
 * Class Login
 * Berisi method proses_login_kelompok1 yang menangani proses autentikasi
 * menggunakan array NAMA LENGKAP dan NIM anggota kelompok.
 *
 * Anggota Kelompok:
 * 1. Alfin Thoriq Rizky Nugroho - NIM: 2512030670
 * 2. Hisyam Astro MH            - NIM: 2512030680
 * 3. Adam Abistha               - NIM: 2512030668
 */
class Login
{
    /**
     * Method proses_login_kelompok1
     * Mengecek apakah Nama Lengkap & NIM yang diinputkan cocok
     * (berpasangan pada index yang sama) dengan data anggota
     * kelompok. Jika cocok, simpan sesi login lalu redirect ke
     * halaman dashboard sesuai NIM yang diinputkan. Sesi inilah
     * yang dipakai untuk "menggembok" kelompok3.php (website
     * utama) supaya hanya bisa diakses setelah login.
     *
     * @param string $nama
     * @param string $nim
     */
    public function proses_login_kelompok3($nama, $nim)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Array penampung Nama Lengkap anggota kelompok
        $arr_nama = [
            "Alfin Thoriq Rizky Nugroho", // 1
            "Hisyam Astro MH",            // 2
            "Adam Abistha"                // 3
        ];

        // Array penampung NIM anggota kelompok, index-nya selaras dengan $arr_nama
        $arr_nim = [
            "2512030670",
            "2512030680",
            "2512030668"
        ];

        // Array penampung path foto anggota kelompok, index-nya selaras dengan
        // $arr_nama dan $arr_nim. Path ini relatif terhadap root project
        // (tempat index.php / kelompok3.php berada), karena dashboard nanti
        // mengaksesnya dengan prefix "../"
        $arr_foto = [
            "assets/foto/Alfin_670.jpg",
            "assets/foto/Hisyam_680.jpg",
            "assets/foto/Adam_668.jpg"
        ];

        // Normalisasi input supaya tidak sensitif huruf besar/kecil & spasi berlebih
        $namaInput = strtolower(trim($nama));
        $nimInput  = trim($nim);

        // Cari posisi NIM pada array (NIM harus persis)
        $index_nim = array_search($nimInput, $arr_nim);

        // Validasi: NIM ditemukan, DAN nama pada index yang sama cocok (case-insensitive)
        if ($index_nim !== false && strtolower($arr_nama[$index_nim]) === $namaInput) {

            $nimValid = $arr_nim[$index_nim];

            // Simpan sesi login supaya kelompok3.php (website utama) bisa
            // mengecek status login pengguna
            $_SESSION['logged_in'] = true;
            $_SESSION['nim']       = $nimValid;
            $_SESSION['nama']      = $arr_nama[$index_nim];
            $_SESSION['foto']      = $arr_foto[$index_nim];

            // Redirect ke halaman dashboard sesuai NIM yang diinputkan
            header("Location: dashboard/dashboard_" . $nimValid . ".php");
            exit();

        } else {
            // Jika nama & NIM tidak ditemukan / tidak berpasangan, kembali ke form login dengan pesan error
            header("Location: index.php?error=" . urlencode("Nama atau NIM salah / tidak cocok!"));
            exit();
        }
    }
}
