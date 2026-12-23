<?php
/** Layout server-rendered bersama untuk halaman setelah login. */

function taskflow_navigation_items(string $role): array
{
    if ($role === 'admin') {
        return [
            ['key' => 'dashboard', 'label' => 'Dashboard Admin', 'href' => 'admin/index.php'],
            ['key' => 'users', 'label' => 'Pengguna', 'href' => 'admin/users/index.php'],
            ['key' => 'profile', 'label' => 'Ganti Password', 'href' => 'profile/password.php'],
        ];
    }

    return [
        ['key' => 'dashboard', 'label' => 'Dashboard', 'href' => 'dashboard/index.php'],
        ['key' => 'tasks', 'label' => 'Tugas', 'href' => 'tasks/index.php'],
        ['key' => 'categories', 'label' => 'Kategori', 'href' => 'categories/index.php'],
        ['key' => 'profile', 'label' => 'Ganti Password', 'href' => 'profile/password.php'],
    ];
}

function taskflow_app_layout_start(
    string $pageTitle,
    string $subtitle = '',
    string $activeMenu = 'dashboard',
    ?array $primaryAction = null
): void {
    $role = current_user_role() === 'admin' ? 'admin' : 'user';
    $roleLabel = $role === 'admin' ? 'Administrator' : 'Pengguna';
    $items = taskflow_navigation_items($role);
    ?>
    <!doctype html>
    <html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title><?= e($pageTitle) ?> | TaskFlow</title>
        <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
        <script src="<?= e(base_url('assets/js/app.js')) ?>" defer></script>
    </head>
    <body>
        <a class="skip-link" href="#main-content">Lewati ke konten utama</a>
        <div class="app-layout">
            <header class="mobile-header">
                <h1>TaskFlow</h1>
                <button class="hamburger" type="button" aria-label="Buka navigasi" aria-controls="app-sidebar" aria-expanded="false">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </header>
            <button class="sidebar-overlay" type="button" aria-label="Tutup navigasi" tabindex="-1"></button>
            <aside class="sidebar" id="app-sidebar" aria-label="Navigasi utama">
                <div class="sidebar-brand">
                    <a href="<?= e(base_url($role === 'admin' ? 'admin/index.php' : 'dashboard/index.php')) ?>">
                        <h1>TaskFlow</h1>
                    </a>
                    <p>Ruang tugas pribadi</p>
                </div>
                <nav class="sidebar-nav" aria-label="Menu aplikasi">
                    <section class="nav-section" aria-labelledby="nav-main-label">
                        <h2 class="nav-section-title" id="nav-main-label">Menu utama</h2>
                        <?php foreach ($items as $item): ?>
                            <a class="nav-link<?= $activeMenu === $item['key'] ? ' active' : '' ?>"
                               href="<?= e(base_url($item['href'])) ?>"
                               <?= $activeMenu === $item['key'] ? 'aria-current="page"' : '' ?>>
                                <?= e($item['label']) ?>
                            </a>
                        <?php endforeach; ?>
                    </section>
                </nav>
                <footer class="sidebar-footer">
                    <div class="sidebar-user">
                        <div>
                            <div class="sidebar-user-name"><?= e(current_user_name()) ?></div>
                            <div class="sidebar-user-role"><?= e($roleLabel) ?></div>
                        </div>
                    </div>
                    <form method="post" action="<?= e(base_url('logout.php')) ?>" class="sidebar-logout-form">
                        <?= csrf_field() ?>
                        <button class="nav-link nav-logout" type="submit">Keluar</button>
                    </form>
                </footer>
            </aside>
            <main class="main-content" id="main-content" tabindex="-1">
                <header class="page-header">
                    <div>
                        <h1><?= e($pageTitle) ?></h1>
                        <?php if ($subtitle !== ''): ?>
                            <p class="page-subtitle"><?= e($subtitle) ?></p>
                        <?php endif; ?>
                    </div>
                    <?php if ($primaryAction !== null): ?>
                        <a class="btn btn-primary" href="<?= e(base_url($primaryAction['href'])) ?>">
                            <?= e($primaryAction['label']) ?>
                        </a>
                    <?php endif; ?>
                </header>
                <?= render_flash_messages() ?>
    <?php
}

function taskflow_render_stat(string $label, int $value, string $modifier = ''): void
{
    $safeModifier = in_array($modifier, ['stat-overdue', 'stat-completed', 'stat-progress'], true)
        ? ' ' . $modifier
        : '';
    ?>
    <div class="stat-card<?= e($safeModifier) ?>">
        <dt class="stat-card-label"><?= e($label) ?></dt>
        <dd class="stat-card-value"><?= $value ?></dd>
    </div>
    <?php
}

function taskflow_app_layout_end(): void
{
    ?>
                <footer class="app-footer">
                    <p>TaskFlow · Manajemen tugas pribadi</p>
                </footer>
            </main>
        </div>
    </body>
    </html>
    <?php
}
