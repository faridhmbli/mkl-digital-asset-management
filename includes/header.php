<?php
require_once 'db_connect.php';

// Ambil pengaturan SEO dari database
$seo_query = "SELECT * FROM seo_settings WHERE id = 1";
$seo_res = $conn->query($seo_query);
$seo = $seo_res->fetch_assoc();

// Fallback jika data tidak ditemukan
$site_title = $seo['site_title'] ?? 'MKL Desain Interior - Portfolio Modern & Minimalis';
$site_desc = $seo['site_description'] ?? 'Jasa desain interior profesional di Lampung. Modern, minimalis, dan berkualitas.';
$site_keys = $seo['keywords'] ?? 'desain interior lampung, jasa renovasi lampung, mkl desain';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- IMPLEMENTASI SEO DINAMIS DARI DATABASE -->
    <title><?php echo $site_title; ?></title>
    <meta name="description" content="<?php echo $site_desc; ?>">
    <meta name="keywords" content="<?php echo $site_keys; ?>">
    <meta name="author" content="MKL Desain Interior">
    
    <!-- Open Graph (Untuk SEO Media Sosial) -->
    <meta property="og:title" content="<?php echo $site_title; ?>">
    <meta property="og:description" content="<?php echo $site_desc; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="http://localhost/mkl-desain-interior">
   
    <!-- JSON-LD Schema Markup (Technical SEO ) -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "<?php echo $seo['schema_org_type'] ?? 'VisualArtwork'; ?>",
      "name": "<?php echo $site_title; ?>",
      "description": "<?php echo $site_desc; ?>",
      "brand": {
        "@type": "Brand",
        "name": "MKL Desain Interior"
      },
      "locationCreated": {
        "@type": "Place",
        "name": "Bandar Lampung, Indonesia"
      }
    }
    </script>

    <!-- Bootstrap CSS -->


    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;600;700&family=Playfair+Display:wght@400;700&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #2c3e50;
            --accent-color: #d4af37;
            --text-color: #333;
            --bg-light: #f8f9fa;
        }
        body {
            font-family: 'Montserrat', sans-serif;
            color: var(--text-color);
            line-height: 1.6;
        }
        h1, h2, h3, .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }
        .navbar {
            padding: 1.5rem 0;
            transition: all 0.3s;
            background: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .navbar-brand {
            font-size: 1.5rem;
            color: var(--primary-color) !important;
        }
        .nav-link {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
            margin: 0 10px;
            color: var(--primary-color) !important;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--accent-color) !important;
        }
        .hero-section {
            height: 80vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            color: #fff;
            text-align: center;
        }
        .hero-title {
            font-size: 4rem;
            margin-bottom: 1rem;
        }
        .btn-primary {
            background-color: var(--accent-color);
            border-color: var(--accent-color);
            padding: 12px 30px;
            border-radius: 0;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .btn-primary:hover {
            background-color: #b8962d;
            border-color: #b8962d;
        }
        .section-padding {
            padding: 80px 0;
        }
        .section-title {
            margin-bottom: 50px;
            position: relative;
            display: inline-block;
        }
        .section-title::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 2px;
            background: var(--accent-color);
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }
        .portfolio-item {
            margin-bottom: 30px;
            overflow: hidden;
            position: relative;
        }
        .portfolio-item img {
            transition: transform 0.5s;
            width: 100%;
            height: 300px;
            object-fit: cover;
        }
        .portfolio-item:hover img {
            transform: scale(1.1);
        }
        .portfolio-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(44, 62, 80, 0.8);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s;
            color: #fff;
            padding: 20px;
            text-align: center;
        }
        .portfolio-item:hover .portfolio-overlay {
            opacity: 1;
        }
        footer {
            background: var(--primary-color);
            color: #fff;
            padding: 50px 0 20px;
        }
        .footer-logo {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            margin-bottom: 20px;
            display: block;
        }
        .social-links a {
            color: #fff;
            font-size: 1.2rem;
            margin-right: 15px;
            transition: color 0.3s;
        }
        .social-links a:hover {
            color: var(--accent-color);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand" href="index.php">MKL DESAIN INTERIOR</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="portfolio.php">Portofolio</a></li>
                <li class="nav-item"><a class="nav-link" href="news.php">Berita</a></li>
                <li class="nav-item"><a class="nav-link" href="index.php#services">Layanan</a></li>
                <li class="nav-item"><a class="nav-link" href="about.php">Tentang Kami</a></li>
                
            </ul>
        </div>
    </div>
</nav>
