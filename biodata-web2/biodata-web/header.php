<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biodata Web - My Personal Page</title>
    <!-- Bootswatch Lux Theme -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/lux/bootstrap.min.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Lato', sans-serif; background-color: #f8f9fa; }
        h1, h2, h3, h4 { font-family: 'Playfair Display', serif; }
        .carousel-item { height: 280px; background: linear-gradient(135deg, #1a1a2e, #16213e, #0f3460); }
        .carousel-caption h2 { font-size: 2.5rem; font-family: 'Playfair Display', serif; text-shadow: 2px 2px 8px rgba(0,0,0,0.6); }
        .carousel-caption p  { font-size: 1.1rem; }
        .carousel-item img { object-fit: cover; height: 280px; width: 100%; opacity: 0.35; }
        .header-overlay { position: absolute; top: 0; left: 0; right: 0; bottom: 0; display: flex; align-items: center; justify-content: center; flex-direction: column; text-align: center; color: #fff; }
    </style>
</head>
<body>

<!-- HEADER: 12 grid - Carousel Bootstrap -->
<div class="container-fluid p-0">
    <div id="headerCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#headerCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div style="height:280px; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);">
                    <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                        <h2><i class="bi bi-person-circle me-2"></i>Selamat Datang</h2>
                        <p>Ini adalah halaman biodata pribadi saya. Kenali saya lebih dekat yakk!</p>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div style="height:280px; background: linear-gradient(135deg, #0f3460 0%, #533483 50%, #e94560 100%);">
                    <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                        <h2><i class="bi bi-mortarboard me-2"></i>Riwayat Pendidikan</h2>
                        <p>Perjalanan akademik dari TK hingga perguruan tinggi.</p>
                    </div>
                </div>
            </div>
            <div class="carousel-item">
                <div style="height:280px; background: linear-gradient(135deg, #134e5e 0%, #71b280 100%);">
                    <div class="carousel-caption d-flex flex-column justify-content-center h-100">
                        <h2><i class="bi bi-stars me-2"></i>Prestasi & Pengalaman</h2>
                        <p>Berbagai pengalaman organisasi dan pencapaian yang membanggakan.</p>
                    </div>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#headerCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#headerCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>
