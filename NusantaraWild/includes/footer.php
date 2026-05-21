<?php
$tahun = date("Y");
$link_footer = [
    "Destinasi" => [
        ["Pantai",          "destinasi.php?kategori=Pantai"],
        ["Gunung",          "destinasi.php?kategori=Gunung"],
        ["Hutan",           "destinasi.php?kategori=Hutan"],
        ["Taman Nasional",  "destinasi.php?kategori=Taman+Nasional"],
    ],
    "Perusahaan" => [
        ["Tentang Kami",    "tentang.php"],
        ["Kontak",          "kontak.php"],
        ["Karir",           "#"],
        ["Blog",            "#"],
    ],
    "Akun" => [
        ["Masuk",           "login.php"],
        ["Daftar",          "register.php"],
        ["Pesan Wisata",    "booking.php"],
    ],
];
?>
<footer class="footer">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <a href="index.php" class="footer-logo">
                    <i class="bi bi-compass me-2"></i>NusantaraWild
                </a>
                <p class="footer-desc mt-3">
                    Platform wisata alam Indonesia terlengkap. Temukan keindahan Nusantara dari Sabang sampai Merauke.
                </p>
                <div class="d-flex gap-2 mt-3">
                    <a href="#" class="footer-sosmed"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="footer-sosmed"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="footer-sosmed"><i class="bi bi-youtube"></i></a>
                    <a href="#" class="footer-sosmed"><i class="bi bi-tiktok"></i></a>
                </div>
            </div>
            <?php foreach ($link_footer as $judul => $links): ?>
            <div class="col-6 col-lg-2">
                <h6 class="footer-col-title"><?= $judul ?></h6>
                <ul class="footer-links">
                    <?php foreach ($links as $link): ?>
                    <li><a href="<?= $link[1] ?>"><?= $link[0] ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endforeach; ?>
            <div class="col-lg-2">
                <h6 class="footer-col-title">Newsletter</h6>
                <p class="footer-desc small">Dapatkan info destinasi terbaru</p>
                <div class="input-group input-group-sm">
                    <input type="email" class="form-control" placeholder="Email Anda">
                    <button class="btn btn-green btn-sm"><i class="bi bi-send"></i></button>
                </div>
            </div>
        </div>
        <hr class="footer-hr">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <p class="footer-copy mb-0">&copy; <?= $tahun ?> NusantaraWild milik Dadan. Hak cipta dilindungi.</p>
            <div class="d-flex gap-3">
                <a href="#" class="footer-small-link">Privasi</a>
                <a href="#" class="footer-small-link">Ketentuan</a>
                <a href="#" class="footer-small-link">Cookie</a>
            </div>
        </div>
    </div>
</footer>
