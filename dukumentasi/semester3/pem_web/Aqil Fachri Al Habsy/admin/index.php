<?php
/** Dashboard admin hanya menampilkan angka agregat, tanpa rincian tugas. */
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/layout.php';

require_role('admin');

$userStats = null;
$taskStats = null;
$dashboardError = '';

try {
    $pdo = db();
    $usersQuery = $pdo->query(
        "SELECT COUNT(*) AS total,
                COALESCE(SUM(status = 'active'), 0) AS active,
                COALESCE(SUM(status = 'inactive'), 0) AS inactive
         FROM users
         WHERE role = 'user'"
    );
    $userStats = $usersQuery->fetch();

    $tasksQuery = $pdo->query(
        "SELECT COUNT(*) AS total,
                COALESCE(SUM(status <> 'completed'), 0) AS active,
                COALESCE(SUM(status = 'completed'), 0) AS completed
         FROM tasks"
    );
    $taskStats = $tasksQuery->fetch();
} catch (PDOException $e) {
    error_log('TaskFlow Admin Dashboard Error: ' . $e->getMessage());
    http_response_code(500);
    $dashboardError = 'Statistik sistem belum dapat dimuat. Silakan coba lagi.';
}

taskflow_app_layout_start(
    'Dashboard Admin',
    'Ringkasan akun dan aktivitas sistem.',
    'dashboard',
    ['label' => 'Tambah Pengguna', 'href' => 'admin/users/create.php']
);
?>
<?php if ($dashboardError !== ''): ?>
    <section class="card" aria-live="polite">
        <p class="form-error" role="alert"><?= e($dashboardError) ?></p>
    </section>
<?php else: ?>
    <section aria-labelledby="account-summary-heading">
        <h2 class="section-heading" id="account-summary-heading">Akun pengguna</h2>
        <dl class="stats-grid">
            <?php taskflow_render_stat('Total pengguna', (int) $userStats['total']); ?>
            <?php taskflow_render_stat('Akun aktif', (int) $userStats['active'], 'stat-completed'); ?>
            <?php taskflow_render_stat('Akun nonaktif', (int) $userStats['inactive'], 'stat-overdue'); ?>
        </dl>
    </section>

    <section aria-labelledby="task-summary-heading">
        <h2 class="section-heading" id="task-summary-heading">Ringkasan tugas sistem</h2>
        <dl class="stats-grid">
            <?php taskflow_render_stat('Total tugas', (int) $taskStats['total']); ?>
            <?php taskflow_render_stat('Belum selesai', (int) $taskStats['active'], 'stat-progress'); ?>
            <?php taskflow_render_stat('Selesai', (int) $taskStats['completed'], 'stat-completed'); ?>
        </dl>
        <p class="text-muted text-sm privacy-note">Dashboard ini hanya menampilkan hitungan agregat. Isi tugas pribadi tidak ditampilkan.</p>
    </section>
<?php endif; ?>
<?php taskflow_app_layout_end(); ?>
