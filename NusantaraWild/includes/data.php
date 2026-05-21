<?php
// === DATA SENTRAL SEMUA DESTINASI ===

$semua_destinasi = [
    ["id"=>1,  "nama"=>"Grand Canyon Pangandaran", "lokasi"=>"jawa Barat",                 "kategori"=>"Bahari",        "rating"=>4.5, "harga"=>200000,  "gambar"=>"image/green canyon.jpg", "deskripsi"=>"Nama (Green Canyon) sendiri merupakan pelesetan dari Grand Canyon di Amerika Serikat karena kemiripan ngarai batu yang diapit sungai hijau toska yang jernih"],
    ["id"=>2,  "nama"=>"Pantai Pangandaran",        "lokasi"=>"jawa Barat",               "kategori"=>"Pantai",          "rating"=>4.9, "harga"=>350000,  "gambar"=>"image/pasir.png", "deskripsi"=>" Spot utama untuk melihat terumbu karang dan ikan hias dan atraksi ikonik kapal yang ditenggelamkan, terlihat jelas saat air surut."],
    ["id"=>3,  "nama"=>"Puncak Bangku",          "lokasi"=>"Rancah, Ciamis Jawa Barat", "kategori"=>"Taman Nasional",  "rating"=>4.9, "harga"=>600000,  "gambar"=>"image/foto2.jpg", "deskripsi"=>"“negeri di atas awan” Tempat ini mudah dijangkau tanpa harus mendaki gunung, sehingga populer bagi yang ingin menikmati kabut, sunrise, dan udara sejuk."],
    ["id"=>4,  "nama"=>"Danau Toba",              "lokasi"=>"Sumatera Utara",           "kategori"=>"Danau",           "rating"=>4.7, "harga"=>250000,  "gambar"=>"image/danau toba.jpg", "deskripsi"=>"Danau vulkanik terbesar di dunia dengan Pulau Samosir di tengahnya. Kebudayaan Batak yang kaya menambah pesona."],
    ["id"=>5,  "nama"=>"Hutan Kalimantan",        "lokasi"=>"Kalimantan Tengah",         "kategori"=>"Hutan",           "rating"=>4.6, "harga"=>800000,  "gambar"=>"image/hutan.png", "deskripsi"=>"Hutan hujan tropis purba, rumah bagi orangutan dan ribuan spesies flora fauna langka yang tidak ada di tempat lain."],
    ["id"=>6,  "nama"=>"Pantai Pink Lombok",      "lokasi"=>"Nusa Tenggara Barat",       "kategori"=>"Pantai",          "rating"=>4.7, "harga"=>150000,  "gambar"=>"https://images.unsplash.com/photo-1573843981267-be1999ff37cd?w=800&q=80", "deskripsi"=>"Pantai berpasir merah muda unik, satu dari hanya tujuh pantai pink di seluruh dunia."],
    ["id"=>7,  "nama"=>"Gunung Ciremai",          "lokasi"=>"Jawab Barat",               "kategori"=>"Gunung",          "rating"=>4.8, "harga"=>450000,  "gambar"=>"image/ciremai.jpeg", "deskripsi"=>"puncak tertinggi di Jawa Barat (3.078 mdpl) Gunung ini terkenal sebagai destinasi pendakian menantang. Kawasan hutan, savanna, dan pemandangan edelweiss."],
    ["id"=>8,  "nama"=>"Gunung Bromo",            "lokasi"=>"Jawa Timur",               "kategori"=>"Gunung",          "rating"=>4.8, "harga"=>350000,  "gambar"=>"image/bromo.jpg", "deskripsi"=>"Kawah berapi aktif yang memukau dengan lautan pasir dan pemandangan matahari terbit yang spektakuler."], 
    ["id"=>9,  "nama"=>"Raja Ampat",              "lokasi"=>"Papua Barat",               "kategori"=>"Bahari",          "rating"=>4.9, "harga"=>1500000, "gambar"=>"https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?w=800&q=80", "deskripsi"=>"Surga bawah laut dengan keanekaragaman hayati terkaya di dunia. Temukan ribuan spesies ikan dan koral yang memukau."],
    ["id"=>10, "nama"=>"Wakatobi",                "lokasi"=>"Sulawesi Tenggara",         "kategori"=>"Bahari",          "rating"=>4.9, "harga"=>900000,  "gambar"=>"https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=800&q=80", "deskripsi"=>"Taman nasional laut dengan tutupan terumbu karang terlengkap, surga menyelam kelas dunia."],
    ["id"=>11, "nama"=>"Kawah Ijen",              "lokasi"=>"Jawa Timur",                "kategori"=>"Gunung",          "rating"=>4.7, "harga"=>200000,  "gambar"=>"image/kawah.webp", "deskripsi"=>"Kawah belerang dengan api biru misterius yang hanya terlihat di malam hari — fenomena alam langka."],
    ["id"=>12, "nama"=>"Lembah Harau, ",          "lokasi"=>"Sumatera Barat",       "kategori"=>"Taman Nasional",           "rating"=>4.8, "harga"=>30000,   "gambar"=>"image/lembah.webp", "deskripsi"=>"Lembah Harau di Sumatera Barat adalah destinasi wisata alam dan konservasi berbentuk ngarai yang terkenal dengan tebing granit terjal setinggi 100-500 meter, air terjun, dan pemandangan asri."],
]; 

// === HELPER FUNCTIONS ===

function formatRupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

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

function getKategoriIcon($kategori) {
    $icons = [
        "Pantai"         => "bi-water",
        "Gunung"         => "bi-mountain",
        "Hutan"          => "bi-tree",
        "Bahari"         => "bi-tsunami",
        "Danau"          => "bi-droplet-half",
        "Taman Nasional" => "bi-flower1",
    ];
    return $icons[$kategori] ?? "bi-geo-alt";
}
?>
