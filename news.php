<?php 
include 'includes/db_connect.php';
include 'includes/header.php'; 
?>

<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Informasi & Prosedur</h2>
            <p>Detail mengenai standar bahan baku, estimasi pengerjaan, dan transparansi biaya kami.</p>
        </div>
        <div class="row text-center">
            <!-- Item 1: Bahan Baku -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="p-4 border rounded h-100 shadow-sm bg-white">
                    <i class="fas fa-box-open fa-3x mb-3" style="color: #d4af37;"></i>
                    <h4>Bahan Baku Utama</h4>
                    <p class="text-muted small">Kami menggunakan material berkualitas tinggi seperti Multiplek grade A, finishing HPL premium, serta aksesoris stainless steel anti karat.</p>
                    <div class="mt-3 pt-3 border-top">
                        <span class="badge bg-light text-dark">Premium Quality</span>
                    </div>
                </div>
            </div>

            <!-- Item 2: Estimasi Waktu -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="p-4 border rounded h-100 shadow-sm bg-white">
                    <i class="fas fa-history fa-3x mb-3" style="color: #d4af37;"></i>
                    <h4>Estimasi Pengerjaan</h4>
                    <p class="text-muted small">Waktu pengerjaan disesuaikan dengan kompleksitas desain. Rata-rata proyek residensial selesai dalam waktu 2 hingga 4 minggu kerja.</p>
                    <div class="mt-3 pt-3 border-top">
                        <span class="badge bg-light text-dark">Tepat Waktu</span>
                    </div>
                </div>
            </div>

            <!-- Item 3: Transparansi Biaya -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="p-4 border rounded h-100 shadow-sm bg-white">
                    <i class="fas fa-file-invoice-dollar fa-3x mb-3" style="color: #d4af37;"></i>
                    <h4>Estimasi Biaya</h4>
                    <p class="text-muted small">Biaya dihitung secara transparan berdasarkan volume dan material yang dipilih. Kami memberikan penawaran harga yang kompetitif dan jujur.</p>
                    <div class="mt-3 pt-3 border-top">
                        <span class="badge bg-light text-dark">Harga Kompetitif</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
