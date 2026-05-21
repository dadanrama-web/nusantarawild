<?php
session_start();
// DATA TIM (6 ORANG)
$tim_kami = [
    [
        "nama" => "Fajar konglomerat",
        "jabatan" => "Founder & CEO",
        "foto" => "image/wawancara3.jpg",
        "deskripsi" => "Pecinta alam dan entrepreneur berpengalaman 10 tahun di industri pariwisata."
    ],
    [
        "nama" => "Raffifah",
        "jabatan" => "Head of Content",
        "foto" => "image/wawancara1.jpg",
        "deskripsi" => "Desain modern & user-friendly."
    ],
    [
        "nama" => "Dadan Ramdani",
        "jabatan" => "Web Developer",
        "foto" => "image/wawancara.jpeg",
        "deskripsi" => "Spesialis PHP, JS, dan backend."
    ],
    [
        "nama" => "Inka Lestari",
        "jabatan" => "Content Creator",
        "foto" => "image/inka.jpeg",
        "deskripsi" => "Konten kreatif & storytelling wisata."
    ],
    [
        "nama" => "Nadia",
        "jabatan" => "Community Manager",
        "foto" => "image/wawancara2.jpg",
        "deskripsi" => "Mengelola komunitas 50.000+ wisatawan aktif di seluruh Indonesia."
    ],
    [
        "nama" => "Siti Putri",
        "jabatan" => "Photographer",
        "foto" => "image/siti.png",
        "deskripsi" => "Mengabadikan keindahan alam Indonesia."
    ]
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tim Kami - NusantaraWild</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f172a, #1e293b);
    color: white;
}

/* SECTION */
.team-section {
    padding: 80px 20px;
}

/* TITLE */
.team-title {
    text-align: center;
    margin-bottom: 60px;
}

.team-title h2 {
    font-size: 40px;
    font-weight: bold;
}

.team-title p {
    color: #cbd5f5;
}

/* CARD */
.team-card {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 25px;
    text-align: center;
    transition: 0.4s;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,0.1);
}

.team-card:hover {
    transform: translateY(-10px) scale(1.03);
    box-shadow: 0 20px 40px rgba(0,0,0,0.5);
}

/* IMAGE */
.team-img {
    width: 130px;
    height: 130px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 15px;
    border: 3px solid #10b981;
    transition: 0.4s;
}

.team-card:hover .team-img {
    transform: scale(1.1);
}

/* TEXT */
.team-name {
    font-size: 20px;
    font-weight: bold;
}

.team-role {
    color: #10b981;
    font-size: 14px;
    margin-bottom: 10px;
}

.team-desc {
    font-size: 14px;
    color: #0b0c10;
}

/* SOCIAL ICON */
.social {
    margin-top: 15px;
    opacity: 0;
        transition: 0.3s;
    }

    .team-card:hover .social {
        opacity: 1;
    }

    .social a {
        margin: 0 5px;
        color: white;
        font-size: 18px;
        transition: 0.3s;
    }

    .social a:hover {
        color: #10b981;
    }

    /* BUTTON */
    .btn-back {
        margin-top: 50px;
    }

    /* ANIMATION */
    .fade-in {
        opacity: 0;
        transform: translateY(30px);
        transition: 0.6s;
    }

.fade-in.show {
    opacity: 1;
    transform: translateY(0);
}
</style>
</head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $halaman_judul ?> - NusantaraWild</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
<body>
    <div class="page-header" style="background-image: url('https://images.unsplash.com/photo-1501854140801-50d01698950b?w=1400&q=80')">
    <div class="page-header-overlay"></div>
    <div class="container text-white text-center position-relative">
        <h1 class="page-title">Tentang Kami</h1>
    </div>
</div>
<?php include 'includes/navbar.php'; ?>
<div class="container team-section">

    <div class="team-title">
        <p>Orang-orang hebat di balik NusantaraWild</p>
    </div>

    <div class="row g-4">

        <?php foreach ($tim_kami as $index => $anggota): ?>
        <div class="col-md-4 fade-in">
            <div class="team-card">
                <img src="<?= $anggota['foto'] ?>" class="team-img">
                <div class="team-name"><?= $anggota['nama'] ?></div>
                <div class="team-role"><?= $anggota['jabatan'] ?></div>
                <div class="team-desc"><?= $anggota['deskripsi'] ?></div>

                <!-- SOCIAL -->
                <div class="social">
                    <a href="#"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>

    </div>

    <div class="text-center">
        <a href="index.php" class="btn btn-success btn-back">⬅ Kembali ke Home</a>
    </div>

</div>

<!-- ICON -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

<!-- JS -->
<script>
// ANIMASI SCROLL
const elements = document.querySelectorAll('.fade-in');

function showOnScroll() {
    const triggerBottom = window.innerHeight * 0.85;

    elements.forEach(el => {
        const boxTop = el.getBoundingClientRect().top;

        if (boxTop < triggerBottom) {
            el.classList.add('show');
        }
    });
}

window.addEventListener('scroll', showOnScroll);
showOnScroll();
</script>
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>