<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- // alfin670.php - Form Booking oleh Alfin, NIM: ...670
// Method: POST via AJAX, output di #result670 -->


<?php
// Handler AJAX POST untuk alfin670.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax670'])) {
    echo "MASUK PHP <br>";
    $pengguna  = htmlspecialchars(trim($_POST['pengguna670'] ?? ''));
    $telepon   = htmlspecialchars(trim($_POST['telepon670'] ?? ''));
    $paket     = htmlspecialchars(trim($_POST['paket670'] ?? ''));
    $tanggal   = htmlspecialchars(trim($_POST['tanggal670'] ?? ''));
    $jam       = htmlspecialchars(trim($_POST['jamplay670'] ?? ''));
    $durasi    = (int)($_POST['durasi670'] ?? 0);
    $controller = isset($_POST['controller670']) ? implode(', ', array_map('htmlspecialchars', $_POST['controller670'])) : 'Tidak dipilih';

    // Hitung estimasi harga
    $hargaPerJam = 0;
    if (strpos($paket, 'PS4 Regular') !== false) $hargaPerJam = 8000;
    elseif (strpos($paket, 'PS5 Standard') !== false) $hargaPerJam = 10000;
    elseif (strpos($paket, 'VIP Room') !== false) $hargaPerJam = 15000;
    $total = $hargaPerJam * $durasi;

    if ($pengguna && $paket && $tanggal && $jam && $durasi > 0) {
        // ==== Simpan data ke session supaya langsung muncul di Daftar Booking ====
        if (!isset($_SESSION['riwayat670'])) {
            $_SESSION['riwayat670'] = [];
        }
        array_unshift($_SESSION['riwayat670'], [
            'pengguna' => $pengguna,
            'telepon'  => $telepon,
            'paket'    => $paket,
            'tanggal'  => $tanggal,
            'durasi'   => $durasi . ' Jam'
        ]);

        echo '<div class="resultsuccess670">';
        echo '<h4>✅ Booking Berhasil!</h4>';
        echo '<div class="resultgrid670">';
        echo '<span>👤 Nama</span><strong>' . $pengguna . '</strong>';
        echo '<span>📱 Telepon</span><strong>' . $telepon . '</strong>';
        echo '<span>🎮 Paket</span><strong>' . $paket . '</strong>';
        echo '<span>📅 Tanggal</span><strong>' . date('d M Y', strtotime($tanggal)) . '</strong>';
        echo '<span>⏰ Jam</span><strong>' . $jam . ' WIB</strong>';
        echo '<span>⌛ Durasi</span><strong>' . $durasi . ' Jam</strong>';
        echo '<span>🕹️ Controller</span><strong>' . $controller . '</strong>';
        echo '<span>💰 Total</span><strong>Rp ' . number_format($total, 0, ',', '.') . '</strong>';
        echo '</div>';
        echo '<p class="resultmsg670">Terima kasih! Kami akan konfirmasi via WhatsApp ke nomor <b>' . $telepon . '</b>.</p>';
        echo '</div>';
    } else {
        echo '<div class="resulterror670">❌ Semua field wajib diisi dengan benar!</div>';
    }
    exit;
}

// ==================================================================
// ==== Class OOP (Booking670, DetailBooking670) & tampilan
// ==== "Daftar Booking" SUDAH DIPINDAH ke file terpisah:
// ==== alfin670_riwayat.php - agar layout riwayat terpisah dari form.
// ==================================================================
?>

<link rel="stylesheet" href="alfin670.css">

