-- Database: mkl_desain_interior

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    image_url VARCHAR(255),
    client_name VARCHAR(100),
    project_date DATE,
    image_hash VARCHAR(32) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    service_name VARCHAR(255) NOT NULL,
    description TEXT,
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(255),
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert default admin (password: admin123)
INSERT INTO users (username, password, full_name) VALUES ('admin', '$2y$10$Ll16SV86YdBQHf7qgeG4nu3iNf6T.kdB1bMlW85AWk2OYuHNDuL0y', 'Administrator MKL');

-- Tabel untuk mencatat log aktivitas SEO
CREATE TABLE IF NOT EXISTS seo_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT,
    action_type VARCHAR(50), -- e.g., 'WebP Conversion', 'Metadata Stripping', 'Watermarking'
    original_size INT, -- in bytes
    optimized_size INT, -- in bytes
    compression_ratio DECIMAL(5,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES portfolio(id) ON DELETE CASCADE
);

-- Tabel untuk pengaturan SEO global
CREATE TABLE IF NOT EXISTS seo_settings (
    id INT PRIMARY KEY,
    site_title VARCHAR(255),
    site_description TEXT,
    keywords TEXT,
    google_analytics_id VARCHAR(50),
    schema_org_type VARCHAR(50) DEFAULT 'VisualArtwork',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Data awal untuk pengaturan SEO
INSERT INTO seo_settings (id, site_title, site_description, keywords) 
VALUES (1, 'MKL Desain Interior - Portofolio Desain Interior Lampung', 'Jasa desain interior profesional di Lampung. Modern, minimalis, dan berkualitas.', 'desain interior lampung, jasa renovasi lampung, mkl desain');

-- Tabel untuk Berita/Artikel (Bahan Baku, Estimasi, Biaya)
CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT,
    raw_materials TEXT, -- Bahan baku yang digunakan
    estimated_time VARCHAR(100), -- Estimasi pengerjaan
    estimated_cost DECIMAL(15,2), -- Estimasi biaya
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
