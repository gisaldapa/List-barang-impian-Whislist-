<?php
session_start();
// Proteksi halaman: Tendang ke login jika belum masuk
if (!isset($_SESSION["login"])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Fancy Wishlist App - Media & Hiburan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css"> 
</head>
<body style="background-color: #f4f6f9;">

    <?php include 'navbar.php'; ?>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card p-4 shadow-sm border-0 text-center" style="background: #fff; border-radius: 15px;">
                    <h3 class="fw-bold mb-4" style="color: #2c3e50;">
                        <i class="fa-solid fa-photo-film text-primary me-2 floating-element"></i> Pojok Inspirasi Menabung
                    </h3>
                    
                    <div class="ratio ratio-16x9 mb-4 shadow" style="border-radius: 12px; overflow: hidden; border: 4px solid #fff;">
                        <video width="100%" controls>
                            <source src="videoku.mp4" type="video/mp4">
                            Browser kamu tidak mendukung pemutaran video ini.
                        </video>
                    </div>

                    <hr class="text-muted my-4">

                    <h5 class="fw-bold mb-3 text-muted">
                        <i class="fa-solid fa-music text-success me-2"></i> Musik Pengiring Komitmen
                    </h5>
                    <div class="d-flex justify-content-center">
                        <audio controls class="w-100 shadow-inner" style="max-width: 500px; height: 45px;">
                            <source src="./musikku.mp3.mpeg" type="audio/mpeg">
                            Browser kamu tidak mendukung pemutaran audio ini.
                        </audio>
                    </div>

                    <div class="alert alert-info mt-4 small text-start shadow-inner" style="border-radius: 10px;">
                        <i class="fa-solid fa-circle-info me-2 text-primary"></i> 
                        <strong>Tips Sukses:</strong> Sambil merencanakan barang impianmu di halaman utama, tonton video inspirasi dan dengarkan musik relaksasi ini agar fokus menabungmu tetap terjaga!
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>