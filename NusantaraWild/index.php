<?php
session_start();

// === PHP VARIABLE ===
$nama_website = "NusantaraWild";
$tagline = "Jelajahi Keajaiban Alam Indonesia";
$tahun = date("Y");
$visitor_count = 128450;

    // === ARRAY destinasi unggulan ===
    $destinasi_unggulan = [
        [
            "id" => 1,
            "nama" => "Grand Canyon Pangandaran",
            "lokasi" => "jawa Barat",
            "kategori" => "Bahari",
            "rating" => 4.9,
            "harga" =>  200000,
            "gambar" => "image/green canyon.jpg",
            "deskripsi" => "Surga bawah laut dengan keanekaragaman hayati terkaya di dunia."
        ],  


        
        [
            "id" => 2,
            "nama" => "Pantai Pangandaran",
            "lokasi" => "jawa Barat",
            "kategori" => "Pantai",
            "rating" => 4.8,
            "harga" => 350000,
            "gambar" => "image/pasir.png",
            "deskripsi" => "Spot utama untuk melihat terumbu karang dan ikan hias dan atraksi ikonik kapal yang ditenggelamkan, terlihat jelas saat air surut."
        ],
        [
            "id" => 3,
            "nama" => "Puncak Bangku",
            "lokasi" => "Rancah, Ciamis Jawa Barat",
            "kategori" => "Taman Nasional",
            "rating" => 4.9,
            "harga" => 600000,
            "gambar" => "image/foto2.jpg",
            "deskripsi" => "“negeri di atas awan” Tempat ini mudah dijangkau tanpa harus mendaki gunung, sehingga populer bagi yang ingin menikmati kabut, sunrise, dan udara sejuk."
        ],
        [
            "id" => 8,
            "nama" => "Gunung Bromo",
            "lokasi" => "Jawa Timur",
            "kategori" => "Gunung",
            "rating" => 4.7,
            "harga" =>  350000,
            "gambar" => "image/bromo.jpg",
            "deskripsi" => "Kawah berapi aktif yang memukau dengan lautan pasir dan matahari terbit."
        ],
        [
            "id" => 5,
            "nama" => "Hutan Kalimantan",
            "lokasi" => "Kalimantan Tengah",
            "kategori" => "Hutan",
            "rating" => 4.6,
            "harga" => 800000,
            "gambar" => "image/hutan.png",
            "deskripsi" => "Hutan hujan tropis purba, rumah bagi orangutan dan flora fauna langka."
        ],
        [
            "id" => 7,
            "nama" => "Gunung Ciremai",
            "lokasi" => "Jawa Barat",
            "kategori" => "Gunung",
            "rating" => 4.7,
            "harga" => 450000,
            "gambar" => "image/ciremai.jpeg",
            "deskripsi" => "puncak tertinggi di Jawa Barat (3.078 mdpl) Gunung ini terkenal sebagai destinasi pendakian menantang. Kawasan hutan, savanna, dan pemandangan edelweiss."
        ],
    ];

// === FUNCTION: Format Rupiah ===
function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// === FUNCTION: Render Bintang Rating ===
function renderBintang($rating) {
    $bintang = "";
    $full = floor($rating);
    for ($i = 0; $i < 5; $i++) {
        if ($i < $full) {
            $bintang .= '<i class="bi bi-star-fill text-warning"></i>';
        } elseif ($i == $full && ($rating - $full) >= 0.5) {
            $bintang .= '<i class="bi bi-star-half text-warning"></i>';
        } else {
            $bintang .= '<i class="bi bi-star text-warning"></i>';
        }
    }
    return $bintang;
}

// === BRANCHING 1: Cek status login ===
$status_login = isset($_SESSION['user']) ? "login" : "tamu";
$nama_user = ($status_login === "login") ? $_SESSION['user']['nama'] : "Wisatawan";

// === BRANCHING 2: Cek cookie salam ===
$salam = "";
$jam = (int)date("H");
if ($jam >= 5 && $jam < 12) {
    $salam = "Selamat Pagi";
} elseif ($jam >= 12 && $jam < 15) {
    $salam = "Selamat Siang";
} elseif ($jam >= 15 && $jam < 18) {
    $salam = "Selamat Sore";
} else {
    $salam = "Selamat Malam";
}

