<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// ===== PROTEKSI LOGIN =====
// Website utama ini sekarang tersambung dengan sistem login (index.php + Login.php).
// Kalau belum login, paksa balik ke halaman login.
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: index.php");
    exit();
}
$namaUserLogin_kelompok3 = $_SESSION['nama'] ?? 'Pengguna';
?>

<!-- // kelompok3.php - Template Utama Rental PS Kelompok 3 -->

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RentalPS - Sewa PlayStation Terbaik | Kelompok 3</title>
    <link rel="stylesheet" href="kelompok3.css">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- jQuery & Bootstrap JS -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Rajdhani:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- CSS masing-masing form & riwayat (dipindah ke head supaya dijamin ter-load duluan, -->
    <!-- jadi tulisan Riwayat/Daftar di dalamnya pasti sudah bergaya & terlihat sejak awal render) -->
    <!-- Style TIDAK diubah sama sekali, hanya di-reuse untuk section Riwayat yang baru -->
    <link rel="stylesheet" href="alfin670.css">
    <link rel="stylesheet" href="adam668.css">
    <link rel="stylesheet" href="hisyam680.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbarkelompok3" id="navbarkelompok3">
    <div class="container">
        <div class="navbrand-kelompok3">
            <span class="logoicon-kelompok3">🎮</span>
            <span class="logotext-kelompok3">RentalPS</span>
        </div>
        <ul class="navmenu-kelompok3">
            <li><a href="#homekelompok3" class="navlink-kelompok3">Home</a></li>
            <li><a href="#layanankelompok3" class="navlink-kelompok3">Layanan</a></li>
            <li><a href="#gallerykelompok3" class="navlink-kelompok3">Gallery</a></li>
            <li><a href="#formkelompok3" class="navlink-kelompok3">Booking</a></li>
            <li><a href="#riwayatkelompok3" class="navlink-kelompok3">Riwayat</a></li>
            <li><a href="#kontakkelompok3" class="navlink-kelompok3">Kontak</a></li>
            <li><a href="proses_logout.php" class="navlink-kelompok3">👤 <?php echo htmlspecialchars($namaUserLogin_kelompok3); ?> | Logout</a></li>
        </ul>
        <div class="navtoggle-kelompok3" onclick="toggleMenu()">&#9776;</div>
    </div>
</nav>

<!-- ===== HERO / LANDING PAGE ===== -->
<section class="herokelompok3" id="homekelompok3">
    <div class="herobg-kelompok3"></div>
    <div class="heroparticles-kelompok3" id="heroparticleskelompok3"></div>
    <div class="container">
        <div class="herocontent-kelompok3">
            <div class="herobadge-kelompok3">⚡ KELOMPOK 3 - RENTAL PS PREMIUM</div>
            <h1 class="herotitle-kelompok3">
                Level Up Your<br>
                <span class="herohighlight-kelompok3">Gaming Experience</span>
            </h1>
            <p class="herodesc-kelompok3">
                Nikmati sensasi bermain PlayStation 4 & PS5 dengan setup terbaik.
                Harga terjangkau, fasilitas premium, dan pelayanan 24 jam non-stop!
            </p>
            <div class="herobtn-kelompok3">
                <a href="#formkelompok3" class="btnprimary-kelompok3">🎮 Booking Sekarang</a>
                <a href="#layanankelompok3" class="btnsecondary-kelompok3">Lihat Paket</a>
            </div>
            <div class="herostats-kelompok3">
                <div class="statitem-kelompok3">
                    <span class="statnum-kelompok3">50+</span>
                    <span class="statlabel-kelompok3">Unit PS</span>
                </div>
                <div class="statitem-kelompok3">
                    <span class="statnum-kelompok3">1000+</span>
                    <span class="statlabel-kelompok3">Pelanggan</span>
                </div>
                <div class="statitem-kelompok3">
                    <span class="statnum-kelompok3">24/7</span>
                    <span class="statlabel-kelompok3">Buka</span>
                </div>
                <div class="statitem-kelompok3">
                    <span class="statnum-kelompok3">100+</span>
                    <span class="statlabel-kelompok3">Game</span>
                </div>
            </div>
        </div>
        <div class="heroimage-kelompok3">
            <div class="pscard-kelompok3">
                <div class="pscardglow-kelompok3"></div>
                <div class="pscardinner-kelompok3">
                    <div class="pslogo-kelompok3">PS5</div>
                    <div class="psdetail-kelompok3">
                        <span>PlayStation 5</span>
                        <span class="psstatus-kelompok3">● Tersedia</span>
                    </div>
                    <div class="psprice-kelompok3">Rp 10.000<small>/jam</small></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== WRAPPER LAYOUT 3 KOLOM ===== -->
