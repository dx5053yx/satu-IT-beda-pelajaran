<?php
/**
 * Komponen tampilan bersama untuk halaman autentikasi.
 */

function auth_page_start(string $pageTitle, string $heading, string $description = ''): void
{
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
    <body class="auth-page">
        <main class="auth-container">
            <section class="auth-card" aria-labelledby="auth-heading">
                <header class="auth-logo">
                    <h1>TaskFlow</h1>
                    <p>Kelola tugas dengan lebih teratur</p>
                </header>
                <h2 id="auth-heading"><?= e($heading) ?></h2>
                <?php if ($description !== ''): ?>
                    <p class="auth-description"><?= e($description) ?></p>
                <?php endif; ?>
                <?= render_flash_messages() ?>
    <?php
}

function auth_page_end(): void
{
    ?>
            </section>
        </main>
    </body>
    </html>
    <?php
}
