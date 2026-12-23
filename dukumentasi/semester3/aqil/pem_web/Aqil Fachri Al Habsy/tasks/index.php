<?php
/** Daftar tugas pribadi dengan pencarian, filter, sorting, dan pagination. */
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/layout.php';
require_once dirname(__DIR__) . '/includes/task_form.php';

require_role('user');
require_get_or_post();
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit('Method Not Allowed.');
}

function taskflow_tasks_page_url(array $filters, int $page): string
{
    $filters['page'] = $page;
    return base_url('tasks/index.php') . '?' . http_build_query($filters);
}

$perPage = 10;
$q = mb_substr(query('q'), 0, 160);
$status = query('status');
$priority = query('priority');
$sort = query('sort', 'due_date');
$direction = strtolower(query('direction', 'asc'));
$filterWarning = '';

if ($status !== '' && !in_array($status, ALLOWED_STATUSES, true)) {
    $status = '';
    $filterWarning = 'Filter status tidak dikenal dan telah diabaikan.';
}
if ($priority !== '' && !in_array($priority, ALLOWED_PRIORITIES, true)) {
    $priority = '';
    $filterWarning = 'Filter prioritas tidak dikenal dan telah diabaikan.';
}
if (!in_array($sort, ALLOWED_SORT_COLS, true)) {
    $sort = 'due_date';
}
if (!in_array($direction, ALLOWED_SORT_DIR, true)) {
    $direction = 'asc';
}

$tasks = [];
$categories = [];
$total = 0;
$categoryFilter = null;
$page = max(1, query_int('page', 1));
$listError = '';