<div class="layout3kolom-kelompok3">

    <!-- SIDEBAR KIRI -->
    <aside class="sidebarkiri-kelompok3">
        <!-- Logo Produk/Jasa -->
        <div class="sidebarlogo-kelompok3">
            <div class="logops-kelompok3">🎮</div>
            <div class="logopsname-kelompok3">RentaPS</div>
            <div class="logopsdesc-kelompok3">Rental PlayStation Terbaik</div>
        </div>
        <!-- Menu Kiri -->
        <nav class="sidebarmenukiri-kelompok3">
            <div class="sidebarmenuhead-kelompok3">Menu Utama</div>
            <ul>
                <li><a href="#homekelompok3">🏠 Home</a></li>
                <li><a href="#layanankelompok3">🎮 Paket Sewa</a></li>
                <li><a href="#gallerykelompok3">🖼️ Gallery Game</a></li>
                <li><a href="#formkelompok3">📋 Booking Online</a></li>
                <li><a href="#riwayatkelompok3">🗂️ Riwayat</a></li>
                <li><a href="#kontakkelompok3">📞 Kontak</a></li>
            </ul>
        </nav>
    </aside>

    <!-- KONTEN TENGAH -->
    <main class="contentutama-kelompok3">

<!-- ===== LAYANAN / PAKET ===== -->
<section class="layanankelompok3" id="layanankelompok3">
    <div class="container">
        <div class="sectiontitle-kelompok3">
            <div class="sectionbadge-kelompok3">PAKET KAMI</div>
            <h2>Pilih Paket <span class="textaccent-kelompok3">Terbaik</span> Untuk Kamu</h2>
            <p>Berbagai pilihan paket dengan harga yang bersahabat</p>
        </div>
        <div class="row g-4 mt-2">
            <div class="col-md-4">
                <div class="paketcard-kelompok3">
                    <div class="paketicon-kelompok3">🎮</div>
                    <div class="pakettipe-kelompok3">PS4 Regular</div>
                    <div class="paketharga-kelompok3">Rp 8.000<span>/jam</span></div>
                    <ul class="paketfitur-kelompok3">
                        <li>✔ 1 Controller</li>
                        <li>✔ Akses 50+ Game</li>
                        <li>✔ TV 32 Inch Full HD</li>
                        <li>✔ Snack Gratis</li>
                        <li>✔ WiFi Kencang</li>
                    </ul>
                    <a href="#formkelompok3" class="btnpaket-kelompok3">Pilih Paket</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="paketcard-kelompok3 paketfeatured-kelompok3">
                    <div class="pakettag-kelompok3">🔥 TERPOPULER</div>
                    <div class="paketicon-kelompok3">🕹️</div>
                    <div class="pakettipe-kelompok3">PS5 Standard</div>
                    <div class="paketharga-kelompok3">Rp 10.000<span>/jam</span></div>
                    <ul class="paketfitur-kelompok3">
                        <li>✔ 2 Controller DualSense</li>
                        <li>✔ Akses 100+ Game</li>
                        <li>✔ TV 55 Inch 4K HDR</li>
                        <li>✔ Snack + Minuman Gratis</li>
                        <li>✔ Headset Gaming</li>
                    </ul>
                    <a href="#formkelompok3" class="btnpaket-kelompok3">Pilih Paket</a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="paketcard-kelompok3">
                    <div class="paketicon-kelompok3">👑</div>
                    <div class="pakettipe-kelompok3">VIP Room</div>
                    <div class="paketharga-kelompok3">Rp 15.000<span>/jam</span></div>
                    <ul class="paketfitur-kelompok3">
                        <li>✔ 4 Controller DualSense</li>
                        <li>✔ Akses 100+ Game</li>
                        <li>✔ TV 65 Inch 4K HDR</li>
                        <li>✔ Free All Beverages</li>
                        <li>✔ Ruangan Private AC</li>
                    </ul>
                    <a href="#formkelompok3" class="btnpaket-kelompok3">Pilih Paket</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== GALLERY PRODUK ===== -->
