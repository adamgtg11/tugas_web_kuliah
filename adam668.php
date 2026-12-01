<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- adam668.php - Form Sewa PS oleh Adam, NIM: ...668
// Method: POST via AJAX, output di #result668 -->


<?php
// Handler AJAX POST untuk adam668.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax668'])) {
    $pengguna = htmlspecialchars(trim($_POST['pengguna668'] ?? ''));
    $email    = htmlspecialchars(trim($_POST['email668'] ?? ''));
    $konsol   = htmlspecialchars(trim($_POST['konsol668'] ?? ''));
    $game     = htmlspecialchars(trim($_POST['game668'] ?? 'Bebas'));
    $durasi   = (int)($_POST['durasi668'] ?? 2);
    $catatan  = htmlspecialchars(trim($_POST['catatan668'] ?? '-'));
    $bayar    = htmlspecialchars(trim($_POST['bayar668'] ?? ''));

    // Hitung estimasi harga
    $hargaPerJam = 0;
    if (strpos($konsol, 'PS5 + VR') !== false) $hargaPerJam = 20000;
    elseif (strpos($konsol, 'PlayStation 5') !== false) $hargaPerJam = 10000;
    elseif (strpos($konsol, 'PlayStation 4') !== false) $hargaPerJam = 8000;
    $total = $hargaPerJam * $durasi;
    $kodeBooking = 'RPS-' . strtoupper(substr($pengguna, 0, 3)) . '-' . rand(1000, 9999);

    if ($pengguna && $email && $konsol && $bayar) {
        // ==== Simpan data ke session supaya langsung muncul di Riwayat Sewa ====
        if (!isset($_SESSION['riwayat668'])) {
            $_SESSION['riwayat668'] = [];
        }
        array_unshift($_SESSION['riwayat668'], [
            'pengguna' => $pengguna,
            'email'    => $email,
            'konsol'   => $konsol,
            'game'     => $game,
            'durasi'   => $durasi . ' Jam'
        ]);

        echo '<div class="resultsuccess668">';
        echo '<div class="resultbadge668">✅ Sewa Dikonfirmasi!</div>';
        echo '<div class="resultcode668">Kode: <strong>' . $kodeBooking . '</strong></div>';
        echo '<div class="resultlist668">';
        echo '<div class="resultrow668"><span>👤 Penyewa</span><strong>' . $pengguna . '</strong></div>';
        echo '<div class="resultrow668"><span>✉️ Email</span><strong>' . $email . '</strong></div>';
        echo '<div class="resultrow668"><span>🎯 Konsol</span><strong>' . $konsol . '</strong></div>';
        echo '<div class="resultrow668"><span>🕹️ Game</span><strong>' . $game . '</strong></div>';
        echo '<div class="resultrow668"><span>⌛ Durasi</span><strong>' . $durasi . ' Jam</strong></div>';
        echo '<div class="resultrow668"><span>💳 Bayar</span><strong>' . $bayar . '</strong></div>';
        echo '<div class="resultrow668"><span>💰 Estimasi</span><strong>Rp ' . number_format($total, 0, ',', '.') . '</strong></div>';
        if ($catatan !== '-') echo '<div class="resultrow668"><span>📝 Catatan</span><strong>' . $catatan . '</strong></div>';
        echo '</div>';
        echo '<p class="resultmsg668">Konfirmasi dikirim ke <b>' . $email . '</b>. Tunjukkan kode booking saat tiba.</p>';
        echo '</div>';
    } else {
        echo '<div class="resulterror668">❌ Lengkapi semua field yang wajib diisi!</div>';
    }
    exit;
}

// ==================================================================
// ==== Class OOP (Sewa668, DetailSewa668) & tampilan
// ==== "Riwayat Sewa" SUDAH DIPINDAH ke file terpisah:
// ==== adam668_riwayat.php - agar layout riwayat terpisah dari form.
// ==================================================================
?>

<link rel="stylesheet" href="adam668.css">

