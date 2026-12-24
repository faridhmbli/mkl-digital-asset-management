<?php 
include 'includes/db_connect.php';
include 'includes/header.php'; 
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h1 class="hero-title">MKL Desain Interior</h1>
                <p class="lead mb-5">Menghadirkan Keindahan dan Kenyamanan dalam Setiap Ruang di Lampung.</p>
                <a href="portfolio.php" class="btn btn-primary">Lihat Portofolio</a>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="https://images.unsplash.com/photo-1586023492125-27b2c045efd7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Tentang MKL" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <h2 class="section-title">Tentang Kami</h2>
                <p>MKL Desain Interior adalah studio desain interior yang berbasis di Lampung. Kami berdedikasi untuk menciptakan ruang yang tidak hanya indah secara visual, tetapi juga fungsional dan mencerminkan kepribadian pemiliknya.</p>
                <p>Dengan pendekatan modern dan minimalis, kami percaya bahwa setiap detail memiliki makna. Tim kami terdiri dari desainer berpengalaman yang siap mewujudkan hunian impian Anda.</p>
                <a href="about.php" class="btn btn-outline-dark mt-3">Selengkapnya</a>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Preview Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Proyek Terbaru</h2>
            <p>Beberapa karya terbaik kami yang telah selesai dikerjakan.</p>
        </div>
        <div class="row">
            <?php
            $query = "SELECT * FROM portfolio ORDER BY created_at DESC LIMIT 3";
            $result = $conn->query($query);
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="portfolio-item">
                            <img src="<?php echo $row['image_url'] ? $row['image_url'] : 'https://via.placeholder.com/600x400'; ?>" alt="<?php echo $row['title']; ?>">
                            <div class="portfolio-overlay">
                                <h4><?php echo $row['title']; ?></h4>
                                <p><?php echo $row['category']; ?></p>
                                <a href="portfolio.php" class="btn btn-sm btn-outline-light">Detail</a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            } else {
                // Dummy data if database is empty
                $dummies = [
                    ['title' => 'Ruang Tamu Minimalis', 'cat' => 'Residensial', 'img' => 'https://images.unsplash.com/photo-1583847268964-b28dc8f51f92?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'],
                    ['title' => 'Kantor Modern', 'cat' => 'Komersial', 'img' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80'],
                    ['title' => 'Dapur Skandinavia', 'cat' => 'Residensial', 'img' => 'https://images.unsplash.com/photo-1556911220-e15b29be8c8f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80']
                ];
                foreach($dummies as $d) {
                    ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="portfolio-item">
                            <img src="<?php echo $d['img']; ?>" alt="<?php echo $d['title']; ?>">
                            <div class="portfolio-overlay">
                                <h4><?php echo $d['title']; ?></h4>
                                <p><?php echo $d['cat']; ?></p>
                                <a href="portfolio.php" class="btn btn-sm btn-outline-light">Detail</a>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
        <div class="text-center mt-5">
            <a href="portfolio.php" class="btn btn-primary">Lihat Semua Portofolio</a>
        </div>
    </div>
</section>

<!-- Services Section -->
<section id="services" class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Layanan Kami</h2>
            <p>Kami menawarkan berbagai solusi desain interior untuk kebutuhan Anda.</p>
        </div>
        <div class="row text-center">
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="p-4 border rounded h-100 shadow-sm">
                    <i class="fas fa-home fa-3x mb-3" style="color: #d4af37;"></i>
                    <h4>Desain Residensial</h4>
                    <p>Transformasi rumah tinggal menjadi hunian impian yang nyaman dan estetik sesuai kepribadian Anda.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="p-4 border rounded h-100 shadow-sm">
                    <i class="fas fa-briefcase fa-3x mb-3" style="color: #d4af37;"></i>
                    <h4>Desain Komersial</h4>
                    <p>Optimasi ruang usaha, kafe, dan toko untuk meningkatkan pengalaman pelanggan dan citra brand.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="p-4 border rounded h-100 shadow-sm">
                    <i class="fas fa-couch fa-3x mb-3" style="color: #d4af37;"></i>
                    <h4>Custom Furniture</h4>
                    <p>Pembuatan furnitur eksklusif (kitchen set, wardrobe, dll) yang presisi dan berkualitas tinggi.</p>
                </div>
            </div>
            <div class="col-lg-3 col-md-6 mb-4">
                <div class="p-4 border rounded h-100 shadow-sm">
                    <i class="fas fa-comments fa-3x mb-3" style="color: #d4af37;"></i>
                    <h4>Konsultasi Desain</h4>
                    <p>Layanan diskusi profesional untuk merencanakan konsep, material, dan estimasi biaya renovasi.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