<section class="gallerykelompok3" id="gallerykelompok3">
    <div class="container">
        <div class="sectiontitle-kelompok3">
            <div class="sectionbadge-kelompok3">GALLERY</div>
            <h2>Koleksi <span class="textaccent-kelompok3">Game</span> Kami</h2>
            <p>Ratusan judul game tersedia siap dimainkan kapan saja</p>
        </div>
        <div class="row g-4 mt-2">
            <!-- Row 1 -->
            <div class="col-md-4">
                <div class="gallerycard-kelompok3">
                    <div class="gallerythumb-kelompok3 gallerythumbimg-kelompok3">
                        <img src="asset/god_of_war_ragnarok.jpg" alt="God of War Ragnarök" class="galleryimg-kelompok3">
                        <div class="galleryoverlay-kelompok3">
                            <span class="gallerytag-kelompok3">Action</span>
                            <h4>God of War Ragnarök</h4>
                            <p>PS5 Exclusive</p>
                        </div>
                    </div>
                    <div class="galleryinfo-kelompok3">
                        <span class="gallerybadge-kelompok3 badge-ps5-kelompok3">PS5</span>
                        <span class="galleryrating-kelompok3">⭐ 9.5/10</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="gallerycard-kelompok3">
                    <div class="gallerythumb-kelompok3 gallerythumbimg-kelompok3">
                        <img src="asset/GTA_V.jpg" alt="Grand Theft Auto V" class="galleryimg-kelompok3">
                        <div class="galleryoverlay-kelompok3">
                            <span class="gallerytag-kelompok3">Action</span>
                            <h4>Grand Theft Auto V</h4>
                            <p>PS4 & PS5</p>
                        </div>
                    </div>
                    <div class="galleryinfo-kelompok3">
                        <span class="gallerybadge-kelompok3 badge-both-kelompok3">PS4/PS5</span>
                        <span class="galleryrating-kelompok3">⭐ 9.0/10</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="gallerycard-kelompok3">
                    <div class="gallerythumb-kelompok3 gallerythumbimg-kelompok3">
                        <img src="asset/Spiderman_2.jpg" alt="Spider-Man 2" class="galleryimg-kelompok3">
                        <div class="galleryoverlay-kelompok3">
                            <span class="gallerytag-kelompok3">Adventure</span>
                            <h4>Spider-Man 2</h4>
                            <p>PS5 Exclusive</p>
                        </div>
                    </div>
                    <div class="galleryinfo-kelompok3">
                        <span class="gallerybadge-kelompok3 badge-ps5-kelompok3">PS5</span>
                        <span class="galleryrating-kelompok3">⭐ 9.2/10</span>
                    </div>
                </div>
            </div>
            <!-- Row 2 -->
            <div class="col-md-4">
                <div class="gallerycard-kelompok3">
                    <div class="gallerythumb-kelompok3 gallerythumbimg-kelompok3">
                        <img src="asset/Elden_Ring.jpg" alt="Elden Ring" class="galleryimg-kelompok3">
                        <div class="galleryoverlay-kelompok3">
                            <span class="gallerytag-kelompok3">RPG</span>
                            <h4>Elden Ring</h4>
                            <p>PS4 & PS5</p>
                        </div>
                    </div>
                    <div class="galleryinfo-kelompok3">
                        <span class="gallerybadge-kelompok3 badge-both-kelompok3">PS4/PS5</span>
                        <span class="galleryrating-kelompok3">⭐ 9.8/10</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="gallerycard-kelompok3">
                    <div class="gallerythumb-kelompok3 gallerythumbimg-kelompok3">
                        <img src="asset/Grand_turismo_7.jpg" alt="Gran Turismo 7" class="galleryimg-kelompok3">
                        <div class="galleryoverlay-kelompok3">
                            <span class="gallerytag-kelompok3">Racing</span>
                            <h4>Gran Turismo 7</h4>
                            <p>PS4 & PS5</p>
                        </div>
                    </div>
                    <div class="galleryinfo-kelompok3">
                        <span class="gallerybadge-kelompok3 badge-both-kelompok3">PS4/PS5</span>
                        <span class="galleryrating-kelompok3">⭐ 8.7/10</span>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="gallerycard-kelompok3">
                    <div class="gallerythumb-kelompok3 gallerythumbimg-kelompok3">
                        <img src="asset/Tekken_8.jpg" alt="Tekken 8" class="galleryimg-kelompok3">
                        <div class="galleryoverlay-kelompok3">
                            <span class="gallerytag-kelompok3">Fighting</span>
                            <h4>Tekken 8</h4>
                            <p>PS4 & PS5</p>
                        </div>
                    </div>
                    <div class="galleryinfo-kelompok3">
                        <span class="gallerybadge-kelompok3 badge-both-kelompok3">PS4/PS5</span>
                        <span class="galleryrating-kelompok3">⭐ 9.0/10</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== SECTION FORM - 3 KOLOM LAYOUT ===== -->
