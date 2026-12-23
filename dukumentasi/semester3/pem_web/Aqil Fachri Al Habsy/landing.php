<?php
/** Halaman pengenal publik TaskFlow. Tidak menyediakan pendaftaran publik. */
require_once __DIR__ . '/includes/bootstrap.php';

if (is_logged_in()) {
    require_login();
    redirect(base_url('index.php'));
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="TaskFlow membantu Anda mengelompokkan tugas, mengatur prioritas, dan mengikuti tenggat dalam satu tempat.">
    <title>TaskFlow — Kelola tugas dengan lebih teratur</title>
    <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body class="landing-page">
    <a class="skip-link" href="#konten-utama">Lewati ke konten utama</a>

    <header class="landing-header">
        <div class="landing-container landing-navbar">
            <a class="landing-brand" href="<?= e(base_url('index.php')) ?>" aria-label="TaskFlow, beranda">
                <span class="landing-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M5 12.5 9.2 17 19 7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <span>TaskFlow</span>
            </a>

            <nav class="landing-nav" aria-label="Navigasi landing page">
                <a class="landing-nav-link" href="#fitur">Fitur</a>
                <a class="landing-nav-link" href="#cara-kerja">Cara kerja</a>
                <a class="landing-button landing-button-small landing-button-outline" href="<?= e(base_url('login.php')) ?>">Masuk</a>
            </nav>
        </div>
    </header>

    <main id="konten-utama">
        <section class="landing-hero">
            <div class="landing-container landing-hero-grid">
                <div class="landing-hero-copy">
                    <p class="landing-eyebrow">
                        <span class="landing-eyebrow-dot" aria-hidden="true"></span>
                        Ruang kerja yang lebih teratur
                    </p>
                    <h1>Urus tugas dengan tenang. <span>Fokus pada yang penting.</span></h1>
                    <p class="landing-hero-description">
                        Catat pekerjaan, tentukan prioritas, dan pantau tenggat dari satu tempat yang sederhana.
                    </p>
                    <div class="landing-hero-actions">
                        <a class="landing-button landing-button-primary" href="<?= e(base_url('login.php')) ?>">
                            Masuk ke TaskFlow
                            <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                        <a class="landing-button landing-button-text" href="#fitur">Lihat fitur</a>
                    </div>
                    <p class="landing-account-note">Akun diberikan oleh admin. Pendaftaran publik tidak tersedia.</p>
                </div>

                <div class="landing-preview-wrap">
                    <div class="landing-preview-glow" aria-hidden="true"></div>
                    <div class="landing-preview" role="img" aria-label="Contoh dashboard TaskFlow dengan ringkasan tugas, status, kategori, prioritas, dan tenggat">
                        <div class="preview-topbar">
                            <div class="preview-brand"><span class="preview-brand-icon" aria-hidden="true">✓</span>TaskFlow</div>
                            <span class="preview-avatar" aria-hidden="true">A</span>
                        </div>
                        <div class="preview-content">
                            <div class="preview-heading">
                                <div>
                                    <p class="preview-overline">RINGKASAN TUGAS</p>
                                    <h2>Dashboard</h2>
                                </div>
                                <span class="preview-add" aria-hidden="true">+ Tugas</span>
                            </div>
                            <div class="preview-stats" aria-hidden="true">
                                <div><span>Semua</span><strong>12</strong></div>
                                <div><span>Dikerjakan</span><strong>4</strong></div>
                                <div><span>Selesai</span><strong>6</strong></div>
                            </div>
                            <div class="preview-list-heading">
                                <strong>Prioritas hari ini</strong>
                                <span>Contoh tampilan</span>
                            </div>
                            <div class="preview-task">
                                <span class="preview-check" aria-hidden="true"></span>
                                <span class="preview-task-name">Susun rencana minggu ini<small><i></i> Kuliah</small></span>
                                <span class="preview-priority">Tinggi</span>
                            </div>
                            <div class="preview-task">
                                <span class="preview-check preview-check-done" aria-hidden="true">✓</span>
                                <span class="preview-task-name preview-task-complete">Kirim revisi laporan<small><i></i> Proyek</small></span>
                                <span class="preview-done">Selesai</span>
                            </div>
                            <div class="preview-task">
                                <span class="preview-check" aria-hidden="true"></span>
                                <span class="preview-task-name">Baca materi pertemuan 8<small><i></i> Kuliah</small></span>
                                <span class="preview-date">Besok</span>
                            </div>
                        </div>
                    </div>
                    <p class="landing-preview-caption">Pratinjau antarmuka · data contoh</p>
                </div>
            </div>
        </section>

        <section class="landing-features" id="fitur" aria-labelledby="fitur-heading">
            <div class="landing-container">
                <div class="landing-section-heading">
                    <p class="landing-section-kicker">Lebih rapi, lebih jelas</p>
                    <h2 id="fitur-heading">Semua tugas, terlihat arahnya</h2>
                    <p>Hal penting tetap mudah ditemukan tanpa membuat pekerjaan terasa rumit.</p>
                </div>

                <div class="landing-feature-grid">
                    <article class="landing-feature-card">
                        <span class="landing-feature-icon feature-icon-blue" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round" /></svg>
                        </span>
                        <h3>Catat di satu tempat</h3>
                        <p>Simpan tugas dan detailnya agar tidak tercecer di banyak catatan.</p>
                    </article>
                    <article class="landing-feature-card">
                        <span class="landing-feature-icon feature-icon-amber" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 8v4l2.5 2.5M20 12a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                        </span>
                        <h3>Ingat prioritas dan tenggat</h3>
                        <p>Bedakan hal yang perlu dikerjakan sekarang dan yang sudah selesai.</p>
                    </article>
                    <article class="landing-feature-card">
                        <span class="landing-feature-icon feature-icon-green" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" /><path d="m4.5 7.8 7.5 4.4 7.5-4.4M12 12.3V21" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" /></svg>
                        </span>
                        <h3>Kelompokkan dengan kategori</h3>
                        <p>Atur tugas sesuai mata kuliah, pekerjaan, atau urusan pribadi.</p>
                    </article>
                </div>
            </div>
        </section>

        <section class="landing-how" id="cara-kerja" aria-labelledby="cara-kerja-heading">
            <div class="landing-container landing-how-grid">
                <div class="landing-section-heading landing-how-heading">
                    <p class="landing-section-kicker">Mulai dengan sederhana</p>
                    <h2 id="cara-kerja-heading">Dari tugas baru sampai selesai</h2>
                    <p>Alur singkat membantu Anda menjaga fokus sepanjang pekerjaan.</p>
                </div>
                <ol class="landing-steps">
                    <li><span>01</span><div><h3>Catat tugas</h3><p>Tulis pekerjaan dan informasi yang perlu diingat.</p></div></li>
                    <li><span>02</span><div><h3>Atur prioritas</h3><p>Pilih kategori, status, dan tenggat yang sesuai.</p></div></li>
                    <li><span>03</span><div><h3>Pantau progres</h3><p>Lihat kembali pekerjaan aktif dan tandai yang sudah selesai.</p></div></li>
                </ol>
            </div>
        </section>

        <section class="landing-privacy" aria-labelledby="privasi-heading">
            <div class="landing-container landing-privacy-panel">
                <span class="landing-privacy-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M12 3 5 6v5c0 4.5 2.8 8.1 7 10 4.2-1.9 7-5.5 7-10V6l-7-3Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" /><path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </span>
                <div>
                    <h2 id="privasi-heading">Ruang tugas tetap pribadi</h2>
                    <p>Setiap akun mengelola tugas dan kategorinya sendiri. Admin hanya melihat statistik agregat.</p>
                </div>
                <a class="landing-button landing-button-outline" href="<?= e(base_url('login.php')) ?>">Masuk</a>
            </div>
        </section>
    </main>

    <footer class="landing-footer">
        <div class="landing-container landing-footer-content">
            <a class="landing-brand landing-footer-brand" href="<?= e(base_url('index.php')) ?>">
                <span class="landing-brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M5 12.5 9.2 17 19 7" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" /></svg>
                </span>
                <span>TaskFlow</span>
            </a>
            <p>Kelola tugas dengan lebih teratur.</p>
            <a href="<?= e(base_url('login.php')) ?>">Masuk ke akun</a>
        </div>
    </footer>
</body>
</html>
