<?php
/** Daftar akun user untuk dikelola admin. */
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
require_once dirname(__DIR__, 2) . '/includes/layout.php';
require_once dirname(__DIR__, 2) . '/includes/admin_users.php';

require_role('admin');
require_get_or_post();
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit('Method Not Allowed.');
}

$perPage = 10;
$search = mb_substr(query('q'), 0, 190);
$status = query('status');
$filterWarning = '';
if ($status !== '' && !in_array($status, ALLOWED_USER_STATUS, true)) {
    $status = '';
    $filterWarning = 'Filter status tidak dikenal dan telah diabaikan.';
}

$users = [];
$total = 0;
$page = max(1, query_int('page', 1));
$listError = '';

try {
    $conditions = ["role = 'user'"];
    $params = [];
    if ($search !== '') {
        $conditions[] = '(name LIKE :search_name OR email LIKE :search_email)';
        $searchTerm = '%' . $search . '%';
        $params['search_name'] = $searchTerm;
        $params['search_email'] = $searchTerm;
    }
    if ($status !== '') {
        $conditions[] = 'status = :status';
        $params['status'] = $status;
    }
    $whereSql = implode(' AND ', $conditions);

    $count = db()->prepare('SELECT COUNT(*) FROM users WHERE ' . $whereSql);
    $count->execute($params);
    $total = (int) $count->fetchColumn();
    $totalPages = max(1, (int) ceil($total / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $list = db()->prepare(
        'SELECT id, name, email, status, created_at
         FROM users
         WHERE ' . $whereSql . '
         ORDER BY created_at DESC, id DESC
         LIMIT :limit OFFSET :offset'
    );
    foreach ($params as $name => $value) {
        $list->bindValue(':' . $name, $value, PDO::PARAM_STR);
    }
    $list->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $list->bindValue(':offset', $offset, PDO::PARAM_INT);
    $list->execute();
    $users = $list->fetchAll();
} catch (PDOException $e) {
    error_log('TaskFlow Admin User List Error: ' . $e->getMessage());
    http_response_code(500);
    $listError = 'Daftar pengguna belum dapat dimuat. Silakan coba lagi.';
}

$totalPages = max(1, (int) ceil($total / $perPage));
$firstItem = $total === 0 ? 0 : (($page - 1) * $perPage) + 1;
$lastItem = min($page * $perPage, $total);
$hasFilters = $search !== '' || $status !== '';

taskflow_app_layout_start(
    'Pengguna',
    'Buat dan kelola akun pengguna TaskFlow.',
    'users',
    ['label' => 'Tambah Pengguna', 'href' => 'admin/users/create.php']
);
?>
<?php if ($listError !== ''): ?>
    <section class="card" aria-live="polite"><p class="form-error" role="alert"><?= e($listError) ?></p></section>
<?php else: ?>
    <?php if ($filterWarning !== ''): ?><p class="alert alert-info" role="status"><?= e($filterWarning) ?></p><?php endif; ?>

    <form class="filters-bar" method="get" action="<?= e(base_url('admin/users/index.php')) ?>">
        <div class="filter-group search-input">
            <label for="user-search">Cari nama atau email</label>
            <input class="form-control" id="user-search" name="q" type="search" maxlength="190" value="<?= e($search) ?>">
        </div>
        <div class="filter-group">
            <label for="user-status-filter">Status akun</label>
            <select class="form-control" id="user-status-filter" name="status">
                <option value="">Semua status</option>
                <option value="active"<?= $status === 'active' ? ' selected' : '' ?>>Aktif</option>
                <option value="inactive"<?= $status === 'inactive' ? ' selected' : '' ?>>Nonaktif</option>
            </select>
        </div>
        <button class="btn btn-primary btn-sm" type="submit">Terapkan</button>
        <?php if ($hasFilters): ?><a class="btn btn-secondary btn-sm" href="<?= e(base_url('admin/users/index.php')) ?>">Reset</a><?php endif; ?>
    </form>

    <div class="task-list-summary" role="status">
        <p>Menampilkan <?= $firstItem ?>–<?= $lastItem ?> dari <?= $total ?> pengguna</p>
    </div>

    <?php if ($users !== []): ?>
        <div class="table-container data-table-responsive">
            <table class="data-table">
                <caption class="sr-only">Daftar akun pengguna</caption>
                <thead>
                    <tr>
                        <th scope="col">Nama</th>
                        <th scope="col">Email</th>
                        <th scope="col">Status</th>
                        <th scope="col">Dibuat pada</th>
                        <th scope="col"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                        <?php
                        $userId = (int) $user['id'];
                        $isActive = $user['status'] === 'active';
                        $createdDate = substr((string) $user['created_at'], 0, 10);
                        ?>
                        <tr>
                            <td class="task-title-cell"><?= e($user['name']) ?></td>
                            <td><?= e($user['email']) ?></td>
                            <td><span class="badge <?= $isActive ? 'badge-active' : 'badge-inactive' ?>"><?= $isActive ? 'Aktif' : 'Nonaktif' ?></span></td>
                            <td><time datetime="<?= e($user['created_at']) ?>"><?= e(taskflow_format_date($createdDate)) ?></time></td>
                            <td>
                                <div class="table-actions user-actions">
                                    <a class="btn btn-secondary btn-sm" href="<?= e(base_url('admin/users/edit.php?id=' . $userId)) ?>">Edit</a>
                                    <a class="btn btn-secondary btn-sm" href="<?= e(base_url('admin/users/reset-password.php?id=' . $userId)) ?>">Reset password</a>
                                    <form class="user-action-form" method="post" action="<?= e(base_url('admin/users/status.php')) ?>">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= $userId ?>">
                                        <input type="hidden" name="new_status" value="<?= $isActive ? 'inactive' : 'active' ?>">
                                        <input type="hidden" name="return_q" value="<?= e($search) ?>">
                                        <input type="hidden" name="return_status" value="<?= e($status) ?>">
                                        <input type="hidden" name="return_page" value="<?= $page ?>">
                                        <button class="btn <?= $isActive ? 'btn-danger' : 'btn-primary' ?> btn-sm" type="submit"
                                                data-confirm="<?= $isActive ? 'Nonaktifkan akun pengguna ini?' : 'Aktifkan kembali akun pengguna ini?' ?>">
                                            <?= $isActive ? 'Nonaktifkan' : 'Aktifkan' ?>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <?php if ($totalPages > 1): ?>
            <?php $startPage = max(1, $page - 2); $endPage = min($totalPages, $page + 2); ?>
            <nav class="pagination" aria-label="Halaman daftar pengguna">
                <?php if ($page > 1): ?>
                    <a href="<?= e(taskflow_admin_users_list_url($search, $status, $page - 1)) ?>" aria-label="Halaman sebelumnya">Sebelumnya</a>
                <?php else: ?>
                    <span class="disabled" aria-disabled="true">Sebelumnya</span>
                <?php endif; ?>
                <?php if ($startPage > 1): ?>
                    <a href="<?= e(taskflow_admin_users_list_url($search, $status, 1)) ?>">1</a>
                    <?php if ($startPage > 2): ?><span aria-hidden="true">…</span><?php endif; ?>
                <?php endif; ?>
                <?php for ($number = $startPage; $number <= $endPage; $number++): ?>
                    <?php if ($number === $page): ?>
                        <span class="active" aria-current="page"><?= $number ?></span>
                    <?php else: ?>
                        <a href="<?= e(taskflow_admin_users_list_url($search, $status, $number)) ?>"><?= $number ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($endPage < $totalPages): ?>
                    <?php if ($endPage < $totalPages - 1): ?><span aria-hidden="true">…</span><?php endif; ?>
                    <a href="<?= e(taskflow_admin_users_list_url($search, $status, $totalPages)) ?>"><?= $totalPages ?></a>
                <?php endif; ?>
                <?php if ($page < $totalPages): ?>
                    <a href="<?= e(taskflow_admin_users_list_url($search, $status, $page + 1)) ?>" aria-label="Halaman berikutnya">Berikutnya</a>
                <?php else: ?>
                    <span class="disabled" aria-disabled="true">Berikutnya</span>
                <?php endif; ?>
            </nav>
        <?php endif; ?>
    <?php elseif ($hasFilters): ?>
        <section class="card empty-state">
            <h2>Tidak ada pengguna yang cocok</h2>
            <p>Coba ubah pencarian atau filter status.</p>
            <a class="btn btn-secondary" href="<?= e(base_url('admin/users/index.php')) ?>">Reset filter</a>
        </section>
    <?php else: ?>
        <section class="card empty-state">
            <h2>Belum ada akun pengguna</h2>
            <p>Buat akun pertama agar pengguna dapat mulai memakai TaskFlow.</p>
            <a class="btn btn-primary" href="<?= e(base_url('admin/users/create.php')) ?>">Tambah pengguna pertama</a>
        </section>
    <?php endif; ?>
<?php endif; ?>
<?php taskflow_app_layout_end(); ?>