<section class="formkelompok3" id="formkelompok3">
    <div class="container">
        <div class="sectiontitle-kelompok3">
            <div class="sectionbadge-kelompok3">BOOKING ONLINE</div>
            <h2>Form <span class="textaccent-kelompok3">Reservasi</span> & Informasi</h2>
            <p>Isi form di bawah untuk melakukan booking atau bertanya</p>
        </div>
        <!-- 3 KOLOM LAYOUT BOOTSTRAP -->
        <div class="row g-4 mt-2">
            <!-- Kolom 1: Form Alfin -->
            <div class="col-md-4">
                <div class="formcard-kelompok3">
                    <div class="formcardheader-kelompok3">
                        <span class="formcardicon-kelompok3">🎮</span>
                        <div>
                            <h5>Form Booking</h5>
                            <small>Alfin - 670</small>
                        </div>
                    </div>
                    <?php include('alfin670.php'); ?>
                </div>
            </div>
            <!-- Kolom 2: Form Adam -->
            <div class="col-md-4">
                <div class="formcard-kelompok3">
                    <div class="formcardheader-kelompok3">
                        <span class="formcardicon-kelompok3">🕹️</span>
                        <div>
                            <h5>Form Sewa PS</h5>
                            <small>Adam - 668</small>
                        </div>
                    </div>
                    <?php include('adam668.php'); ?>
                </div>
            </div>
            <!-- Kolom 3: Form Hisyam -->
            <div class="col-md-4">
                <div class="formcard-kelompok3">
                    <div class="formcardheader-kelompok3">
                        <span class="formcardicon-kelompok3">👑</span>
                        <div>
                            <h5>Form Feedback</h5>
                            <small>Hisyam - 680</small>
                        </div>
                    </div>
                    <?php include('hisyam680.php'); ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== SECTION RIWAYAT/DAFTAR - LAYOUT TERPISAH DARI FORM =====
     Section ini KHUSUS untuk menampilkan Daftar Booking, Riwayat Sewa,
     dan Daftar Feedback (hasil OOP array_push). Sengaja dibuat terpisah
     dari <section class="formkelompok3"> di atas supaya form input dan
     tampilan riwayat/daftar punya layout sendiri-sendiri.
     Style TIDAK diubah - tetap pakai wrapper .formcard-kelompok3 yang
     sama supaya tampilan kartu & warna teks riwayat identik seperti
     sebelumnya (lihat aturan CSS khusus .formcard-kelompok3 .oopdemoXXX
     di kelompok3.css). -->
