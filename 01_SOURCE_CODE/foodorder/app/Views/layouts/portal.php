<?php
$uri = '/' . ltrim(uri_string(), '/');
$role = (string) ($currentRole ?? '');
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
    <title><?= esc($title ?? 'Portal Operasional - FOODORDER') ?></title>
    <link rel="stylesheet" href="/assets/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/foodorder.css">
</head>
<body>
<a href="#portal-main" class="skip-link">Lewati ke konten portal</a>

<header class="fo-header">
    <div class="container-fluid px-3 px-lg-4 py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-3">
            <a href="<?= esc(App\Controllers\BaseFoodController::portalUrl($role)) ?>" class="fo-brand">
                <img src="/assets/logo-foodorder.svg" alt="" width="32" height="32">
                <span>FOODORDER <?= strtoupper(esc($role)) ?></span>
            </a>
            <a href="/menu" class="fo-nav-link d-none d-sm-inline-flex">Katalog Publik</a>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <button type="button" id="theme-toggle" class="fo-theme-btn" aria-pressed="false">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="12" r="4"/>
                    <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/>
                </svg>
                <span data-theme-label>Mode Gelap</span>
            </button>
            <span class="fo-badge is-info"><?= esc((string) ($currentUser['name'] ?? '')) ?></span>
            <form method="post" action="/logout" class="d-inline">
                <?= csrf_field() ?>
                <button type="submit" class="btn-fo-outline">Keluar</button>
            </form>
        </div>
    </div>
</header>

<div class="fo-portal-shell">
    <aside class="fo-sidebar" aria-label="Menu navigasi portal">
        <div class="fo-muted small fw-bold text-uppercase mb-2 px-1">Navigasi Operasional</div>
        <nav class="fo-sidebar-nav">
            <?php if ($role === 'admin') : ?>
                <a href="/admin/dashboard" class="fo-sidebar-link <?= $uri === '/admin/dashboard' ? 'is-active' : '' ?>">Dashboard</a>
                <a href="/admin/categories" class="fo-sidebar-link <?= str_starts_with($uri, '/admin/categories') ? 'is-active' : '' ?>">Kategori Menu</a>
                <a href="/admin/menus" class="fo-sidebar-link <?= str_starts_with($uri, '/admin/menus') ? 'is-active' : '' ?>">Kelola Menu</a>
                <a href="/admin/orders" class="fo-sidebar-link <?= str_starts_with($uri, '/admin/orders') ? 'is-active' : '' ?>">Kelola Pesanan</a>
                <a href="/admin/users" class="fo-sidebar-link <?= str_starts_with($uri, '/admin/users') ? 'is-active' : '' ?>">Pengguna &amp; Staf</a>
                <a href="/admin/reports" class="fo-sidebar-link <?= str_starts_with($uri, '/admin/reports') ? 'is-active' : '' ?>">Laporan Penjualan</a>
                <a href="/kitchen/orders" class="fo-sidebar-link <?= str_starts_with($uri, '/kitchen') ? 'is-active' : '' ?>">Antrean Dapur</a>
                <a href="/courier/deliveries" class="fo-sidebar-link <?= str_starts_with($uri, '/courier') ? 'is-active' : '' ?>">Konsol Kurir</a>
            <?php elseif ($role === 'kitchen') : ?>
                <a href="/kitchen/orders" class="fo-sidebar-link <?= str_starts_with($uri, '/kitchen') ? 'is-active' : '' ?>">Antrean Dapur &amp; Stok</a>
                <a href="/menu" class="fo-sidebar-link">Katalog Menu</a>
                <a href="/profile" class="fo-sidebar-link">Profil Saya</a>
            <?php elseif ($role === 'courier') : ?>
                <a href="/courier/deliveries" class="fo-sidebar-link <?= str_starts_with($uri, '/courier') ? 'is-active' : '' ?>">Tugas Pengantaran</a>
                <a href="/menu" class="fo-sidebar-link">Katalog Menu</a>
                <a href="/profile" class="fo-sidebar-link">Profil Saya</a>
            <?php endif; ?>
        </nav>
    </aside>

    <main id="portal-main" class="p-3 p-lg-4">
        <?= $this->include('partials/flash') ?>
        <?= $this->renderSection('content') ?>
    </main>
</div>

<?= $this->include('partials/confirm_dialog') ?>
<script src="/assets/vendor/bootstrap.bundle.min.js" defer></script>
<script src="/assets/js/foodorder.js" defer></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
