# MKL Digital Asset Management (DAM) System

**Live Site:** [https://mkldesain.id/](https://mkldesain.id/)

A web-based **Digital Asset Management & Portfolio System** built for **MKL Desain Interior** using **PHP, MySQL, and Bootstrap**. Designed to automate image optimization, protect visual copyrights, and improve search visibility through Technical SEO.

> **Intellectual Property:** Officially registered under **HKI (Hak Kekayaan Intelektual / Copyright)** — Direktorat Jenderal Kekayaan Intelektual (DJKI), 2026.

## Key Features
- **Automated WebP Conversion & Compression:** Converts uploaded JPEG/PNG images to optimized `.webp` format via the PHP GD library (`includes/image_helper.php`).
- **Dynamic Tiled Watermarking:** Applies automatic watermark patterns across portfolio images upon upload to protect original interior design assets.
- **Metadata Stripping & SEO Logging:** Strips EXIF metadata and records original vs. optimized file sizes and compression ratios in `seo_logs`.
- **Technical SEO Management:** Global meta tags, keywords, Google Analytics ID, and Schema.org structured data configuration via `admin/seo_manage.php`.
- **Admin Dashboard:** Portfolio CRUD management (`admin/portfolio_manage.php`), secure session login (`admin/login.php`), and asset optimization metrics.

## Tech Stack
- **Backend:** PHP (MySQLi, GD Library)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, Bootstrap
- **Environment:** Apache / XAMPP / Laragon

## Project Structure
```text
mkl-desain-interior/
├── admin/
│   ├── dashboard.php
│   ├── login.php
│   ├── logout.php
│   ├── portfolio_manage.php
│   └── seo_manage.php
├── includes/
│   ├── db_connect.php
│   ├── footer.php
│   ├── header.php
│   └── image_helper.php
├── uploads/
├── about.php
├── database.sql
├── index.php
├── news.php
└── portfolio.php
