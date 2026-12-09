<?php
$uri = '/' . ltrim(uri_string(), '/');
$isLoggedIn = (bool) session()->get('logged_in');
$role = (string) ($currentRole ?? '');
$portalHref = App\Controllers\BaseFoodController::portalUrl($role);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <script>
        (function () {
            try {
                var s = localStorage.getItem('color-scheme');
                if (s === 'light' || s === 'dark') {
                    document.querySelector('meta[name="color-scheme"]').setAttribute('content', s);
                }
            } catch (_) {}
        })();
    </script>
    <title><?= esc($title ?? 'FOODORDER') ?></title>
    <link rel="stylesheet" href="/assets/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/foodorder.css">
</head>
<body>
<a href="#main-content" class="skip-link">Lewati ke konten utama</a>

<header class="fo-header">
    <nav class="navbar navbar-expand-lg" aria-label="Navigasi utama">
        <div class="container py-1">
            <a href="/" class="fo-brand">
                <img src="/assets/logo-foodorder.svg" alt="" width="34" height="34">
                <span>FOODORDER</span>
            </a>

            <button class="navbar-toggler btn-fo-outline d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavCollapse" aria-controls="mainNavCollapse" aria-expanded="false" aria-label="Buka menu navigasi">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <span>Menu</span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavCollapse">
                <ul class="navbar-nav me-auto ms-lg-3 gap-1 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a href="/" class="fo-nav-link <?= $uri === '/' ? 'is-active' : '' ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a href="/menu" class="fo-nav-link <?= str_starts_with($uri, '/menu') ? 'is-active' : '' ?>">Katalog Menu</a>
                    </li>
                    <?php if ($isLoggedIn) : ?>
                        <li class="nav-item">
                            <a href="/cart" class="fo-nav-link <?= $uri === '/cart' ? 'is-active' : '' ?>">
                                <span>Keranjang</span>
                                <span class="fo-cart-pill fo-num"><?= (int) ($cartCount ?? 0) ?></span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="/orders" class="fo-nav-link <?= str_starts_with($uri, '/orders') ? 'is-active' : '' ?>">Pesanan Saya</a>
                        </li>
                        <li class="nav-item">
                            <a href="/profile" class="fo-nav-link <?= $uri === '/profile' ? 'is-active' : '' ?>">Profil</a>
                        </li>
                        <?php if (in_array($role, ['admin', 'kitchen', 'courier'], true)) : ?>
                            <li class="nav-item">
                                <a href="<?= esc($portalHref) ?>" class="fo-nav-link">
                                    <?= match ($role) {
                                        'admin'   => 'Portal Admin',
                                        'kitchen' => 'Portal Dapur',
                                        'courier' => 'Portal Kurir',
                                        default   => 'Portal',
                                    } ?>
                                </a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                    <button type="button" id="theme-toggle" class="fo-theme-btn" aria-pressed="false">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="12" cy="12" r="4"/>
                            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
                        </svg>
                        <span data-theme-label>Mode Gelap</span>
                    </button>

                    <?php if ($isLoggedIn) : ?>
                        <span class="fo-muted small fw-semibold px-1"><?= esc((string) ($currentUser['name'] ?? '')) ?></span>
                        <form method="post" action="/logout" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn-fo-outline">Keluar</button>
                        </form>
                    <?php else : ?>
                        <a href="/login" class="btn-fo-outline">Masuk</a>
                        <a href="/register" class="btn-fo-primary">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<main id="main-content" class="container py-4">
    <?= $this->include('partials/flash') ?>
    <?= $this->renderSection('content') ?>
</main>

<footer class="fo-footer">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 small">
        <div>
            <strong>FOODORDER</strong> &middot; Pemesanan Makanan Nusantara Online (CodeIgniter 4 &amp; MySQL 8)
        </div>
        <div>
            PBKK D Kelompok 15 &middot; Layanan Dapur Pusat Surabaya
        </div>
    </div>
</footer>

<?= $this->include('partials/confirm_dialog') ?>
<script src="/assets/vendor/bootstrap.bundle.min.js" defer></script>
<script src="/assets/js/foodorder.js" defer></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