// Set cookie kunjungan
if (!isset($_COOKIE['kunjungan'])) {
    setcookie('kunjungan', 1, time() + (86400 * 30), "/");
    $kunjungan_ke = 1;
} else {
    $kunjungan_ke = (int)$_COOKIE['kunjungan'] + 1;
    setcookie('kunjungan', $kunjungan_ke, time() + (86400 * 30), "/");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $nama_website ?> - <?= $tagline ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- HERO SECTION -->
<section class="hero-section" id="hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <div class="container text-center text-white">
            <span class="hero-badge"><?= $salam ?>, <?= $nama_user ?>!</span>
            <h1 class="hero-title"><?= $tagline ?></h1>
            <p class="hero-subtitle">Dari sabang sampai merauke, ribuan destinasi menakjubkan menanti Anda</p>
            <div class="hero-search">
                <form action="destinasi.php" method="GET" class="d-flex gap-2 justify-content-center flex-wrap">
                    <input type="text" name="cari" class="form-control search-input" placeholder="Cari destinasi wisata...">
                    <button type="submit" class="btn btn-cari">
                        <i class="bi bi-search me-2"></i>Cari
                    </button>
                </form>
            </div>
            <div class="hero-stats">
                <div class="stat-item">
                    <span class="stat-number">500+</span>
                    <span class="stat-label">Destinasi</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-number">34</span>
                    <span class="stat-label">Provinsi</span>
                </div>
                <div class="stat-divider"></div>
                <div class="stat-item">
                    <span class="stat-number"><?= number_format($visitor_count) ?></span>
                    <span class="stat-label">Pengunjung</span>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-scroll"><i class="bi bi-chevron-double-down"></i></div>
</section>

<div id="cookie-consent" class="cookie-consent">
    <p>Kami menggunakan cookies untuk meningkatkan pengalaman Anda di website ini.</p>
    <button onclick="acceptCookies()" class="btn btn-success btn-sm">Terima</button>
    <button onclick="declineCookies()" class="btn btn-danger btn-sm">Tolak</button>
</div>


<!-- COOKIE NOTIFICATION -->
<?php if ($kunjungan_ke == 1): ?>
<div class="alert alert-success alert-dismissible fade show m-0 text-center cookie-alert" role="alert">
    <i class="bi bi-hand-wave me-2"></i> Selamat datang di <?= $nama_website ?>! Ini kunjungan pertama Anda.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php elseif ($kunjungan_ke <= 5): ?>
<div class="alert alert-info alert-dismissible fade show m-0 text-center cookie-alert" role="alert">
    <i class="bi bi-arrow-return-right me-2"></i> Selamat kembali! Ini kunjungan ke-<?= $kunjungan_ke ?> Anda.
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- KATEGORI SECTION -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge">Kategori</span>
            <h2 class="section-title">Jelajahi Berdasarkan Tipe</h2>
        </div>
        <div class="row g-4 justify-content-center">
            <?php
            // === LOOPING 1: Array kategori ===
            $kategori_list = [
                ["nama" => "Pantai", "icon" => "bi-water", "warna" => "#0ea5e9", "link" => "destinasi.php?kategori=Pantai"],
                ["nama" => "Gunung", "icon" => "bi-mountain", "warna" => "#10b981", "link" => "destinasi.php?kategori=Gunung"],
                ["nama" => "Hutan", "icon" => "bi-tree", "warna" => "#22c55e", "link" => "destinasi.php?kategori=Hutan"],
                ["nama" => "Bahari", "icon" => "bi-tsunami", "warna" => "#3b82f6", "link" => "destinasi.php?kategori=Bahari"],
                ["nama" => "Danau", "icon" => "bi-droplet-half", "warna" => "#8b5cf6", "link" => "destinasi.php?kategori=Danau"],
                ["nama" => "Taman Nasional", "icon" => "bi-flower1", "warna" => "#f59e0b", "link" => "destinasi.php?kategori=Taman+Nasional"],
            ];
            foreach ($kategori_list as $kat):
            ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="<?= $kat['link'] ?>" class="text-decoration-none">
                    <div class="kategori-card text-center p-4">
                        <div class="kategori-icon" style="background: <?= $kat['warna'] ?>20; color: <?= $kat['warna'] ?>">
                            <i class="bi <?= $kat['icon'] ?>"></i>
                        </div>
                        <p class="kategori-nama mb-0"><?= $kat['nama'] ?></p>
                    </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- DESTINASI UNGGULAN -->
<section class="section-padding">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-end flex-wrap gap-3">
            <div>
                <span class="section-badge">Populer</span>
                <h2 class="section-title mb-0">Destinasi Unggulan</h2>
            </div>
            <a href="destinasi.php" class="btn btn-outline-green">Lihat Semua <i class="bi bi-arrow-right ms-1"></i></a>
        </div>
        <div class="row g-4">
            <?php
            // === LOOPING 2: foreach destinasi unggulan ===
            foreach ($destinasi_unggulan as $index => $dest):
                // === BRANCHING 3: Badge khusus untuk destinasi top ===
                $badge = "";
                if ($dest['rating'] >= 4.9) {
                    $badge = '<span class="dest-badge badge-top">🏆 Top Pick</span>';
                } elseif ($dest['rating'] >= 4.7) {
                    $badge = '<span class="dest-badge badge-hot">🔥 Populer</span>';
                }
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="dest-card">
                    <div class="dest-img-wrap">
                        <img src="<?= $dest['gambar'] ?>" alt="<?= $dest['nama'] ?>" class="dest-img">
                        <?= $badge ?>
                        <div class="dest-kategori"><?= $dest['kategori'] ?></div>
                    </div>
                    <div class="dest-body">
                        <h5 class="dest-title"><?= $dest['nama'] ?></h5>
                        <p class="dest-lokasi"><i class="bi bi-geo-alt-fill me-1"></i><?= $dest['lokasi'] ?></p>
                        <p class="dest-desc"><?= $dest['deskripsi'] ?></p>
                        <div class="dest-footer">
                            <div class="dest-rating">
                                <?= renderBintang($dest['rating']) ?>
                                <span class="ms-1"><?= $dest['rating'] ?></span>
                            </div>
                            <div class="dest-harga"><?= formatRupiah($dest['harga']) ?><small>/orang</small></div>
                        </div>
                        <a href="destinasi.php?id=<?= $dest['id'] ?>" class="btn btn-green w-100 mt-3">
                            <i class="bi bi-compass me-1"></i> Jelajahi
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- KENAPA KAMI -->
<section class="section-padding why-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-badge">Keunggulan</span>

        </div>
        <div class="row g-4">
            <?php
            $keunggulan = [
                ["icon" => "bi-shield-check", "judul" => "Terpercaya", "desc" => "Informasi destinasi akurat & terverifikasi dari sumber terpercaya"],
                ["icon" => "bi-map", "judul" => "Lengkap", "desc" => "Ribuan destinasi wisata dari Sabang sampai Merauke"],
                ["icon" => "bi-headset", "judul" => "Dukungan 24/7", "desc" => "Tim kami siap membantu perjalanan wisata Anda kapan saja"],
                ["icon" => "bi-heart", "judul" => "Ramah Lingkungan", "desc" => "Mendukung ekowisata dan pelestarian alam Indonesia"],
            ];
            // === LOOPING 3: while loop keunggulan ===
            $i = 0;
            while ($i < count($keunggulan)):
                $item = $keunggulan[$i];
            ?>
            <div class="col-md-6 col-lg-3">
                <div class="why-card text-center">
                    <div class="why-icon"><i class="bi <?= $item['icon'] ?>"></i></div>
                    <h5 class="why-title"><?= $item['judul'] ?></h5>
                    <p class="why-desc"><?= $item['desc'] ?></p>
                </div>
            </div>
            <?php $i++; endwhile; ?>
        </div>
    </div>
</section>

<!-- CTA SECTION -->
<section class="cta-section">
    <div class="container text-center text-white">
        <h2 class="cta-title">Siap Memulai Petualangan?</h2>
        <p class="cta-sub">Daftar sekarang dan dapatkan rekomendasi wisata personal untuk Anda</p>
        <div class="d-flex gap-3 justify-content-center flex-wrap">
            <?php if ($status_login !== "login"): ?>
                <a href="register.php" class="btn btn-cta-white">
                    <i class="bi bi-person-plus me-2"></i>Daftar Gratis
                </a>
                <a href="login.php" class="btn btn-cta-outline">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
                </a>
            <?php else: ?>
                <a href="destinasi.php" class="btn btn-cta-white">
                    <i class="bi bi-compass me-2"></i>Jelajahi Destinasi
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
