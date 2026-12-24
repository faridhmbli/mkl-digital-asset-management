<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
require_once '../includes/db_connect.php';

$success = "";
$error = "";

// Update SEO Settings
if (isset($_POST['update_settings'])) {
    $title = $conn->real_escape_string($_POST['site_title']);
    $desc = $conn->real_escape_string($_POST['site_description']);
    $keywords = $conn->real_escape_string($_POST['keywords']);
    
    $stmt = $conn->prepare("UPDATE seo_settings SET site_title = ?, site_description = ?, keywords = ? WHERE id = 1");
    $stmt->bind_param("sss", $title, $desc, $keywords);
    
    if ($stmt->execute()) {
        $success = "Pengaturan SEO berhasil diperbarui!";
    } else {
        $error = "Gagal memperbarui pengaturan.";
    }
}

// Get current settings
$settings_res = $conn->query("SELECT * FROM seo_settings WHERE id = 1");
$settings = $settings_res->fetch_assoc();

// Get SEO Logs
$logs_res = $conn->query("SELECT l.*, p.title as project_title FROM seo_logs l JOIN portfolio p ON l.project_id = p.id ORDER BY l.created_at DESC LIMIT 15");

// Get Stats
$stats_res = $conn->query("SELECT COUNT(*) as total_actions, SUM(original_size - optimized_size) as total_saved FROM seo_logs");
$stats = $stats_res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SEO & Kompresi - MKL Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { height: 100vh; width: 250px; position: fixed; top: 0; left: 0; background-color: #2c3e50; color: #fff; padding-top: 20px; transition: all 0.3s; }
        .sidebar a { padding: 15px 25px; text-decoration: none; font-size: 1.1rem; color: #bdc3c7; display: block; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background-color: #34495e; border-left: 4px solid #d4af37; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .stat-card { border-top: 4px solid #d4af37; }
        .badge-seo { background-color: #198754; color: #fff; font-size: 0.7rem; vertical-align: middle; }
        .section-header { border-bottom: 2px solid #d4af37; padding-bottom: 10px; margin-bottom: 20px; color: #2c3e50; font-weight: bold; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center mb-4">
        <h4 class="fw-bold">MKL ADMIN</h4>
        <hr class="mx-3">
    </div>
    <a href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
    <a href="portfolio_manage.php"><i class="fas fa-images me-2"></i> Portofolio</a>

    <a href="seo_manage.php" class="active"><i class="fas fa-search me-2"></i> SEO & Kompresi</a>
    <a href="logout.php" class="mt-5 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
</div>

<div class="main-content">
    <div class="mb-4">
        <h2 class="fw-bold">Optimasi Technical SEO & Kompresi Gambar</h2>
        <p class="text-muted">Sistem Manajemen Aset Digital: Monitoring Otomatisasi Aset Portofolio.</p>
    </div>

    <?php if($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Stats Row -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card p-3 stat-card h-100 text-center">
                <h6 class="text-muted text-uppercase small fw-bold">Total Optimasi</h6>
                <h3 class="mb-0 text-primary"><?php echo number_format($stats['total_actions']); ?></h3>
                <small class="text-muted">Aksi Otomatis</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 stat-card h-100 text-center">
                <h6 class="text-muted text-uppercase small fw-bold">Ruang Dihemat</h6>
                <h3 class="mb-0 text-success"><?php echo round($stats['total_saved'] / 1024, 2); ?> KB</h3>
                <small class="text-muted">Penyimpanan Server</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 stat-card h-100 text-center">
                <h6 class="text-muted text-uppercase small fw-bold">Format Output</h6>
                <h3 class="mb-0 text-info">WebP</h3>
                <small class="text-muted">Next-Gen Format</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 stat-card h-100 text-center">
                <h6 class="text-muted text-uppercase small fw-bold">Schema Engine</h6>
                <h3 class="mb-0 text-warning">JSON-LD</h3>
                <small class="text-muted">VisualArtwork Type</small>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- SEO Settings -->
        <div class="col-lg-5 mb-4">
            <h5 class="section-header"><i class="fas fa-cog me-2"></i> Konfigurasi Meta Global</h5>
            <div class="card p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Site Title (Meta Title)</label>
                        <input type="text" name="site_title" class="form-control" value="<?php echo htmlspecialchars($settings['site_title']); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Site Description (Meta Description)</label>
                        <textarea name="site_description" class="form-control" rows="4" required><?php echo htmlspecialchars($settings['site_description']); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Keywords</label>
                        <input type="text" name="keywords" class="form-control" value="<?php echo htmlspecialchars($settings['keywords']); ?>">
                    </div>
                    <button type="submit" name="update_settings" class="btn btn-primary w-100 py-2 fw-bold">
                        <i class="fas fa-save me-2"></i> Update Metadata Website
                    </button>
                </form>
            </div>
            
            <div class="card mt-4 p-3 bg-light border-0">
                <h6 class="fw-bold"><i class="fas fa-info-circle me-2"></i> Info Teknis</h6>
                <p class="small text-muted mb-0">Sistem menggunakan algoritma <strong>GD Library</strong> untuk kompresi dan <strong>Tiled Watermarking</strong> untuk perlindungan aset. Setiap gambar yang diunggah akan melalui 3 tahap: Stripping Metadata, Watermarking, dan Konversi WebP.</p>
            </div>
        </div>

        <!-- SEO Activity Logs -->
        <div class="col-lg-7 mb-4">
            <h5 class="section-header"><i class="fas fa-tasks me-2"></i> Log Otomatisasi & Kompresi</h5>
            <div class="card p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Proyek</th>
                                <th>Aksi</th>
                                <th>Efisiensi</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($log = $logs_res->fetch_assoc()): ?>
                            <tr>
                                <td><small class="fw-bold"><?php echo $log['project_title']; ?></small></td>
                                <td><span class="badge bg-info text-dark" style="font-size: 0.7rem;"><?php echo $log['action_type']; ?></span></td>
                                <td><span class="text-success fw-bold">-<?php echo $log['compression_ratio']; ?>%</span></td>
                                <td><small class="text-muted"><?php echo date('d/m, H:i', strtotime($log['created_at'])); ?></small></td>
                            </tr>
                            <?php endwhile; ?>
                            <?php if($logs_res->num_rows == 0): ?>
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada aktivitas tercatat.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
