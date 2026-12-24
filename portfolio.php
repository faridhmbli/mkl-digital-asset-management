<?php 
include 'includes/db_connect.php';
include 'includes/header.php'; 

// Pengaturan Paginasi
$limit = 6; // Jumlah item per halaman
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page > 1) ? ($page * $limit) - $limit : 0;

// Hitung total data
$total_res = $conn->query("SELECT COUNT(*) AS total FROM portfolio");
$total_items = $total_res->fetch_assoc()['total'];
$total_pages = ceil($total_items / $limit);
?>

<!-- Portfolio Header -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Portofolio Kami</h2>
            <p>Kumpulan karya desain interior terbaik yang telah kami kerjakan untuk berbagai klien.</p>
        </div>
        
        <div class="row">
            <?php
            $query = "SELECT * FROM portfolio ORDER BY created_at DESC LIMIT $start, $limit";
            $result = $conn->query($query);
            
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    ?>
                    <?php
    // --- SCHEMA MARKUP (JSON-LD) ---
    // Ini adalah kode terstruktur agar Google tahu ini adalah karya desain
?>
<script type="application/ld+json">
{
  "@context": "https://schema.org/",
  "@type": "VisualArtwork",
  "name": "<?php echo $row['title']; ?>",
  "image": "https://<?php echo $_SERVER['HTTP_HOST']; ?>/mkl-desain-interior/<?php echo $row['image_url']; ?>",
  "description": "<?php echo strip_tags($row['description'] ); ?>",
  "creator": {
    "@type": "Organization",
    "name": "MKL Desain Interior"
  },
  "genre": "Interior Design"
}
</script>

                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="portfolio-item">
                            <img src="<?php echo $row['image_url'] ? $row['image_url'] : 'https://via.placeholder.com/600x400'; ?>" alt="<?php echo $row['title']; ?>">
                            <div class="portfolio-overlay">
                                <h4><?php echo $row['title']; ?></h4>
                                <p class="badge bg-accent text-dark"><?php echo $row['category']; ?></p>
                                <hr class="w-25 border-white">
                                <p class="small px-3"><?php echo substr($row['description'], 0, 100 ); ?>...</p>
                                <div class="mt-2">
                                    <small><i class="fas fa-user me-1"></i> <?php echo $row['client_name']; ?></small>  

                                    <small><i class="fas fa-calendar-alt me-1"></i> <?php echo date('M Y', strtotime($row['project_date'])); ?></small>
                                </div>
                            </div>
                        </div>
                        <div class="p-3 bg-white border border-top-0 text-center">
                            <h5 class="mb-1"><?php echo $row['title']; ?></h5>
                            <small class="text-muted"><?php echo $row['category']; ?></small>
                        </div>
                    </div>
                    <?php
                }
            } else {
                echo '<div class="col-12 text-center py-5"><p class="text-muted">Belum ada portofolio yang diunggah.</p></div>';
            }
            ?>
        </div>

        <!-- Pagination Nav -->
        <?php if ($total_pages > 1): ?>
        <nav aria-label="Page navigation" class="mt-5">
            <ul class="pagination justify-content-center">
                <li class="page-item <?php if($page <= 1) echo 'disabled'; ?>">
                    <a class="page-link" href="?page=<?php echo $page - 1; ?>" tabindex="-1">Previous</a>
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
</section>

<style>
    .pagination .page-link { color: #2c3e50; border-radius: 0; margin: 0 2px; }
    .pagination .page-item.active .page-link { background-color: #d4af37; border-color: #d4af37; color: #fff; }
</style>

<?php include 'includes/footer.php'; ?>
