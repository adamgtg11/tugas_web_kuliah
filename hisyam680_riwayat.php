<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- hisyam680_riwayat.php - LAYOUT TERPISAH untuk Daftar Feedback (Hisyam, NIM: ...680)
// File ini dipisah dari hisyam680.php (form) supaya daftar feedback
// punya layout sendiri, terpisah dari form input.
// Style TIDAK diubah - tetap memakai class yang sama persis dari hisyam680.css
// (.oopdemo680, .riwayatcard680, dst) supaya tampilannya identik seperti sebelumnya. -->

<?php
// ==================================================================
// ==== TUGAS OOP: Class Turunan, Encapsulation, array_push
// ==== (dipindahkan dari hisyam680.php, logic tidak diubah)
// ==================================================================

// Class induk (parent) - properti & constructor sesuai 3 digit akhir NIM (680)
class Feedback680 {
    protected $pengguna680;
    protected $kunjungan680;
    protected $konsol680;
    protected $rating680;
    protected $saran680;

    public function __construct($pengguna680, $kunjungan680, $konsol680, $rating680, $saran680) {
        $this->pengguna680  = $pengguna680;
        $this->kunjungan680 = $kunjungan680;
        $this->konsol680    = $konsol680;
        $this->rating680    = $rating680;
        $this->saran680     = $saran680;
    }
}

// Class turunan (child/inheritance) dari Feedback680
class DetailFeedback680 extends Feedback680 {
    protected $daftarFeedback680 = [];

    // method protected: hanya bisa diakses dari dalam class ini atau class turunannya
    protected function tambahDataDummy680() {
        // Data awal (dummy) hanya diisi sekali saja, sebelum ada data session
        if (!isset($_SESSION['riwayat680'])) {
            $_SESSION['riwayat680'] = [];
            array_push($_SESSION['riwayat680'], [
                'pengguna'  => 'Fajar Nugroho',
                'kunjungan' => '2026-06-20',
                'konsol'    => 'PS5 + VR',
                'rating'    => 5,
                'saran'     => 'Pelayanan ramah dan konsol lengkap'
            ]);
            array_push($_SESSION['riwayat680'], [
                'pengguna'  => 'Intan Permata',
                'kunjungan' => '2026-06-25',
                'konsol'    => 'VIP Room',
                'rating'    => 4,
                'saran'     => 'Tempat nyaman, harga agak mahal'
            ]);
        }

        // Daftar feedback berasal dari session, jadi data yang baru
        // disubmit lewat form di hisyam680.php ikut tersimpan
        // dan tetap muncul walau halaman di-refresh.
        $this->daftarFeedback680 = $_SESSION['riwayat680'];
        return $this->daftarFeedback680;
    }

    // method public: pintu akses untuk memanggil method protected di atas
    public function tampilkanFeedback680() {
        $data = $this->tambahDataDummy680();
        $output = '<div class="oopdemo680"><h4>📋 Daftar Feedback (Demo OOP - array_push)</h4><ul id="riwayatList680">';
        foreach ($data as $item) {
            // Setiap data feedback dibuatkan "tempat" tersendiri (kartu) berisi baris-baris terpisah
            $bintang = str_repeat('⭐', (int)$item['rating']);
            $output .= '<li>';
            $output .= '<div class="riwayatcard680">';
            $output .= '<div class="riwayatrow680"><span class="riwayatlabel680">👤 Nama</span><strong class="riwayatvalue680">' . $item['pengguna'] . '</strong></div>';
            $output .= '<div class="riwayatrow680"><span class="riwayatlabel680">📅 Kunjungan</span><strong class="riwayatvalue680">' . $item['kunjungan'] . '</strong></div>';
            $output .= '<div class="riwayatrow680"><span class="riwayatlabel680">🎮 Konsol</span><strong class="riwayatvalue680">' . $item['konsol'] . '</strong></div>';
            $output .= '<div class="riwayatrow680"><span class="riwayatlabel680">⭐ Rating</span><strong class="riwayatvalue680">' . $bintang . '</strong></div>';
            $output .= '<div class="riwayatrow680 riwayatrow-full680"><span class="riwayatlabel680">💬 Saran</span><strong class="riwayatvalue680 riwayatvalue-full680">' . $item['saran'] . '</strong></div>';
            $output .= '</div>';
            $output .= '</li>';
        }
        $output .= '</ul></div>';
        return $output;
    }
}

// Membuat object dari class turunan.
// Catatan: PHP tidak mengizinkan nama variabel diawali angka,
// jadi prefix "680" ditulis setelah underscore ($_680obj) agar tetap valid.
$_680obj = new DetailFeedback680('Hisyam', date('Y-m-d'), 'PlayStation 5', 5, 'Sangat puas dengan pelayanannya');
$outputFeedback680 = $_680obj->tampilkanFeedback680();
?>

<?php echo $outputFeedback680; ?>