<div class="formwrapper668">

    <form id="formSewa668" autocomplete="off">

        <div class="formgroup668">
            <label class="formlabel668" for="pengguna668">👤 Nama Penyewa</label>
            <input 
                type="text" 
                id="pengguna668"
                class="forminput668" 
                name="pengguna668" 
                placeholder="Nama Anda"
                required
            >
        </div>

        <div class="formgroup668">
            <label class="formlabel668" for="email668">✉️ Email</label>
            <input 
                type="email" 
                id="email668"
                class="forminput668" 
                name="email668" 
                placeholder="email@contoh.com"
                required
            >
        </div>

        <div class="formgroup668">
            <label class="formlabel668">🎯 Jenis Konsol</label>
            <div class="formradiogroup668">
                <label class="formradio668">
                    <input type="radio" name="konsol668" value="PlayStation 4" required>
                    <span class="radiobox668">PS4</span>
                </label>
                <label class="formradio668">
                    <input type="radio" name="konsol668" value="PlayStation 5">
                    <span class="radiobox668">PS5</span>
                </label>
                <label class="formradio668">
                    <input type="radio" name="konsol668" value="PS5 + VR">
                    <span class="radiobox668">PS5 + VR</span>
                </label>
            </div>
        </div>

        <div class="formgroup668">
            <label class="formlabel668" for="game668">🕹️ Request Game</label>
            <input 
                type="text" 
                id="game668"
                class="forminput668" 
                name="game668" 
                placeholder="Judul game yang ingin dimainkan"
            >
        </div>

        <div class="formgroup668">
            <label class="formlabel668" for="durasi668">⌛ Durasi Sewa (jam)</label>
            <div class="formrange668">
                <input 
                    type="range" 
                    id="durasi668"
                    class="formrangeinput668" 
                    name="durasi668" 
                    min="1" max="12" value="2"
                    oninput="updateDurasi668(this.value)"
                >
                <span class="formrangevalue668" id="durasivalue668">2 Jam</span>
            </div>
        </div>

        <div class="formgroup668">
            <label class="formlabel668" for="catatan668">📝 Catatan Tambahan</label>
            <textarea 
                id="catatan668"
                class="formtextarea668" 
                name="catatan668" 
                placeholder="Ada permintaan khusus? Tuliskan di sini..."
                rows="3"
            ></textarea>
        </div>

        <div class="formgroup668">
            <label class="formlabel668" for="bayar668">💳 Metode Pembayaran</label>
            <select id="bayar668" class="formselect668" name="bayar668" required>
                <option value="">-- Pilih Metode --</option>
                <option value="Tunai (Cash)">Tunai (Cash)</option>
                <option value="Transfer Bank">Transfer Bank</option>
                <option value="QRIS / E-Wallet">QRIS / E-Wallet</option>
                <option value="OVO / GoPay">OVO / GoPay</option>
            </select>
        </div>

        <button type="submit" class="formbtn668" id="btnSubmit668">
            <span class="btntext668">🕹️ Konfirmasi Sewa</span>
            <span class="btnloading668" style="display:none">⏳ Memproses...</span>
        </button>
    </form>

    <!-- OUTPUT RESULT -->
    <div id="result668" class="formresult668" style="display:none"></div>
</div>

<script>
function updateDurasi668(val) {
    $('#durasivalue668').text(val + ' Jam');
}

$(document).ready(function() {
    $('#formSewa668').on('submit', function(e) {
        e.preventDefault();
        var $form668 = $(this);

        $('#btnSubmit668 .btntext668').hide();
        $('#btnSubmit668 .btnloading668').show();
        $('#btnSubmit668').prop('disabled', true);

        var formData = $form668.serialize();

        // Simpan data form SEBELUM dikirim, dipakai untuk menambah baris riwayat baru
        var namaBaru    = $('#pengguna668').val();
        var emailBaru   = $('#email668').val();
        var konsolBaru  = $('input[name="konsol668"]:checked').val();
        var gameBaru    = $('#game668').val() || 'Bebas';
        var durasiBaru  = $('#durasivalue668').text();

        $.ajax({
            url: 'adam668.php',
            method: 'POST',
            data: formData + '&ajax668=1',
            dataType: 'html',
            success: function(response) {
                $('#result668').html(response).fadeIn(400);

                // Jika berhasil, tambahkan langsung ke daftar Riwayat Sewa tanpa reload
                if (response.indexOf('resultsuccess668') !== -1) {
                    var liBaru = '<li><div class="riwayatcard668">'
                        + '<div class="riwayatrow668"><span class="riwayatlabel668">👤 Penyewa</span><strong class="riwayatvalue668">' + namaBaru + '</strong></div>'
                        + '<div class="riwayatrow668"><span class="riwayatlabel668">✉️ Email</span><strong class="riwayatvalue668">' + emailBaru + '</strong></div>'
                        + '<div class="riwayatrow668"><span class="riwayatlabel668">🎯 Konsol</span><strong class="riwayatvalue668">' + konsolBaru + '</strong></div>'
                        + '<div class="riwayatrow668"><span class="riwayatlabel668">🕹️ Game</span><strong class="riwayatvalue668">' + gameBaru + '</strong></div>'
                        + '<div class="riwayatrow668"><span class="riwayatlabel668">⌛ Durasi</span><strong class="riwayatvalue668">' + durasiBaru + '</strong></div>'
                        + '</div></li>';
                    $('#riwayatList668').prepend(liBaru);
                    $form668[0].reset();
                }

                $('html, body').animate({
                    scrollTop: $('#result668').offset().top - 100
                }, 400);
            },
            error: function() {
                $('#result668').html('<div class="resulterror668">❌ Terjadi kesalahan. Coba lagi.</div>').fadeIn(400);
            },
            complete: function() {
                $('#btnSubmit668 .btntext668').show();
                $('#btnSubmit668 .btnloading668').hide();
                $('#btnSubmit668').prop('disabled', false);
            }
        });
    });
});
</script>