try {
    $pdo = db();
    $categoryQuery = $pdo->prepare(
        'SELECT id, name FROM categories WHERE user_id = :user_id ORDER BY name ASC'
    );
    $categoryQuery->execute(['user_id' => current_user_id()]);
    $categories = $categoryQuery->fetchAll();
    $ownedCategoryIds = array_map(static fn(array $category): int => (int) $category['id'], $categories);

    $categoryFilter = null;
    $rawCategory = query('category_id');
    if ($rawCategory !== '') {
        $parsedCategory = filter_var($rawCategory, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($parsedCategory !== false && in_array((int) $parsedCategory, $ownedCategoryIds, true)) {
            $categoryFilter = (int) $parsedCategory;
        } else {
            $filterWarning = 'Filter kategori tidak tersedia dan telah diabaikan.';
        }
    }

    $conditions = ['t.user_id = :user_id'];
    $params = ['user_id' => current_user_id()];
    if ($q !== '') {
        $conditions[] = 't.title LIKE :search';
        $params['search'] = '%' . $q . '%';
    }
    if ($status !== '') {
        $conditions[] = 't.status = :status';
        $params['status'] = $status;
    }
    if ($priority !== '') {
        $conditions[] = 't.priority = :priority';
        $params['priority'] = $priority;
    }
    if ($categoryFilter !== null) {
        $conditions[] = 't.category_id = :category_id';
        $params['category_id'] = $categoryFilter;
    }
    $whereSql = implode(' AND ', $conditions);

    $count = $pdo->prepare('SELECT COUNT(*) FROM tasks AS t WHERE ' . $whereSql);
    $count->execute($params);
    $total = (int) $count->fetchColumn();
    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $sortColumns = [
        'created_at' => 't.created_at',
        'updated_at' => 't.updated_at',
        'due_date' => 't.due_date',
        'title' => 't.title',
        'priority' => 't.priority',
        'status' => 't.status',
    ];
    $orderColumn = $sortColumns[$sort];
    $directionSql = strtoupper($direction);
    $orderSql = $sort === 'due_date'
        ? '(t.due_date IS NULL) ASC, ' . $orderColumn . ' ' . $directionSql . ', t.id DESC'
        : $orderColumn . ' ' . $directionSql . ', t.id DESC';

    $list = $pdo->prepare(
        'SELECT t.id, t.title, t.priority, t.status, t.start_date, t.due_date,
                c.name AS category_name
         FROM tasks AS t
         LEFT JOIN categories AS c
           ON c.id = t.category_id AND c.user_id = t.user_id
         WHERE ' . $whereSql . '
         ORDER BY ' . $orderSql . '
         LIMIT :limit OFFSET :offset'
    );
    foreach ($params as $name => $value) {
        $list->bindValue(':' . $name, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $list->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $list->bindValue(':offset', $offset, PDO::PARAM_INT);
    $list->execute();
    $tasks = $list->fetchAll();
} catch (PDOException $e) {
    error_log('TaskFlow Task List Error: ' . $e->getMessage());
    http_response_code(500);
    $listError = 'Daftar tugas belum dapat dimuat. Silakan coba lagi.';
}

$filterParams = array_filter([
    'q' => $q,
    'status' => $status,
    'priority' => $priority,
    'category_id' => $categoryFilter ?? null,
    'sort' => $sort,
    'direction' => $direction,
], static fn($value): bool => $value !== null && $value !== '');
$hasFilters = $q !== '' || $status !== '' || $priority !== '' || $categoryFilter !== null;
$firstItem = $total === 0 ? 0 : (($page - 1) * $perPage) + 1;
$lastItem = min($page * $perPage, $total);
$today = (new DateTimeImmutable('today'))->format('Y-m-d');

taskflow_app_layout_start(
    'Tugas',
    'Cari, filter, dan atur tugas pribadi Anda.',
    'tasks',
    ['label' => 'Tambah Tugas', 'href' => 'tasks/create.php']
);
?>
<?php if ($listError !== ''): ?>
    <section class="card" aria-live="polite"><p class="form-error" role="alert"><?= e($listError) ?></p></section>
<?php else: ?>
    <?php if ($filterWarning !== ''): ?>
        <p class="alert alert-info" role="status"><?= e($filterWarning) ?></p>
    <?php endif; ?>
    <form class="filters-bar task-filters" method="get" action="<?= e(base_url('tasks/index.php')) ?>">
        <div class="filter-group search-input">
            <label for="task-search">Cari judul tugas</label>
            <input class="form-control" id="task-search" name="q" type="search" maxlength="160" value="<?= e($q) ?>">
        </div>
        <div class="filter-group">
            <label for="filter-status">Status</label>
            <select class="form-control" id="filter-status" name="status">
                <option value="">Semua status</option>
                <option value="todo"<?= $status === 'todo' ? ' selected' : '' ?>>Belum dimulai</option>
                <option value="in_progress"<?= $status === 'in_progress' ? ' selected' : '' ?>>Dikerjakan</option>
                <option value="completed"<?= $status === 'completed' ? ' selected' : '' ?>>Selesai</option>
            </select>
        </div>
        <div class="filter-group">
            <label for="filter-priority">Prioritas</label>
            <select class="form-control" id="filter-priority" name="priority">
                <option value="">Semua prioritas</option>
                <option value="low"<?= $priority === 'low' ? ' selected' : '' ?>>Rendah</option>
                <option value="medium"<?= $priority === 'medium' ? ' selected' : '' ?>>Sedang</option>
                <option value="high"<?= $priority === 'high' ? ' selected' : '' ?>>Tinggi</option>
            </select>
        </div>
        <div class="filter-group">
            <label for="filter-category">Kategori</label>
            <select class="form-control" id="filter-category" name="category_id">
                <option value="">Semua kategori</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>"<?= $categoryFilter === (int) $category['id'] ? ' selected' : '' ?>><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-group">
            <label for="filter-sort">Urutkan</label>
            <select class="form-control" id="filter-sort" name="sort">
                <?php foreach (['due_date' => 'Tenggat', 'created_at' => 'Tanggal dibuat', 'updated_at' => 'Terakhir diubah', 'title' => 'Judul', 'priority' => 'Prioritas', 'status' => 'Status'] as $value => $label): ?>
                    <option value="<?= e($value) ?>"<?= $sort === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="filter-group">
            <label for="filter-direction">Arah</label>
            <select class="form-control" id="filter-direction" name="direction">
                <option value="asc"<?= $direction === 'asc' ? ' selected' : '' ?>>Naik</option>
                <option value="desc"<?= $direction === 'desc' ? ' selected' : '' ?>>Turun</option>
            </select>
        </div>
        <div class="task-filter-actions">
            <button class="btn btn-primary btn-sm" type="submit">Terapkan</button>
            <?php if ($hasFilters): ?><a class="btn btn-secondary btn-sm" href="<?= e(base_url('tasks/index.php')) ?>">Reset</a><?php endif; ?>
        </div>
    </form>

    <div class="task-list-summary" role="status">
        <p>Menampilkan <?= $firstItem ?>–<?= $lastItem ?> dari <?= $total ?> tugas</p>
    </div>

    <?php if ($tasks !== []): ?>
        <div class="table-container data-table-responsive">
            <table class="data-table">
                <caption class="sr-only">Daftar tugas pribadi</caption>
                <thead>
                    <tr>
                        <th scope="col">Tugas</th>
                        <th scope="col">Kategori</th>
                        <th scope="col">Prioritas</th>
                        <th scope="col">Status</th>
                        <th scope="col">Tenggat</th>
                        <th scope="col"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tasks as $task): ?>
                        <?php
                        $taskId = (int) $task['id'];
                        [$statusLabel, $statusClass] = taskflow_status_meta($task['status']);
                        [$priorityLabel, $priorityClass] = taskflow_priority_meta($task['priority']);
                        $overdue = $task['due_date'] !== null
                            && $task['due_date'] < $today
                            && $task['status'] !== 'completed';
                        ?>
                        <tr>
                            <td class="task-title-cell"><?= e($task['title']) ?></td>
                            <td><?= $task['category_name'] !== null ? e($task['category_name']) : '<span class="text-muted">Tanpa kategori</span>' ?></td>
                            <td><span class="badge <?= e($priorityClass) ?>"><?= e($priorityLabel) ?></span></td>
                            <td><span class="badge <?= e($statusClass) ?>"><?= e($statusLabel) ?></span></td>
                            <td>
                                <?php if ($task['due_date'] === null): ?>
                                    <span class="text-muted">Tanpa tenggat</span>
                                <?php else: ?>
                                    <time datetime="<?= e($task['due_date']) ?>"<?= $overdue ? ' class="text-danger"' : '' ?>><?= e(taskflow_format_date($task['due_date'])) ?></time>
                                    <?php if ($overdue): ?><span class="sr-only">, terlambat</span><?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="table-actions">
                                    <a class="btn btn-secondary btn-sm" href="<?= e(base_url('tasks/edit.php?id=' . $taskId)) ?>">Edit</a>
                                    <a class="btn btn-danger btn-sm" href="<?= e(base_url('tasks/delete.php?id=' . $taskId)) ?>">Hapus</a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <?php
            $startPage = max(1, $page - 2);
            $endPage = min($totalPages, $page + 2);
            ?>
            <nav class="pagination" aria-label="Halaman daftar tugas">
                <?php if ($page > 1): ?>
                    <a href="<?= e(taskflow_tasks_page_url($filterParams, $page - 1)) ?>" aria-label="Halaman sebelumnya">Sebelumnya</a>
                <?php else: ?>
                    <span class="disabled" aria-disabled="true">Sebelumnya</span>
                <?php endif; ?>
                <?php if ($startPage > 1): ?>
                    <a href="<?= e(taskflow_tasks_page_url($filterParams, 1)) ?>">1</a>
                    <?php if ($startPage > 2): ?><span aria-hidden="true">…</span><?php endif; ?>
                <?php endif; ?>
                <?php for ($number = $startPage; $number <= $endPage; $number++): ?>
                    <?php if ($number === $page): ?>
                        <span class="active" aria-current="page"><?= $number ?></span>
                    <?php else: ?>
                        <a href="<?= e(taskflow_tasks_page_url($filterParams, $number)) ?>"><?= $number ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($endPage < $totalPages): ?>
                    <?php if ($endPage < $totalPages - 1): ?><span aria-hidden="true">…</span><?php endif; ?>
                    <a href="<?= e(taskflow_tasks_page_url($filterParams, $totalPages)) ?>"><?= $totalPages ?></a>
                <?php endif; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="<?= e(taskflow_tasks_page_url($filterParams, $page + 1)) ?>" aria-label="Halaman berikutnya">Berikutnya</a>
                <?php else: ?>
                    <span class="disabled" aria-disabled="true">Berikutnya</span>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php elseif ($hasFilters): ?>
        <section class="card empty-state">
            <h2>Tidak ada tugas yang cocok</h2>
            <p>Coba ubah pencarian atau filter yang dipilih.</p>
            <a class="btn btn-secondary" href="<?= e(base_url('tasks/index.php')) ?>">Reset filter</a>
        </section>
    <?php else: ?>
        <section class="card empty-state">
            <div class="empty-state-icon" aria-hidden="true">＋</div>
            <h2>Belum ada tugas</h2>
            <p>Buat tugas pertama Anda untuk mulai mengatur pekerjaan dan tenggat.</p>
            <a class="btn btn-primary" href="<?= e(base_url('tasks/create.php')) ?>">Tambah tugas pertama</a>
        </section>
    <?php endif; ?>
<?php endif; ?>
<?php taskflow_app_layout_end(); ?>
