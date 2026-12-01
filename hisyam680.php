<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!--//hisyam680.php - Form Feedback oleh Hisyam, NIM: ...680
// Method: POST via AJAX, output di #result680-->

<?php
// Handler AJAX POST untuk hisyam680.php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax680'])) {
    $pengguna    = htmlspecialchars(trim($_POST['pengguna680'] ?? ''));
    $kunjungan   = htmlspecialchars(trim($_POST['kunjungan680'] ?? ''));
    $konsol      = htmlspecialchars(trim($_POST['konsolpakai680'] ?? ''));
    $rating      = (int)($_POST['rating680'] ?? 0);
    $saran       = htmlspecialchars(trim($_POST['saran680'] ?? '-'));
    $rekomendasi = htmlspecialchars(trim($_POST['rekomendasi680'] ?? '-'));
    $aspek       = isset($_POST['aspek680']) ? implode(', ', array_map('htmlspecialchars', $_POST['aspek680'])) : 'Tidak dipilih';

    $bintang = str_repeat('⭐', $rating);
    $ratingLabels = ['', 'Sangat Buruk', 'Kurang Baik', 'Cukup', 'Baik', 'Sangat Baik'];
    $ratingText = $ratingLabels[$rating] ?? '';

    if ($pengguna && $konsol && $rating > 0) {
        // ==== Simpan data ke session supaya langsung muncul di Daftar Feedback ====
        if (!isset($_SESSION['riwayat680'])) {
            $_SESSION['riwayat680'] = [];
        }
        array_unshift($_SESSION['riwayat680'], [
            'pengguna'  => $pengguna,
            'kunjungan' => $kunjungan ?: date('Y-m-d'),
            'konsol'    => $konsol,
            'rating'    => $rating,
            'saran'     => $saran
        ]);

        echo '<div class="resultsuccess680">';
        echo '<div class="resultbadge680">🙏 Terima Kasih Atas Feedback Anda!</div>';
        echo '<div class="resultrating680">' . $bintang . ' <span>' . $ratingText . '</span></div>';
        echo '<div class="resultlist680">';
        echo '<div class="resultrow680"><span>👤 Nama</span><strong>' . $pengguna . '</strong></div>';
        if ($kunjungan) echo '<div class="resultrow680"><span>📅 Kunjungan</span><strong>' . date('d M Y', strtotime($kunjungan)) . '</strong></div>';
        echo '<div class="resultrow680"><span>🎮 Konsol</span><strong>' . $konsol . '</strong></div>';
        echo '<div class="resultrow680"><span>✅ Puas Dengan</span><strong>' . $aspek . '</strong></div>';
        echo '<div class="resultrow680"><span>🔄 Rekomendasi</span><strong>' . $rekomendasi . '</strong></div>';
        if ($saran !== '-') echo '<div class="resultrow680 resultrow-full680"><span>💬 Saran</span><strong>' . $saran . '</strong></div>';
        echo '</div>';
        echo '<p class="resultmsg680">Feedback Anda sangat berarti bagi kami untuk terus berkembang! 💙</p>';
        echo '</div>';
    } else {
        echo '<div class="resulterror680">❌ Nama, konsol, dan rating wajib diisi!</div>';
    }
    exit;
}

// ==================================================================
// ==== Class OOP (Feedback680, DetailFeedback680) & tampilan
// ==== "Daftar Feedback" SUDAH DIPINDAH ke file terpisah:
// ==== hisyam680_riwayat.php - agar layout riwayat terpisah dari form.
// ==================================================================
?>

<link rel="stylesheet" href="hisyam680.css">

