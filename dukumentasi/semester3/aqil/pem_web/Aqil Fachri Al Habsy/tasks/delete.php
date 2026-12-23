<?php
/** Konfirmasi GET dan penghapusan POST tugas pribadi. */
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/layout.php';

require_role('user');
require_get_or_post();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();
    $taskId = filter_var(input('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
} else {
    $taskId = query_int('id');
}

if (!is_int($taskId) || $taskId < 1) {
    http_response_code(404);
    exit('Tugas tidak ditemukan.');
}

$userId = current_user_id();
try {
    $lookup = db()->prepare('SELECT id, title FROM tasks WHERE id = :id AND user_id = :user_id LIMIT 1');
    $lookup->execute(['id' => $taskId, 'user_id' => $userId]);
    $task = $lookup->fetch();
} catch (PDOException $e) {
    error_log('TaskFlow Task Delete Lookup Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Tugas belum dapat dimuat. Silakan coba lagi.');
}

if (!$task) {
    http_response_code(404);
    exit('Tugas tidak ditemukan.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $delete = db()->prepare('DELETE FROM tasks WHERE id = :id AND user_id = :user_id');
        $delete->execute(['id' => $taskId, 'user_id' => $userId]);
        if ($delete->rowCount() !== 1) {
            http_response_code(404);
            exit('Tugas tidak ditemukan.');
        }

        flash('success', 'Tugas berhasil dihapus.');
        redirect(base_url('tasks/index.php'));
    } catch (PDOException $e) {
        error_log('TaskFlow Task Delete Error: ' . $e->getMessage());
        http_response_code(500);
        exit('Tugas belum dapat dihapus. Silakan coba lagi.');
    }
}

taskflow_app_layout_start('Hapus Tugas', 'Konfirmasi penghapusan tugas.', 'tasks');
?>
<section class="card task-delete-card" aria-labelledby="delete-task-heading">
    <h2 id="delete-task-heading">Hapus “<?= e($task['title']) ?>”?</h2>
    <p>Tugas yang dihapus tidak dapat dipulihkan.</p>
    <div class="form-actions">
        <a class="btn btn-secondary" href="<?= e(base_url('tasks/index.php')) ?>">Batal</a>
        <form method="post" action="<?= e(base_url('tasks/delete.php')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?= (int) $taskId ?>">
            <button class="btn btn-danger" type="submit">Hapus Tugas</button>
        </form>
    </div>
</section>
<?php taskflow_app_layout_end(); ?>