<section class="formkelompok3" id="riwayatkelompok3">
    <div class="container">
        <div class="sectiontitle-kelompok3">
            <div class="sectionbadge-kelompok3">RIWAYAT & AKTIVITAS</div>
            <h2>Daftar <span class="textaccent-kelompok3">Booking, Sewa & Feedback</span> Terbaru</h2>
            <p>Rekap data terbaru dari ketiga form di atas</p>
        </div>
        <!-- 3 KOLOM LAYOUT BOOTSTRAP - khusus riwayat, terpisah dari form -->
        <div class="row g-4 mt-2">
            <!-- Kolom 1: Riwayat Booking (Alfin) -->
            <div class="col-md-4">
                <div class="formcard-kelompok3">
                    <div class="formcardheader-kelompok3">
                        <span class="formcardicon-kelompok3">🎮</span>
                        <div>
                            <h5>Daftar Booking</h5>
                            <small>Alfin - 670</small>
                        </div>
                    </div>
                    <div class="formwrapper670">
                        <?php include('alfin670_riwayat.php'); ?>
                    </div>
                </div>
            </div>
            <!-- Kolom 2: Riwayat Sewa (Adam) -->
            <div class="col-md-4">
                <div class="formcard-kelompok3">
                    <div class="formcardheader-kelompok3">
                        <span class="formcardicon-kelompok3">🕹️</span>
                        <div>
                            <h5>Riwayat Sewa</h5>
                            <small>Adam - 668</small>
                        </div>
                    </div>
                    <div class="formwrapper668">
                        <?php include('adam668_riwayat.php'); ?>
                    </div>
                </div>
            </div>
            <!-- Kolom 3: Daftar Feedback (Hisyam) -->
            <div class="col-md-4">
                <div class="formcard-kelompok3">
                    <div class="formcardheader-kelompok3">
                        <span class="formcardicon-kelompok3">👑</span>
                        <div>
                            <h5>Daftar Feedback</h5>
                            <small>Hisyam - 680</small>
                        </div>
                    </div>
                    <div class="formwrapper680">
                        <?php include('hisyam680_riwayat.php'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== INFO / MENGAPA KAMI ===== -->
<section class="infokelompok3" id="infokelompok3">
    <div class="container">
        <div class="sectiontitle-kelompok3">
            <div class="sectionbadge-kelompok3">MENGAPA KAMI</div>
            <h2>Keunggulan <span class="textaccent-kelompok3">RentaPS</span></h2>
        </div>
        <div class="row g-4 mt-2">
            <div class="col-md-3 col-6">
                <div class="infocard-kelompok3">
                    <div class="infocardicon-kelompok3">🕐</div>
                    <h5>Buka 24 Jam</h5>
                    <p>Kami buka setiap hari tanpa hari libur, siap melayani kapanpun kamu butuh</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="infocard-kelompok3">
                    <div class="infocardicon-kelompok3">🎯</div>
                    <h5>Game Terbaru</h5>
                    <p>Koleksi game selalu diupdate dengan judul-judul terbaru dan terpopuler</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="infocard-kelompok3">
                    <div class="infocardicon-kelompok3">💺</div>
                    <h5>Nyaman & Bersih</h5>
                    <p>Ruangan ber-AC, kursi gaming ergonomis, dan selalu dijaga kebersihannya</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="infocard-kelompok3">
                    <div class="infocardicon-kelompok3">💰</div>
                    <h5>Harga Terjangkau</h5>
                    <p>Harga bersahabat dengan kualitas premium, ada promo menarik setiap bulannya</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== KONTAK ===== -->
<section class="kontakkelompok3" id="kontakkelompok3">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="sectionbadge-kelompok3">KONTAK KAMI</div>
                <h2 class="mt-2">Hubungi <span class="textaccent-kelompok3">RentaPS</span></h2>
                <p class="mt-3">Ada pertanyaan? Hubungi kami melalui:</p>
                <div class="kontaklist-kelompok3">
                    <div class="kontakitem-kelompok3">
                        <span>📍</span>
                        <span>Jl. Gaming No. 3, Kota Gamer, Jawa Tengah</span>
                    </div>
                    <div class="kontakitem-kelompok3">
                        <span>📞</span>
                        <span>+62 812-3456-7890 (WhatsApp)</span>
                    </div>
                    <div class="kontakitem-kelompok3">
                        <span>✉️</span>
                        <span>rentaps.kelompok3@gmail.com</span>
                    </div>
                    <div class="kontakitem-kelompok3">
                        <span>🕐</span>
                        <span>Buka 24 Jam / 7 Hari Seminggu</span>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mapsplaceholder-kelompok3">
                    <span>📍 Lokasi Kami</span>
                    <p>Jl. Gaming No. 3, Kota Gamer</p>
                    <small>Klik untuk buka Google Maps</small>
                </div>
            </div>
        </div>
    </div>
</section>

    </main><!-- end .contentutama-kelompok3 -->

    <!-- SIDEBAR KANAN -->
    <aside class="sidebarkanan-kelompok3">
        <div class="sidebarmenuhead-kelompok3">Info & Menu</div>
        <nav class="sidebarmenukanan-kelompok3">
            <ul>
                <li><a href="#layanankelompok3">💰 PS4 Regular – Rp 8.000/jam</a></li>
                <li><a href="#layanankelompok3">🕹️ PS5 Standard – Rp 10.000/jam</a></li>
                <li><a href="#layanankelompok3">👑 VIP Room – Rp 15.000/jam</a></li>
            </ul>
        </nav>
        <div class="sidebardivider-kelompok3"></div>
        <div class="sidebarmenuhead-kelompok3">Jam Operasional</div>
        <div class="sidebarinfo-kelompok3">
            <p>🕐 Buka 24 Jam</p>
            <p>📅 7 Hari Seminggu</p>
            <p>🎉 Termasuk Hari Libur</p>
        </div>
        <div class="sidebardivider-kelompok3"></div>
        <div class="sidebarmenuhead-kelompok3">Hubungi Kami</div>
        <div class="sidebarinfo-kelompok3">
            <p>📞 +62 812-3456-7890</p>
            <p>✉️ rentaps.kelompok3@gmail.com</p>
        </div>
    </aside>

</div><!-- end .layout3kolom-kelompok3 -->

<!-- ===== FOOTER ===== -->
<footer class="footerkelompok3" id="footerkelompok3">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="footerbrand-kelompok3">🎮 RentaPS</div>
                <p>Tempat rental PlayStation terbaik dengan harga terjangkau dan pelayanan premium 24 jam.</p>
            </div>
            <div class="col-md-4">
                <h6 class="footertitle-kelompok3">Link Cepat</h6>
                <ul class="footerlinks-kelompok3">
                    <li><a href="#homekelompok3">Home</a></li>
                    <li><a href="#layanankelompok3">Paket Sewa</a></li>
                    <li><a href="#gallerykelompok3">Gallery Game</a></li>
                    <li><a href="#formkelompok3">Booking Online</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h6 class="footertitle-kelompok3">Kelompok 3</h6>
                <ul class="footerlinks-kelompok3">
                    <li>Alfin (NIM: ...670)</li>
                    <li>Adam (NIM: ...668)</li>
                    <li>Hisyam (NIM: ...680)</li>
                </ul>
            </div>
        </div>
        <div class="footerbottom-kelompok3">
            <p>&copy; 2025 RentaPS - Kelompok 3. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<script>
// Toggle mobile menu
function toggleMenu() {
    const menu = document.querySelector('.navmenu-kelompok3');
    menu.classList.toggle('active');
}

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbarkelompok3');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Smooth scroll untuk link navigasi
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    });
});

// Particle generator untuk hero
(function() {
    const container = document.getElementById('heroparticleskelompok3');
    if (!container) return;
    for (let i = 0; i < 30; i++) {
        const p = document.createElement('div');
        p.className = 'particle-kelompok3';
        p.style.left = Math.random() * 100 + '%';
        p.style.top = Math.random() * 100 + '%';
        p.style.animationDelay = Math.random() * 5 + 's';
        p.style.animationDuration = (Math.random() * 4 + 3) + 's';
        p.style.width = p.style.height = (Math.random() * 6 + 2) + 'px';
        container.appendChild(p);
    }
})();
</script>

</body>
</html>
