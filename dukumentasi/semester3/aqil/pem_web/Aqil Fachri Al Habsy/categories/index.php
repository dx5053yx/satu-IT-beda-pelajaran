<?php
/** Daftar kategori yang dimiliki user saat ini. */
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/layout.php';

require_role('user');
require_get_or_post();
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit('Method Not Allowed.');
}

$categories = [];
$loadError = '';
try {
    $stmt = db()->prepare(
        'SELECT c.id, c.name, c.color,
                (SELECT COUNT(*)
                 FROM tasks AS t
                 WHERE t.category_id = c.id AND t.user_id = :task_user_id) AS task_count
         FROM categories AS c
         WHERE c.user_id = :user_id
         ORDER BY c.name ASC'
    );
    $stmt->execute([
        'task_user_id' => current_user_id(),
        'user_id' => current_user_id(),
    ]);
    $categories = $stmt->fetchAll();
} catch (PDOException $e) {
    error_log('TaskFlow Category List Error: ' . $e->getMessage());
    http_response_code(500);
    $loadError = 'Daftar kategori belum dapat dimuat. Silakan coba lagi.';
}

taskflow_app_layout_start(
    'Kategori',
    'Kelompokkan tugas dengan kategori pribadi.',
    'categories',
    ['label' => 'Tambah Kategori', 'href' => 'categories/create.php']
);
?>
<?php if ($loadError !== ''): ?>
    <section class="card" aria-live="polite">
        <p class="form-error" role="alert"><?= e($loadError) ?></p>
    </section>
<?php elseif ($categories === []): ?>
    <section class="card empty-state">
        <div class="empty-state-icon" aria-hidden="true">▦</div>
        <h2>Belum ada kategori</h2>
        <p>Buat kategori untuk mengelompokkan tugas pribadi Anda.</p>
        <a class="btn btn-primary" href="<?= e(base_url('categories/create.php')) ?>">Tambah kategori pertama</a>
    </section>
<?php else: ?>
    <p class="text-muted category-list-note">Jika kategori dihapus, tugas terkait tetap tersimpan tanpa kategori.</p>
    <ul class="category-list" aria-label="Daftar kategori Anda">
        <?php foreach ($categories as $category): ?>
            <?php
            $color = is_string($category['color']) && preg_match('/^#[0-9A-Fa-f]{6}$/D', $category['color'])
                ? $category['color']
                : '#64748B';
            $categoryId = (int) $category['id'];
            ?>
            <li class="category-card">
                <div class="category-card-info">
                    <span class="category-swatch" style="background-color: <?= e($color) ?>" aria-hidden="true"></span>
                    <div>
                        <h2><?= e($category['name']) ?></h2>
                        <p class="text-muted text-sm"><?= (int) $category['task_count'] ?> tugas</p>
                    </div>
                </div>
                <div class="category-card-actions">
                    <a class="btn btn-secondary btn-sm" href="<?= e(base_url('categories/edit.php?id=' . $categoryId)) ?>">Edit</a>
                    <a class="btn btn-danger btn-sm" href="<?= e(base_url('categories/delete.php?id=' . $categoryId)) ?>">Hapus</a>
                </div>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
<?php taskflow_app_layout_end(); ?>