<div class="formwrapper670">

    <form id="formBooking670" autocomplete="off">
        <div class="formgroup670">
            <label class="formlabel670" for="pengguna670">👤 Nama Penyewa</label>
            <input 
                type="text" 
                id="pengguna670"
                class="forminput670" 
                name="pengguna670" 
                placeholder="Masukkan nama lengkap"
                required
            >
        </div>

        <div class="formgroup670">
            <label class="formlabel670" for="telepon670">📱 Nomor Telepon</label>
            <input 
                type="tel" 
                id="telepon670"
                class="forminput670" 
                name="telepon670" 
                placeholder="08xx-xxxx-xxxx"
                required
            >
        </div>

        <div class="formgroup670">
            <label class="formlabel670" for="paket670">🎮 Pilih Paket</label>
            <select id="paket670" class="formselect670" name="paket670" required>
                <option value="">-- Pilih Paket --</option>
                <option value="PS4 Regular - Rp 8.000/jam">PS4 Regular - Rp 8.000/jam</option>
                <option value="PS5 Standard - Rp 10.000/jam">PS5 Standard - Rp 10.000/jam</option>
                <option value="VIP Room - Rp 15.000/jam">VIP Room - Rp 15.000/jam</option>
            </select>
        </div>

        <div class="formrow670">
            <div class="formgroup670">
                <label class="formlabel670" for="tanggal670">📅 Tanggal</label>
                <input 
                    type="date" 
                    id="tanggal670"
                    class="forminput670" 
                    name="tanggal670" 
                    required
                >
            </div>
            <div class="formgroup670">
                <label class="formlabel670" for="jamplay670">⏰ Jam Mulai</label>
                <input 
                    type="time" 
                    id="jamplay670"
                    class="forminput670" 
                    name="jamplay670" 
                    required
                >
            </div>
        </div>

        <div class="formgroup670">
            <label class="formlabel670" for="durasi670">⌛ Durasi (jam)</label>
            <input 
                type="number" 
                id="durasi670"
                class="forminput670" 
                name="durasi670" 
                placeholder="Berapa jam?"
                min="1" max="12"
                required
            >
        </div>

        <div class="formgroup670">
            <label class="formlabel670">🎮 Pilih Controller</label>
            <div class="formcheckgroup670">
                <label class="formcheck670">
                    <input type="checkbox" name="controller670[]" value="DualSense"> DualSense
                </label>
                <label class="formcheck670">
                    <input type="checkbox" name="controller670[]" value="DualShock 4"> DualShock 4
                </label>
            </div>
        </div>

        <button type="submit" class="formbtn670" id="btnSubmit670">
            <span class="btntext670">🎮 Booking Sekarang</span>
            <span class="btnloading670" style="display:none">⏳ Memproses...</span>
        </button>
    </form>

    <!-- OUTPUT RESULT -->
    <div id="result670" class="formresult670" style="display:none"></div>
</div>

<script>
$(document).ready(function() {
    $('#formBooking670').on('submit', function(e) {
        e.preventDefault();
        console.log("SUBMIT KE-TRIGGER");
        var $form670 = $(this);

        // Toggle loading state
        $('#btnSubmit670 .btntext670').hide();
        $('#btnSubmit670 .btnloading670').show();
        $('#btnSubmit670').prop('disabled', true);

        var formData = $form670.serialize();

        // Simpan data form SEBELUM dikirim, dipakai untuk menambah baris riwayat baru
        var namaBaru    = $('#pengguna670').val();
        var teleponBaru = $('#telepon670').val();
        var paketBaru   = $('#paket670').val();
        var tanggalBaru = $('#tanggal670').val();
        var durasiBaru  = $('#durasi670').val();

        $.ajax({
            url: 'alfin670.php',
            method: 'POST',
            data: formData + '&ajax670=1',
            dataType: 'html',
            success: function(response) {
                $('#result670').html(response).fadeIn(400);

                // Jika berhasil, tambahkan langsung ke Daftar Booking tanpa reload
                if (response.indexOf('resultsuccess670') !== -1) {
                    var liBaru = '<li><div class="riwayatcard670">'
                        + '<div class="riwayatrow670"><span class="riwayatlabel670">👤 Nama</span><strong class="riwayatvalue670">' + namaBaru + '</strong></div>'
                        + '<div class="riwayatrow670"><span class="riwayatlabel670">📱 Telepon</span><strong class="riwayatvalue670">' + teleponBaru + '</strong></div>'
                        + '<div class="riwayatrow670"><span class="riwayatlabel670">🎮 Paket</span><strong class="riwayatvalue670">' + paketBaru + '</strong></div>'
                        + '<div class="riwayatrow670"><span class="riwayatlabel670">📅 Tanggal</span><strong class="riwayatvalue670">' + tanggalBaru + '</strong></div>'
                        + '<div class="riwayatrow670"><span class="riwayatlabel670">⌛ Durasi</span><strong class="riwayatvalue670">' + durasiBaru + ' Jam</strong></div>'
                        + '</div></li>';
                    $('#riwayatList670').prepend(liBaru);
                    $form670[0].reset();
                }

                $('html, body').animate({
                    scrollTop: $('#result670').offset().top - 100
                }, 400);
            },
            error: function() {
                $('#result670').html('<div class="resulterror670">❌ Terjadi kesalahan. Coba lagi.</div>').fadeIn(400);
            },
            complete: function() {
                $('#btnSubmit670 .btntext670').show();
                $('#btnSubmit670 .btnloading670').hide();
                $('#btnSubmit670').prop('disabled', false);
            }
        });
    });
});
</script>
