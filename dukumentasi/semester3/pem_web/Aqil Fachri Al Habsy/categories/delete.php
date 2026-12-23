<?php
/** Konfirmasi GET dan penghapusan POST kategori milik user saat ini. */
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/layout.php';

require_role('user');
require_get_or_post();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();
    $categoryId = filter_var(input('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
} else {
    $categoryId = query_int('id');
}

if (!is_int($categoryId) || $categoryId < 1) {
    http_response_code(404);
    exit('Kategori tidak ditemukan.');
}

try {
    $lookup = db()->prepare(
        'SELECT c.id, c.name,
                (SELECT COUNT(*) FROM tasks AS t
                 WHERE t.category_id = c.id AND t.user_id = :task_user_id) AS task_count
         FROM categories AS c
         WHERE c.id = :id AND c.user_id = :user_id
         LIMIT 1'
    );
    $lookup->execute([
        'task_user_id' => current_user_id(),
        'id' => $categoryId,
        'user_id' => current_user_id(),
    ]);
    $category = $lookup->fetch();
} catch (PDOException $e) {
    error_log('TaskFlow Category Delete Lookup Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Kategori belum dapat dimuat. Silakan coba lagi.');
}

if (!$category) {
    http_response_code(404);
    exit('Kategori tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $delete = db()->prepare('DELETE FROM categories WHERE id = :id AND user_id = :user_id');
        $delete->execute([
            'id' => $categoryId,
            'user_id' => current_user_id(),
        ]);
        if ($delete->rowCount() !== 1) {
            http_response_code(404);
            exit('Kategori tidak ditemukan.');
        }

        flash('success', 'Kategori berhasil dihapus. Tugas terkait tetap tersimpan tanpa kategori.');
        redirect(base_url('categories/index.php'));
    } catch (PDOException $e) {
        error_log('TaskFlow Category Delete Error: ' . $e->getMessage());
        http_response_code(500);
        exit('Kategori belum dapat dihapus. Silakan coba lagi.');
    }
}

taskflow_app_layout_start('Hapus Kategori', 'Konfirmasi penghapusan kategori.', 'categories');
?>
<section class="card category-delete-card" aria-labelledby="delete-heading">
    <h2 id="delete-heading">Hapus “<?= e($category['name']) ?>”?</h2>
    <p>
        Kategori ini digunakan oleh <?= (int) $category['task_count'] ?> tugas.
        Tugas tersebut tetap tersimpan; kategorinya akan dikosongkan.
    </p>
    <div class="form-actions">
        <a class="btn btn-secondary" href="<?= e(base_url('categories/index.php')) ?>">Batal</a>
        <form method="post" action="<?= e(base_url('categories/delete.php')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $categoryId ?>">
            <button class="btn btn-danger" type="submit">Hapus Kategori</button>
        </form>
    </div>
</section>
<?php taskflow_app_layout_end(); ?>
