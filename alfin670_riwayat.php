<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- // alfin670_riwayat.php - LAYOUT TERPISAH untuk Daftar Booking (Alfin, NIM: ...670)
// File ini dipisah dari alfin670.php (form) supaya riwayat/daftar booking
// punya layout sendiri, terpisah dari form input.
// Style TIDAK diubah - tetap memakai class yang sama persis dari alfin670.css
// (.oopdemo670, .riwayatcard670, dst) supaya tampilannya identik seperti sebelumnya. -->

<?php
// ==================================================================
// ==== TUGAS OOP: Class Turunan, Encapsulation, array_push
// ==== (dipindahkan dari alfin670.php, logic tidak diubah)
// ==================================================================

// Class induk (parent) - properti & constructor sesuai 3 digit akhir NIM (670)
class Booking670 {
    protected $pengguna670;
    protected $telepon670;
    protected $paket670;
    protected $tanggal670;
    protected $durasi670;

    public function __construct($pengguna670, $telepon670, $paket670, $tanggal670, $durasi670) {
        $this->pengguna670 = $pengguna670;
        $this->telepon670  = $telepon670;
        $this->paket670    = $paket670;
        $this->tanggal670  = $tanggal670;
        $this->durasi670   = $durasi670;
    }
}

// Class turunan (child/inheritance) dari Booking670
class DetailBooking670 extends Booking670 {
    protected $daftarBooking670 = [];

    // method protected: hanya bisa diakses dari dalam class ini atau class turunannya
    protected function tambahDataDummy670() {
        // Data awal (dummy) hanya diisi sekali saja, sebelum ada data session
        if (!isset($_SESSION['riwayat670'])) {
            $_SESSION['riwayat670'] = [];
            array_push($_SESSION['riwayat670'], [
                'pengguna' => 'Rizky Ramadhan',
                'telepon'  => '0812-3456-7890',
                'paket'    => 'VIP Room - Rp 15.000/jam',
                'tanggal'  => '2026-07-05',
                'durasi'   => '4 Jam'
            ]);
            array_push($_SESSION['riwayat670'], [
                'pengguna' => 'Dewi Lestari',
                'telepon'  => '0899-8765-4321',
                'paket'    => 'PS4 Regular - Rp 8.000/jam',
                'tanggal'  => '2026-07-06',
                'durasi'   => '2 Jam'
            ]);
        }

        // Daftar booking berasal dari session, jadi data yang baru
        // disubmit lewat form di alfin670.php ikut tersimpan
        // dan tetap muncul walau halaman di-refresh.
        $this->daftarBooking670 = $_SESSION['riwayat670'];
        return $this->daftarBooking670;
    }

    // method public: pintu akses untuk memanggil method protected di atas
    public function tampilkanBooking670() {
        $data = $this->tambahDataDummy670();
        $output = '<div class="oopdemo670"><h4>📋 Daftar Booking (Demo OOP - array_push)</h4><ul id="riwayatList670">';
        foreach ($data as $item) {
            // Setiap data booking dibuatkan "tempat" tersendiri (kartu) berisi baris-baris terpisah
            $output .= '<li>';
            $output .= '<div class="riwayatcard670">';
            $output .= '<div class="riwayatrow670"><span class="riwayatlabel670">👤 Nama</span><strong class="riwayatvalue670">' . $item['pengguna'] . '</strong></div>';
            $output .= '<div class="riwayatrow670"><span class="riwayatlabel670">📱 Telepon</span><strong class="riwayatvalue670">' . $item['telepon'] . '</strong></div>';
            $output .= '<div class="riwayatrow670"><span class="riwayatlabel670">🎮 Paket</span><strong class="riwayatvalue670">' . $item['paket'] . '</strong></div>';
            $output .= '<div class="riwayatrow670"><span class="riwayatlabel670">📅 Tanggal</span><strong class="riwayatvalue670">' . $item['tanggal'] . '</strong></div>';
            $output .= '<div class="riwayatrow670"><span class="riwayatlabel670">⌛ Durasi</span><strong class="riwayatvalue670">' . $item['durasi'] . '</strong></div>';
            $output .= '</div>';
            $output .= '</li>';
        }
        $output .= '</ul></div>';
        return $output;
    }
}

// Membuat object dari class turunan.
// Catatan: PHP tidak mengizinkan nama variabel diawali angka,
// jadi prefix "670" ditulis setelah underscore ($_670obj) agar tetap valid.
$_670obj = new DetailBooking670('Alfin', '0813-1111-2222', 'PS5 Standard - Rp 10.000/jam', date('Y-m-d'), 3);
$outputBooking670 = $_670obj->tampilkanBooking670();
?>

<?php echo $outputBooking670; ?>