<div class="formwrapper680">

    <form id="formFeedback680" autocomplete="off">

        <div class="formgroup680">
            <label class="formlabel680" for="pengguna680">👤 Nama Anda</label>
            <input 
                type="text" 
                id="pengguna680"
                class="forminput680" 
                name="pengguna680" 
                placeholder="Nama lengkap"
                required
            >
        </div>

        <div class="formgroup680">
            <label class="formlabel680" for="kunjungan680">📅 Tanggal Kunjungan</label>
            <input 
                type="date" 
                id="kunjungan680"
                class="forminput680" 
                name="kunjungan680" 
                required
            >
        </div>

        <div class="formgroup680">
            <label class="formlabel680" for="konsolpakai680">🎮 Konsol Yang Dipakai</label>
            <select id="konsolpakai680" class="formselect680" name="konsolpakai680" required>
                <option value="">-- Pilih Konsol --</option>
                <option value="PlayStation 4">PlayStation 4</option>
                <option value="PlayStation 5">PlayStation 5</option>
                <option value="PS5 + VR">PS5 + VR</option>
                <option value="VIP Room">VIP Room</option>
            </select>
        </div>

        <div class="formgroup680">
            <label class="formlabel680">⭐ Rating Keseluruhan</label>
            <div class="formstargroup680" id="starGroup680">
                <span class="formstar680" data-val="1" onclick="setRating680(1)">★</span>
                <span class="formstar680" data-val="2" onclick="setRating680(2)">★</span>
                <span class="formstar680" data-val="3" onclick="setRating680(3)">★</span>
                <span class="formstar680" data-val="4" onclick="setRating680(4)">★</span>
                <span class="formstar680" data-val="5" onclick="setRating680(5)">★</span>
            </div>
            <input type="hidden" name="rating680" id="rating680" value="">
            <span class="formratinglabel680" id="ratingLabel680">Klik bintang untuk memberi rating</span>
        </div>

        <div class="formgroup680">
            <label class="formlabel680">✅ Aspek Yang Memuaskan</label>
            <div class="formcheckgroup680">
                <label class="formcheck680">
                    <input type="checkbox" name="aspek680[]" value="Kebersihan"> Kebersihan
                </label>
                <label class="formcheck680">
                    <input type="checkbox" name="aspek680[]" value="Pelayanan"> Pelayanan
                </label>
                <label class="formcheck680">
                    <input type="checkbox" name="aspek680[]" value="Kualitas Konsol"> Kualitas Konsol
                </label>
                <label class="formcheck680">
                    <input type="checkbox" name="aspek680[]" value="Harga"> Harga
                </label>
                <label class="formcheck680">
                    <input type="checkbox" name="aspek680[]" value="Koleksi Game"> Koleksi Game
                </label>
            </div>
        </div>

        <div class="formgroup680">
            <label class="formlabel680" for="saran680">💬 Saran & Masukan</label>
            <textarea 
                id="saran680"
                class="formtextarea680" 
                name="saran680" 
                placeholder="Ceritakan pengalaman bermain Anda di RentaPS..."
                rows="4"
            ></textarea>
        </div>

        <div class="formgroup680">
            <label class="formlabel680">🔄 Rekomendasikan ke Teman?</label>
            <div class="formradiogroup680">
                <label class="formradio680">
                    <input type="radio" name="rekomendasi680" value="Ya, Pasti!">
                    <span class="radiobox680">👍 Ya, Pasti!</span>
                </label>
                <label class="formradio680">
                    <input type="radio" name="rekomendasi680" value="Mungkin">
                    <span class="radiobox680">🤔 Mungkin</span>
                </label>
                <label class="formradio680">
                    <input type="radio" name="rekomendasi680" value="Tidak">
                    <span class="radiobox680">👎 Tidak</span>
                </label>
            </div>
        </div>

        <button type="submit" class="formbtn680" id="btnSubmit680">
            <span class="btntext680">👑 Kirim Feedback</span>
            <span class="btnloading680" style="display:none">⏳ Mengirim...</span>
        </button>
    </form>

    <!-- OUTPUT RESULT -->
    <div id="result680" class="formresult680" style="display:none"></div>
</div>

<script>
var currentRating680 = 0;
var ratingLabels680 = ['', 'Sangat Buruk 😞', 'Kurang Baik 😕', 'Cukup 😐', 'Baik 😊', 'Sangat Baik! 🤩'];

