<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}
include '../includes/db_connect.php';
include '../includes/image_helper.php';

$success = '';
$error = '';

// --- LOGIKA HAPUS ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $res = $conn->query("SELECT image_url FROM portfolio WHERE id = $id");
    if ($row = $res->fetch_assoc()) {
        $file_path = "../" . $row['image_url'];
        if (file_exists($file_path) && !is_dir($file_path)) { unlink($file_path); }
    }
    $conn->query("DELETE FROM portfolio WHERE id = $id");
    $success = "Portofolio berhasil dihapus!";
}

// --- LOGIKA TAMBAH ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_portfolio'])) {
    $title = $conn->real_escape_string($_POST['title']);
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);
    $client_name = $conn->real_escape_string($_POST['client_name']);
    $project_date = $conn->real_escape_string($_POST['project_date']);
    
    if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
        $temp_file = $_FILES['image_file']['tmp_name'];
        $file_info = getimagesize($temp_file);
        $mime_type = $file_info['mime'];
        
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!in_array($mime_type, $allowed_types)) {
            $error = "Gagal! Hanya file JPG/PNG yang diizinkan.";
        } else {
            $image_hash = md5_file($temp_file);
            $check_duplicate = $conn->query("SELECT title FROM portfolio WHERE image_hash = '$image_hash'");
            
            if ($check_duplicate->num_rows > 0) {
                $dup_data = $check_duplicate->fetch_assoc();
                $error = "Gambar duplikat ditemukan pada proyek: " . $dup_data['title'];
            } else {
                $upload_dir = "../uploads/";
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
                
                $file_name = time() . "_" . preg_replace("/[^a-zA-Z0-9]/", "_", $title); 
                $target_file = $upload_dir . $file_name;

                $query = "INSERT INTO portfolio (title, category, description, client_name, project_date, image_hash) 
                          VALUES ('$title', '$category', '$description', '$client_name', '$project_date', '$image_hash')";
                
                if ($conn->query($query)) {
                    $project_id = $conn->insert_id;
                    $processed_name = process_image($temp_file, $target_file, $project_id, $conn);
                    
                    if ($processed_name) {
                        $image_url = "uploads/" . $processed_name;
                        $conn->query("UPDATE portfolio SET image_url = '$image_url' WHERE id = $project_id");
                        $success = "Portofolio berhasil ditambahkan!";
                    }
                }
            }
        }
    }
}

// --- LOGIKA EDIT ---
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['edit_portfolio'])) {
    $id = (int)$_POST['portfolio_id'];
    $title = $conn->real_escape_string($_POST['title']);
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);
    $client_name = $conn->real_escape_string($_POST['client_name']);
    $project_date = $conn->real_escape_string($_POST['project_date']);
    
    $update_query = "UPDATE portfolio SET 
                     title = '$title', 
                     category = '$category', 
                     description = '$description', 
                     client_name = '$client_name', 
                     project_date = '$project_date' 
                     WHERE id = $id";
    
    if ($conn->query($update_query)) {
        $success = "Data portofolio berhasil diperbarui!";
        
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
            $temp_file = $_FILES['image_file']['tmp_name'];
            $file_info = getimagesize($temp_file);
            $mime_type = $file_info['mime'];
            
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
            if (in_array($mime_type, $allowed_types)) {
                $res = $conn->query("SELECT image_url FROM portfolio WHERE id = $id");
                if ($row = $res->fetch_assoc()) {
                    $old_path = "../" . $row['image_url'];
                    if (file_exists($old_path) && !is_dir($old_path)) { unlink($old_path); }
                }
                
                $upload_dir = "../uploads/";
                $file_name = time() . "_" . preg_replace("/[^a-zA-Z0-9]/", "_", $title); 
                $target_file = $upload_dir . $file_name;
                $image_hash = md5_file($temp_file);
                
                $processed_name = process_image($temp_file, $target_file, $id, $conn);
                if ($processed_name) {
                    $image_url = "uploads/" . $processed_name;
                    $conn->query("UPDATE portfolio SET image_url = '$image_url', image_hash = '$image_hash' WHERE id = $id");
                }
            }
        }
    } else {
        $error = "Gagal memperbarui data: " . $conn->error;
    }
}

// --- LOGIKA PAGINASI ADMIN ---
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page > 1) ? ($page * $limit) - $limit : 0;

$total_res = $conn->query("SELECT COUNT(*) AS total FROM portfolio");
$total_items = $total_res->fetch_assoc()['total'];
$total_pages = ceil($total_items / $limit);

