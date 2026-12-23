<?php
/** Dashboard ringkasan tugas pribadi. */
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/layout.php';

require_role('user');

$stats = null;
$upcomingTasks = [];
$dashboardError = '';
$today = (new DateTimeImmutable('today'))->format('Y-m-d');

try {
    $pdo = db();
    $statsQuery = $pdo->prepare(
        'SELECT COUNT(*) AS total,
                COALESCE(SUM(status = \'todo\'), 0) AS todo,
                COALESCE(SUM(status = \'in_progress\'), 0) AS in_progress,
                COALESCE(SUM(status = \'completed\'), 0) AS completed,
                COALESCE(SUM(due_date < :today_overdue AND status <> \'completed\'), 0) AS overdue
         FROM tasks
         WHERE user_id = :user_id'
    );
    $statsQuery->execute([
        'today_overdue' => $today,
        'user_id' => current_user_id(),
    ]);
    $stats = $statsQuery->fetch();

    $upcomingQuery = $pdo->prepare(
        'SELECT t.title, t.priority, t.due_date,
                c.name AS category_name, c.color AS category_color
         FROM tasks AS t
         LEFT JOIN categories AS c
           ON c.id = t.category_id AND c.user_id = t.user_id
         WHERE t.user_id = :user_id
           AND t.status <> \'completed\'
           AND t.due_date IS NOT NULL
           AND t.due_date >= :today_upcoming
         ORDER BY t.due_date ASC, t.id ASC
         LIMIT 5'
    );
    $upcomingQuery->execute([
        'user_id' => current_user_id(),
        'today_upcoming' => $today,
    ]);
    $upcomingTasks = $upcomingQuery->fetchAll();
} catch (PDOException $e) {
    error_log('TaskFlow User Dashboard Error: ' . $e->getMessage());
    http_response_code(500);
    $dashboardError = 'Ringkasan tugas belum dapat dimuat. Silakan coba lagi.';
}

$date = new DateTimeImmutable('today');
$months = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];
$todayLabel = $date->format('j') . ' ' . $months[(int) $date->format('n')] . ' ' . $date->format('Y');

taskflow_app_layout_start(
    'Dashboard',
    'Halo, ' . current_user_name() . '. Ringkasan tugas per ' . $todayLabel,
    'dashboard',
    ['label' => 'Tambah Tugas', 'href' => 'tasks/create.php']
);
?>
<?php if ($dashboardError !== ''): ?>
    <section class="card" aria-live="polite">
        <p class="form-error" role="alert"><?= e($dashboardError) ?></p>
    </section>
<?php else: ?>
    <section aria-labelledby="task-summary-heading">
        <h2 class="sr-only" id="task-summary-heading">Ringkasan tugas</h2>
        <dl class="stats-grid">
            <?php taskflow_render_stat('Semua tugas', (int) $stats['total']); ?>
            <?php taskflow_render_stat('Belum dimulai', (int) $stats['todo']); ?>
            <?php taskflow_render_stat('Dikerjakan', (int) $stats['in_progress'], 'stat-progress'); ?>
            <?php taskflow_render_stat('Selesai', (int) $stats['completed'], 'stat-completed'); ?>
            <?php taskflow_render_stat('Terlambat', (int) $stats['overdue'], 'stat-overdue'); ?>
        </dl>
    </section>

    <section class="card dashboard-section" aria-labelledby="upcoming-heading">
        <div class="card-header">
            <div>
                <h2 id="upcoming-heading">Tugas terdekat</h2>
                <p class="text-muted text-sm">Tugas aktif dengan tenggat paling dekat.</p>
            </div>
            <a class="btn btn-secondary btn-sm" href="<?= e(base_url('tasks/index.php')) ?>">Lihat semua tugas</a>
        </div>

        <?php if ($upcomingTasks !== []): ?>
            <div class="data-table-responsive">
                <table class="data-table">
                    <caption class="sr-only">Daftar lima tugas aktif dengan tenggat terdekat</caption>
                    <thead>
                        <tr>
                            <th scope="col">Tugas</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Prioritas</th>
                            <th scope="col">Tenggat</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($upcomingTasks as $task): ?>
                            <?php
                            $priorityLabels = [
                                'low' => ['Rendah', 'badge-low'],
                                'medium' => ['Sedang', 'badge-medium'],
                                'high' => ['Tinggi', 'badge-high'],
                            ];
                            $priority = $priorityLabels[$task['priority']] ?? $priorityLabels['medium'];
                            $categoryColor = is_string($task['category_color'])
                                && preg_match('/^#[0-9A-Fa-f]{6}$/D', $task['category_color'])
                                ? $task['category_color']
                                : '#64748B';
                            ?>
                            <tr>
                                <td class="task-title-cell"><?= e($task['title']) ?></td>
                                <td>
                                    <?php if ($task['category_name'] !== null): ?>
                                        <span class="category-dot" style="background-color: <?= e($categoryColor) ?>" aria-hidden="true"></span>
                                        <?= e($task['category_name']) ?>
                                    <?php else: ?>
                                        <span class="text-muted">Tanpa kategori</span>
                                    <?php endif; ?>
                                </td>
                                <td><span class="badge <?= e($priority[1]) ?>"><?= e($priority[0]) ?></span></td>
                                <td><time datetime="<?= e($task['due_date']) ?>"><?= e(taskflow_format_date($task['due_date'])) ?></time></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php elseif ((int) $stats['total'] === 0): ?>
            <div class="empty-state">
                <div class="empty-state-icon" aria-hidden="true">＋</div>
                <h3>Belum ada tugas</h3>
                <p>Tambahkan tugas pertama Anda untuk mulai mengatur pekerjaan dan tenggat.</p>
                <a class="btn btn-primary" href="<?= e(base_url('tasks/create.php')) ?>">Tambah tugas pertama</a>
            </div>
        <?php else: ?>
            <div class="empty-state compact-empty-state">
                <h3>Tidak ada tenggat mendatang</h3>
                <p>Tugas aktif dengan tenggat hari ini atau setelahnya akan muncul di sini.</p>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
<?php taskflow_app_layout_end(); ?>
