<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include '../includes/db_connect.php';

// Get counts for dashboard
$portfolio_count = $conn->query("SELECT COUNT(*) as total FROM portfolio")->fetch_assoc()['total'];
$seo_logs_count = $conn->query("SELECT COUNT(*) as total FROM seo_logs")->fetch_assoc()['total'];

// Get total bytes saved
$saved_query = $conn->query("SELECT SUM(original_size - optimized_size) as total_saved FROM seo_logs");
$total_saved_bytes = $saved_query->fetch_assoc()['total_saved'] ?? 0;
$total_saved_kb = round($total_saved_bytes / 1024, 2);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - MKL Desain Interior</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { height: 100vh; width: 250px; position: fixed; top: 0; left: 0; background-color: #2c3e50; color: #fff; padding-top: 20px; transition: all 0.3s; }
        .sidebar a { padding: 15px 25px; text-decoration: none; font-size: 1.1rem; color: #bdc3c7; display: block; transition: 0.3s; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background-color: #34495e; border-left: 4px solid #d4af37; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card-stat { border: none; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: transform 0.3s; }
        .card-stat:hover { transform: translateY(-5px); }
        .bg-primary-custom { background-color: #2c3e50; color: #fff; }
        .bg-accent-custom { background-color: #d4af37; color: #fff; }
        .bg-success-custom { background-color: #27ae60; color: #fff; }
        .feature-highlight { border-left: 5px solid #d4af37; background: #fff; padding: 20px; border-radius: 5px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center mb-4">
        <h4 class="fw-bold">MKL ADMIN</h4>
        <hr class="mx-3">
    </div>
    <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
    <a href="portfolio_manage.php"><i class="fas fa-images me-2"></i> Portofolio</a>
    <a href="seo_manage.php"><i class="fas fa-search me-2"></i> SEO & Kompresi</a>
    <a href="logout.php" class="mt-5 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Dashboard Sistem Manajemen Aset</h2>
            <p class="text-muted">Sistem Manajemen Aset Digital: Optimasi Technical SEO & Kompresi Gambar Otomatis</p>
        </div>
        <div class="text-end">
            <span class="badge bg-success">Sistem Aktif</span><br>
            <small class="text-muted"><?php echo date('d M Y'); ?></small>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card card-stat bg-primary-custom p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Total Portofolio</h6>
                        <h2 class="mb-0"><?php echo $portfolio_count; ?></h2>
                    </div>
                    <i class="fas fa-images fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stat bg-accent-custom p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Optimasi SEO</h6>
                        <h2 class="mb-0"><?php echo $seo_logs_count; ?></h2>
                    </div>
                    <i class="fas fa-bolt fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-stat bg-success-custom p-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Data Dihemat</h6>
                        <h2 class="mb-0"><?php echo $total_saved_kb; ?> KB</h2>
                    </div>
                    <i class="fas fa-compress-arrows-alt fa-3x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>

   

    <div class="row mt-2">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="mb-4">Log Aktivitas SEO Terbaru</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Aksi</th>
                                <th>Penghematan</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent_logs = $conn->query("SELECT * FROM seo_logs ORDER BY created_at DESC LIMIT 5");
                            while($log = $recent_logs->fetch_assoc()) {
                                echo "<tr>
                                    <td><span class='badge bg-info'>{$log['action_type']}</span></td>
                                    <td><span class='text-success'>-{$log['compression_ratio']}%</span></td>
                                    <td><small>".date('d/m H:i', strtotime($log['created_at']))."</small></td>
                                </tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <a href="seo_manage.php" class="btn btn-sm btn-outline-primary mt-3">Lihat Semua Log</a>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm p-4">
                <h5 class="mb-4">Status Infrastruktur</h5>
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex justify-content-between">
                        <span>GD Library</span>
                        <span class="badge bg-success">Aktif</span>
                    </li>
                    <li class="mb-3 d-flex justify-content-between">
                        <span>WebP Support</span>
                        <span class="badge bg-success">Aktif</span>
                    </li>
                    <li class="mb-3 d-flex justify-content-between">
                        <span>JSON-LD Engine</span>
                        <span class="badge bg-primary">Running</span>
                    </li>
                    <li class="mb-3 d-flex justify-content-between">
                        <span>Database</span>
                        <span class="badge bg-dark">MySQL 8.0</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

</body>
</html>