$portfolios = $conn->query("SELECT * FROM portfolio ORDER BY created_at DESC LIMIT $start, $limit");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Portofolio - MKL Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { height: 100vh; width: 250px; position: fixed; top: 0; left: 0; background-color: #2c3e50; color: #fff; padding-top: 20px; }
        .sidebar a { padding: 15px 25px; text-decoration: none; font-size: 1.1rem; color: #bdc3c7; display: block; }
        .sidebar a:hover, .sidebar a.active { color: #fff; background-color: #34495e; border-left: 4px solid #d4af37; }
        .main-content { margin-left: 250px; padding: 30px; }
        .card { border: none; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.05 ); }
        .pagination .page-link { color: #2c3e50; }
        .pagination .page-item.active .page-link { background-color: #d4af37; border-color: #d4af37; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="text-center mb-4">
        <h4 class="fw-bold">MKL ADMIN</h4>
        <hr class="mx-3">
    </div>
    <a href="dashboard.php"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
    <a href="portfolio_manage.php" class="active"><i class="fas fa-images me-2"></i> Portofolio</a>
    <a href="seo_manage.php"><i class="fas fa-search me-2"></i> SEO & Kompresi</a>
    <a href="logout.php" class="mt-5 text-danger"><i class="fas fa-sign-out-alt me-2"></i> Logout</a>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">Manajemen Aset Portofolio</h2>
            <p class="text-muted small">Sistem Otomatisasi Kompresi & Watermarking</p>
        </div>
        <button class="btn btn-primary fw-bold" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i> Tambah Portofolio
        </button>
    </div>

    <?php if ($success): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo $success; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Preview</th>
                        <th>Informasi Proyek</th>
                        <th>Format</th>
                        <th>Optimasi SEO</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($portfolios->num_rows > 0): ?>
                        <?php while($row = $portfolios->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <?php if($row['image_url']): ?>
                                        <img src="../<?php echo $row['image_url']; ?>" alt="<?php echo $row['title']; ?>" style="width: 100px; height: 60px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd;">
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo $row['title']; ?></div>
                                    <small class="text-muted"><?php echo $row['category']; ?> | <?php echo date('M Y', strtotime($row['project_date'])); ?></small>
                                </td>
                                <td><span class="badge bg-dark"><?php echo strtoupper(pathinfo($row['image_url'], PATHINFO_EXTENSION)); ?></span></td>
                                <td>
                                    <div class="small">
                                        <span class="text-success"><i class="fas fa-check-circle me-1"></i> WebP Optimized</span>  

                                        <span class="text-primary"><i class="fas fa-check-circle me-1"></i> Watermarked</span>  

                                        <span class="text-warning"><i class="fas fa-check-circle me-1"></i> Schema Injected</span>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary btn-edit" 
                                            data-id="<?php echo $row['id']; ?>"
                                            data-title="<?php echo htmlspecialchars($row['title']); ?>"
                                            data-category="<?php echo htmlspecialchars($row['category']); ?>"
                                            data-description="<?php echo htmlspecialchars($row['description']); ?>"
                                            data-client="<?php echo htmlspecialchars($row['client_name']); ?>"
                                            data-date="<?php echo $row['project_date']; ?>"
                                            data-bs-toggle="modal" data-bs-target="#editModal">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus aset ini?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-4 text-muted">Belum ada aset portofolio yang diunggah.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center">
                <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                </li>
                <?php for($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php if($page == $i) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
                <li class="page-item <?php if($page >= $total_pages) echo 'disabled'; ?>">
                    <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                </li>
            </ul>
        </nav>
        <?php endif; ?>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-upload me-2"></i> Unggah Aset Portofolio Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Judul Proyek</label>
                            <input type="text" name="title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="category" class="form-control">
                                <option value="Residensial">Residensial</option>
                                <option value="Komersial">Komersial</option>
                                <option value="Furniture">Furniture</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Pilih Gambar (Hanya JPG/PNG)</label>
                            <input type="file" name="image_file" class="form-control" accept="image/jpeg,image/png" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Klien</label>
                            <input type="text" name="client_name" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Proyek</label>
                            <input type="date" name="project_date" class="form-control">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Deskripsi Proyek</label>
                            <textarea name="description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="add_portfolio" class="btn btn-primary px-4">Mulai Unggah & Optimasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-edit me-2"></i> Edit Data Portofolio</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="portfolio_id" id="edit_id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Judul Proyek</label>
                            <input type="text" name="title" id="edit_title" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="category" id="edit_category" class="form-control">
                                <option value="Residensial">Residensial</option>
                                <option value="Komersial">Komersial</option>
                                <option value="Furniture">Furniture</option>
                            </select>
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Ganti Gambar (Kosongkan jika tidak ingin ganti)</label>
                            <input type="file" name="image_file" class="form-control" accept="image/jpeg,image/png">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Klien</label>
                            <input type="text" name="client_name" id="edit_client" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Tanggal Proyek</label>
                            <input type="date" name="project_date" id="edit_date" class="form-control">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">Deskripsi Proyek</label>
                            <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="edit_portfolio" class="btn btn-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const editButtons = document.querySelectorAll('.btn-edit' );
    editButtons.forEach(button => {
        button.addEventListener('click', function() {
            document.getElementById('edit_id').value = this.getAttribute('data-id');
            document.getElementById('edit_title').value = this.getAttribute('data-title');
            document.getElementById('edit_category').value = this.getAttribute('data-category');
            document.getElementById('edit_description').value = this.getAttribute('data-description');
            document.getElementById('edit_client').value = this.getAttribute('data-client');
            document.getElementById('edit_date').value = this.getAttribute('data-date');
        });
    });
</script>
</body>
</html>
