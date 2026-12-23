<?php
/** Mengubah tugas milik user saat ini. */
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/layout.php';
require_once dirname(__DIR__) . '/includes/task_form.php';

require_role('user');
require_get_or_post();

$taskId = query_int('id');
if ($taskId < 1) {
    http_response_code(404);
    exit('Tugas tidak ditemukan.');
}

$userId = current_user_id();
try {
    $pdo = db();
    $lookup = $pdo->prepare(
        'SELECT id, title, description, category_id, priority, status, start_date, due_date, completed_at
         FROM tasks WHERE id = :id AND user_id = :user_id LIMIT 1'
    );
    $lookup->execute(['id' => $taskId, 'user_id' => $userId]);
    $task = $lookup->fetch();
} catch (PDOException $e) {
    error_log('TaskFlow Task Edit Lookup Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Tugas belum dapat dimuat. Silakan coba lagi.');
}

if (!$task) {
    http_response_code(404);
    exit('Tugas tidak ditemukan.');
}

$values = [
    'title' => $task['title'],
    'description' => $task['description'] ?? '',
    'category_id' => $task['category_id'] === null ? '' : (string) $task['category_id'],
    'priority' => $task['priority'],
    'status' => $task['status'],
    'start_date' => $task['start_date'] ?? '',
    'due_date' => $task['due_date'] ?? '',
];
$errors = [];
$categories = [];

try {
    $pdo = db();
    $categories = taskflow_task_categories($pdo, $userId);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_post();
        verify_csrf();
        $result = taskflow_validate_task_form($pdo, $userId);
        $values = $result['values'];
        $errors = $result['errors'];

        if ($errors === []) {
            $data = $result['data'];
            if ($data['status'] === 'completed') {
                $completedAt = $task['status'] === 'completed' && $task['completed_at'] !== null
                    ? $task['completed_at']
                    : date('Y-m-d H:i:s');
            } else {
                $completedAt = null;
            }

            $update = $pdo->prepare(
                'UPDATE tasks
                 SET category_id = :category_id,
                     title = :title,
                     description = :description,
                     priority = :priority,
                     status = :status,
                     start_date = :start_date,
                     due_date = :due_date,
                     completed_at = :completed_at
                 WHERE id = :id AND user_id = :user_id'
            );
            $update->execute([
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'priority' => $data['priority'],
                'status' => $data['status'],
                'start_date' => $data['start_date'],
                'due_date' => $data['due_date'],
                'completed_at' => $completedAt,
                'id' => $taskId,
                'user_id' => $userId,
            ]);

            if ($update->rowCount() === 0) {
                $exists = $pdo->prepare('SELECT id FROM tasks WHERE id = :id AND user_id = :user_id LIMIT 1');
                $exists->execute(['id' => $taskId, 'user_id' => $userId]);
                if (!$exists->fetch()) {
                    http_response_code(404);
                    exit('Tugas tidak ditemukan.');
                }
            }

            flash('success', 'Tugas berhasil diperbarui.');
            redirect(base_url('tasks/index.php'));
        }
    }
} catch (PDOException $e) {
    error_log('TaskFlow Task Update Error: ' . $e->getMessage());
    http_response_code(500);
    $errors['general'] = 'Tugas belum dapat diperbarui. Silakan coba lagi.';
}

taskflow_app_layout_start('Edit Tugas', 'Perbarui detail, status, atau tenggat tugas.', 'tasks');
?>
<section class="card task-form-card" aria-labelledby="task-form-heading">
    <h2 class="sr-only" id="task-form-heading">Form edit tugas</h2>
    <?php taskflow_render_task_form(base_url('tasks/edit.php?id=' . $taskId), $values, $categories, $errors, 'Simpan Perubahan'); ?>
</section>
<?php taskflow_app_layout_end(); ?>