function setRating680(val) {
    currentRating680 = val;
    $('#rating680').val(val);
    $('#ratingLabel680').text(ratingLabels680[val]);
    $('.formstar680').each(function() {
        if (parseInt($(this).data('val')) <= val) {
            $(this).addClass('active680');
        } else {
            $(this).removeClass('active680');
        }
    });
}

function bintangJS680(n) {
    return '⭐'.repeat(n);
}

$(document).ready(function() {
    // Star hover effects
    $('.formstar680').on('mouseenter', function() {
        var hoverVal = parseInt($(this).data('val'));
        $('.formstar680').each(function() {
            if (parseInt($(this).data('val')) <= hoverVal) {
                $(this).addClass('hover680');
            } else {
                $(this).removeClass('hover680');
            }
        });
    }).on('mouseleave', function() {
        $('.formstar680').removeClass('hover680');
    });

    $('#formFeedback680').on('submit', function(e) {
        e.preventDefault();

        if (!$('#rating680').val()) {
            alert('⭐ Mohon berikan rating terlebih dahulu!');
            return;
        }

        var $form680 = $(this);

        $('#btnSubmit680 .btntext680').hide();
        $('#btnSubmit680 .btnloading680').show();
        $('#btnSubmit680').prop('disabled', true);

        var formData = $form680.serialize();

        // Simpan data form SEBELUM dikirim, dipakai untuk menambah baris riwayat baru
        var namaBaru      = $('#pengguna680').val();
        var kunjunganBaru = $('#kunjungan680').val();
        var konsolBaru    = $('#konsolpakai680').val();
        var ratingBaru    = parseInt($('#rating680').val(), 10) || 0;
        var saranBaru     = $('#saran680').val() || '-';

        $.ajax({
            url: 'hisyam680.php',
            method: 'POST',
            data: formData + '&ajax680=1',
            dataType: 'html',
            success: function(response) {
                $('#result680').html(response).fadeIn(400);

                // Jika berhasil, tambahkan langsung ke Daftar Feedback tanpa reload
                if (response.indexOf('resultsuccess680') !== -1) {
                    var liBaru = '<li><div class="riwayatcard680">'
                        + '<div class="riwayatrow680"><span class="riwayatlabel680">👤 Nama</span><strong class="riwayatvalue680">' + namaBaru + '</strong></div>'
                        + '<div class="riwayatrow680"><span class="riwayatlabel680">📅 Kunjungan</span><strong class="riwayatvalue680">' + kunjunganBaru + '</strong></div>'
                        + '<div class="riwayatrow680"><span class="riwayatlabel680">🎮 Konsol</span><strong class="riwayatvalue680">' + konsolBaru + '</strong></div>'
                        + '<div class="riwayatrow680"><span class="riwayatlabel680">⭐ Rating</span><strong class="riwayatvalue680">' + bintangJS680(ratingBaru) + '</strong></div>'
                        + '<div class="riwayatrow680 riwayatrow-full680"><span class="riwayatlabel680">💬 Saran</span><strong class="riwayatvalue680 riwayatvalue-full680">' + saranBaru + '</strong></div>'
                        + '</div></li>';
                    $('#riwayatList680').prepend(liBaru);
                    $form680[0].reset();
                    setRating680(0);
                    $('.formstar680').removeClass('active680');
                    $('#ratingLabel680').text('Klik bintang untuk memberi rating');
                }

                $('html, body').animate({
                    scrollTop: $('#result680').offset().top - 100
                }, 400);
            },
            error: function() {
                $('#result680').html('<div class="resulterror680">❌ Terjadi kesalahan. Coba lagi.</div>').fadeIn(400);
            },
            complete: function() {
                $('#btnSubmit680 .btntext680').show();
                $('#btnSubmit680 .btnloading680').hide();
                $('#btnSubmit680').prop('disabled', false);
            }
        });
    });
});
</script>
