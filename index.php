<?php
require_once 'config.php';

// Get recent news
$result = $conn->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 6");
$recent_news = $result->fetch_all(MYSQLI_ASSOC);

// Get recent gallery items
$gallery_result = $conn->query("SELECT * FROM gallery ORDER BY created_at DESC LIMIT 8");
$gallery_items = $gallery_result->fetch_all(MYSQLI_ASSOC);

// Get achievements
$achievements_result = $conn->query("SELECT * FROM achievements ORDER BY id DESC");
$achievements = $achievements_result->fetch_all(MYSQLI_ASSOC);

// Get staff count
$staff_count = $conn->query("SELECT COUNT(*) as count FROM staff")->fetch_assoc()['count'];

// Get student count (from users table where role = 'student')
$student_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role = 'student'")->fetch_assoc()['count'];

require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section id="home" class="hero text-center">
    <div class="container">
        <img src="logosmp.png" alt="Logo SMP N1 Sabu Timur" class="site-hero-logo mb-3" onerror="this.onerror=null;this.src='https://via.placeholder.com/120x60?text=Logo';">
        <h1 class="animate__animated animate__fadeInDown">Selamat Datang di SMP N1 Sabu Timur</h1>
        <p class="animate__animated animate__fadeInUp delay-1s">Mendidik Generasi Unggul untuk Masa Depan</p>
        <a href="#about" class="btn btn-light btn-lg animate__animated animate__pulse">Pelajari Lebih Lanjut</a>
    </div>
</section>

<!-- About Section -->
<section id="about" class="py-5 animate-on-scroll digital-style">
    <div class="container">
        <h2 class="text-center mb-4">Tentang Sekolah</h2>
        <div class="row">
            <div class="col-md-6">
                <p>SMP N1 Sabu Timur adalah sekolah menengah pertama negeri yang terletak di Kabupaten Sabu Timur, Provinsi Nusa Tenggara Timur, Indonesia. Didirikan pada tahun 1980, sekolah ini berkomitmen untuk memberikan pendidikan berkualitas tinggi dengan fokus pada pengembangan karakter, akademik, dan keterampilan siswa.</p>
                <p>Visi: Menjadi sekolah unggulan yang menghasilkan siswa berprestasi, berakhlak mulia, dan siap menghadapi tantangan global.</p>
                <p>Misi: Menyediakan lingkungan belajar yang inovatif, mendukung pengembangan potensi siswa, dan berkolaborasi dengan masyarakat.</p>
            </div>
            <div class="col-md-6">
                <img src="fotogedung.jpg" alt="Gedung Sekolah SMP N1 Sabu Timur" class="img-fluid rounded shadow school-photo" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1526506118085-df1b83a1d1f6?auto=format&fit=crop&w=800&q=80';">
            </div>
        </div>
    </div>
</section>

<!-- Achievements Section -->
<section id="achievements" class="py-5 bg-light animate-on-scroll section-dim digital-style">
    <div class="container">
        <h2 class="text-center mb-4">Prestasi Kami</h2>
        <div class="row text-center">
            <div class="col-md-3">
                <div class="achievement-item text-center">
                    <div class="achievement-counter digital-counter"><?php echo $student_count; ?></div>
                    <p class="achievement-label achievement-label--black">Siswa Aktif</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="achievement-item text-center">
                    <div class="achievement-counter digital-counter"><?php echo $staff_count; ?></div>
                    <p class="achievement-label achievement-label--black">Guru & Staf</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="achievement-item text-center">
                    <div class="achievement-counter digital-counter"><?php echo count($achievements); ?></div>
                    <p class="achievement-label achievement-label--black">Prestasi</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="achievement-item text-center">
                    <div class="achievement-counter digital-counter">95%</div>
                    <p class="achievement-label achievement-label--black">Tingkat Kelulusan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- News Section -->
<section id="news" class="py-5 animate-on-scroll">
    <div class="container">
        <h2 class="text-center mb-4">Berita & Acara Terbaru</h2>
        <div class="row g-4">
            <?php foreach ($recent_news as $news): ?>
                <div class="col-md-4">
                    <div class="card card-click" role="button" tabindex="0" data-title="<?php echo htmlspecialchars($news['title']); ?>" data-content='<p><?php echo htmlspecialchars(substr($news['content'], 0, 200)); ?>...</p><p><a href="news_detail.php?id=<?php echo $news['id']; ?>" class="btn btn-primary">Baca Selengkapnya</a></p>'>
                        <?php if ($news['image']): ?>
                            <img src="<?php echo htmlspecialchars($news['image']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($news['title']); ?>">
                        <?php else: ?>
                            <img src="fotogedung.jpg" class="card-img-top" alt="Berita">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($news['title']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars(substr($news['content'], 0, 100)); ?>...</p>
                            <small class="text-muted"><?php echo date('d M Y', strtotime($news['created_at'])); ?></small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="text-center mt-4"><a href="news.php" class="btn btn-outline-primary">Lihat Semua Berita</a></p>
    </div>
</section>

<!-- Gallery Section -->
<section id="gallery" class="py-5 bg-light animate-on-scroll">
    <div class="container">
        <h2 class="text-center mb-4">Galeri Sekolah</h2>
        <div class="row gx-3 gy-3">
            <?php foreach ($gallery_items as $item): ?>
                <div class="col-md-3 col-sm-6">
                    <a href="<?php echo htmlspecialchars($item['image_path']); ?>" class="glightbox" data-gallery="school-gallery">
                        <img src="<?php echo htmlspecialchars($item['image_path']); ?>" class="img-fluid gallery-thumb" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
        <p class="text-center mt-4"><a href="gallery.php" class="btn btn-outline-primary">Lihat Galeri Lengkap</a></p>
    </div>
</section>

<!-- Staff Preview -->
<section id="staff" class="py-5 animate-on-scroll digital-style">
    <div class="container">
        <h2 class="text-center mb-4">Staf & Guru</h2>
        <p class="text-center">Tim pengajar kami terdiri dari <?php echo $staff_count; ?> guru profesional dengan pengalaman bertahun-tahun.</p>
        <p class="text-center mt-3"><a href="staff.php" class="btn btn-outline-primary">Lihat Semua Staf & Guru</a></p>
    </div>
</section>

<!-- Contact Section -->
<section id="contact" class="py-5 animate-on-scroll">
    <div class="container">
        <h2 class="text-center mb-4">Kontak Kami</h2>
        <div class="row">
            <div class="col-md-6">
                <h5>Alamat</h5>
                <p>Jl. Pendidikan No. 1, Sabu Timur, Nusa Tenggara Timur, Indonesia 85391</p>
                <h5>Telepon</h5>
                <p>(0380) 123-4567</p>
                <h5>Email</h5>
                <p>info@smpn1sabutimur.sch.id</p>
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3151.835434509374!2d144.9537353153168!3d-37.816279742021665!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642af0f11fd81%3A0xf577d4a32ddf9b!2sMelbourne%20CBD!5e0!3m2!1sid!2sid!4v1600000000000" width="100%" height="250" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
            <div class="col-md-6">
                <h5>Hubungi Kami</h5>
                <form method="POST" action="contact.php">
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input class="form-control" type="text" name="name" placeholder="Nama Anda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input class="form-control" type="email" name="email" placeholder="Email Anda" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pesan</label>
                        <textarea class="form-control" rows="4" name="message" placeholder="Tulis pesan..." required></textarea>
                    </div>
                    <button class="btn btn-primary" type="submit">Kirim</button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Generic Detail Modal -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="detailModalLabel">Detail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detailModalBody">
                <!-- populated dynamically -->
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
