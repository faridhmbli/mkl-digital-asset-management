<?php
/**
 * Fungsi untuk memproses gambar dengan Technical SEO:
 * 1. Konversi ke WebP
 * 2. Tiled Watermark
 * 3. Metadata Optimization (Stripping EXIF)
 * 4. SEO Activity Logging
 */
function process_image($source_path, $target_path, $project_id, $conn, $watermark_text = "MKL Desain Interior", $quality = 60) {
    // Cek apakah ekstensi GD aktif
    if (!extension_loaded('gd') || !function_exists('imagecreatefromjpeg')) {
        return move_uploaded_file($source_path, $target_path);
    }

    // Dapatkan info gambar
    $info = getimagesize($source_path);
    if (!$info) return false;
    $mime = $info['mime'];
    $original_size = filesize($source_path);

    // Buat resource gambar berdasarkan tipe
    $image = null;
    switch ($mime) {
        case 'image/jpeg':
        case 'image/jpg':
            $image = @imagecreatefromjpeg($source_path);
            break;
        case 'image/png':
            $image = @imagecreatefrompng($source_path);
            if ($image) {
                imagepalettetotruecolor($image);
                imagealphablending($image, true);
                imagesavealpha($image, true);
            }
            break;
    }

    if (!$image) {
        return move_uploaded_file($source_path, $target_path);
    }

    // --- PROSES TILED WATERMARK ---
    $width = imagesx($image);
    $height = imagesy($image);
    $color = imagecolorallocatealpha($image, 200, 200, 200, 80); 
    $font_size = 2;
    $text_width = strlen($watermark_text) * imagefontwidth($font_size);
    $text_height = imagefontheight($font_size);
    $padding_x = 150; 
    $padding_y = 120;

    for ($y = 40; $y < $height; $y += ($text_height + $padding_y)) {
        for ($x = 40; $x < $width; $x += ($text_width + $padding_x)) {
            imagestring($image, $font_size, $x, $y, $watermark_text, $color);
        }
    }

    // --- KONVERSI KE WEBP & OPTIMASI METADATA ---
    $path_info = pathinfo($target_path);
    $target_webp_name = $path_info['filename'] . '.webp';
    $target_webp_full = $path_info['dirname'] . '/' . $target_webp_name;
    
    $result = imagewebp($image, $target_webp_full, $quality);

    if ($result) {
        $optimized_size = filesize($target_webp_full);
        $ratio = round((($original_size - $optimized_size) / $original_size) * 100, 2);
        
        // Catat Log SEO ke Database
        $stmt = $conn->prepare("INSERT INTO seo_logs (project_id, action_type, original_size, optimized_size, compression_ratio) VALUES (?, 'WebP & SEO Optimization', ?, ?, ?)");
        $stmt->bind_param("iiid", $project_id, $original_size, $optimized_size, $ratio);
        $stmt->execute();
    }

    // Bebaskan memori
    imagedestroy($image);

    return $result ? $target_webp_name : false;
}

function is_gd_enabled() {
    return extension_loaded('gd') && function_exists('imagewebp');
}
?>
