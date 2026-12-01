<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- adam668_riwayat.php - LAYOUT TERPISAH untuk Riwayat Sewa (Adam, NIM: ...668)
// File ini dipisah dari adam668.php (form) supaya riwayat sewa
// punya layout sendiri, terpisah dari form input.
// Style TIDAK diubah - tetap memakai class yang sama persis dari adam668.css
// (.oopdemo668, .riwayatcard668, dst) supaya tampilannya identik seperti sebelumnya. -->

<?php
// ==================================================================
// ==== TUGAS OOP: Class Turunan, Encapsulation, array_push
// ==== (dipindahkan dari adam668.php, logic tidak diubah)
// ==================================================================

// Class induk (parent) - properti & constructor sesuai 3 digit akhir NIM (668)
class Sewa668 {
    protected $pengguna668;
    protected $email668;
    protected $konsol668;
    protected $game668;
    protected $durasi668;

    public function __construct($pengguna668, $email668, $konsol668, $game668, $durasi668) {
        $this->pengguna668 = $pengguna668;
        $this->email668    = $email668;
        $this->konsol668   = $konsol668;
        $this->game668     = $game668;
        $this->durasi668   = $durasi668;
    }
}

// Class turunan (child/inheritance) dari Sewa668
class DetailSewa668 extends Sewa668 {
    protected $riwayat668 = [];

    // method protected: hanya bisa diakses dari dalam class ini atau class turunannya
    protected function tambahDataDummy668() {
        // Data awal (dummy) hanya diisi sekali saja, sebelum ada data session
        if (!isset($_SESSION['riwayat668'])) {
            $_SESSION['riwayat668'] = [];
            array_push($_SESSION['riwayat668'], [
                'pengguna' => 'Budi Santoso',
                'email'    => 'budi@contoh.com',
                'konsol'   => 'PlayStation 5',
                'game'     => 'FIFA 24',
                'durasi'   => '3 Jam'
            ]);
            array_push($_SESSION['riwayat668'], [
                'pengguna' => 'Siti Aminah',
                'email'    => 'siti@contoh.com',
                'konsol'   => 'PS5 + VR',
                'game'     => 'Beat Saber',
                'durasi'   => '1 Jam'
            ]);
        }

        // Riwayat berasal dari session, jadi data yang baru
        // disubmit lewat form di adam668.php ikut tersimpan
        // dan tetap muncul walau halaman di-refresh.
        $this->riwayat668 = $_SESSION['riwayat668'];
        return $this->riwayat668;
    }

    // method public: pintu akses untuk memanggil method protected di atas
    public function tampilkanRiwayat668() {
        $data = $this->tambahDataDummy668();
        $output = '<div class="oopdemo668"><h4>📋 Riwayat Sewa (Demo OOP - array_push)</h4><ul id="riwayatList668">';
        foreach ($data as $item) {
            // Setiap data riwayat dibuatkan "tempat" tersendiri (kartu) berisi baris-baris terpisah
            $output .= '<li>';
            $output .= '<div class="riwayatcard668">';
            $output .= '<div class="riwayatrow668"><span class="riwayatlabel668">👤 Penyewa</span><strong class="riwayatvalue668">' . $item['pengguna'] . '</strong></div>';
            $output .= '<div class="riwayatrow668"><span class="riwayatlabel668">✉️ Email</span><strong class="riwayatvalue668">' . $item['email'] . '</strong></div>';
            $output .= '<div class="riwayatrow668"><span class="riwayatlabel668">🎯 Konsol</span><strong class="riwayatvalue668">' . $item['konsol'] . '</strong></div>';
            $output .= '<div class="riwayatrow668"><span class="riwayatlabel668">🕹️ Game</span><strong class="riwayatvalue668">' . $item['game'] . '</strong></div>';
            $output .= '<div class="riwayatrow668"><span class="riwayatlabel668">⌛ Durasi</span><strong class="riwayatvalue668">' . $item['durasi'] . '</strong></div>';
            $output .= '</div>';
            $output .= '</li>';
        }
        $output .= '</ul></div>';
        return $output;
    }
}

// Membuat object dari class turunan.
// Catatan: PHP tidak mengizinkan nama variabel diawali angka,
// jadi prefix "668" ditulis setelah underscore ($_668obj) agar tetap valid.
$_668obj = new DetailSewa668('Adam', 'adam@contoh.com', 'PlayStation 5', 'Mobile Legends', 2);
$outputRiwayat668 = $_668obj->tampilkanRiwayat668();
?>

<?php echo $outputRiwayat668; ?>
