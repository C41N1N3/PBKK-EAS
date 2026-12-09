<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <script>(function(){try{var s=localStorage.getItem("color-scheme");if(s==="light"||s==="dark")document.querySelector('meta[name="color-scheme"]').content=s;}catch(_){}})();</script>
    <title>404 Halaman Tidak Ditemukan - FOODORDER</title>
    <link rel="stylesheet" href="/assets/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/foodorder.css">
</head>
<body>
<main class="container py-5">
    <div class="fo-card p-4 p-md-5 mx-auto text-center" style="max-width: 560px;">
        <p class="fo-badge is-warn mb-3">Error 404</p>
        <h1 class="h3 fw-bold mb-2">Halaman Tidak Ditemukan</h1>
        <p class="fo-muted mb-4">
            <?php if (ENVIRONMENT !== 'production' && isset($message)) : ?>
                <?= esc($message) ?>
            <?php else : ?>
                Tautan atau menu yang Anda buka sudah tidak tersedia.
            <?php endif; ?>
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-2">
            <a href="/" class="btn-fo-primary">Kembali ke Beranda</a>
            <a href="/menu" class="btn-fo-outline">Jelajahi Menu</a>
        </div>
    </div>
</main>
</body>
</html>
