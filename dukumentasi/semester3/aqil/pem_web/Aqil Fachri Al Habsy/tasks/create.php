<?php
/** Membuat tugas pribadi. */
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/layout.php';
require_once dirname(__DIR__) . '/includes/task_form.php';

require_role('user');
require_get_or_post();

$userId = current_user_id();
$values = [
    'title' => '',
    'description' => '',
    'category_id' => '',
    'priority' => 'medium',
    'status' => 'todo',
    'start_date' => '',
    'due_date' => '',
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
            $completedAt = $data['status'] === 'completed' ? date('Y-m-d H:i:s') : null;
            $insert = $pdo->prepare(
                'INSERT INTO tasks
                    (user_id, category_id, title, description, priority, status, start_date, due_date, completed_at)
                 VALUES
                    (:user_id, :category_id, :title, :description, :priority, :status, :start_date, :due_date, :completed_at)'
            );
            $insert->execute([
                'user_id' => $userId,
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'priority' => $data['priority'],
                'status' => $data['status'],
                'start_date' => $data['start_date'],
                'due_date' => $data['due_date'],
                'completed_at' => $completedAt,
            ]);
            flash('success', 'Tugas berhasil dibuat.');
            redirect(base_url('tasks/index.php'));
        }
    }
} catch (PDOException $e) {
    error_log('TaskFlow Task Create Error: ' . $e->getMessage());
    http_response_code(500);
    $errors['general'] = 'Tugas belum dapat disimpan. Silakan periksa database dan coba lagi.';
}

taskflow_app_layout_start('Tambah Tugas', 'Catat tugas dan atur status serta tenggatnya.', 'tasks');
?>
<section class="card task-form-card" aria-labelledby="task-form-heading">
    <h2 class="sr-only" id="task-form-heading">Form tugas baru</h2>
    <?php taskflow_render_task_form(base_url('tasks/create.php'), $values, $categories, $errors, 'Simpan Tugas'); ?>
</section>
<?php taskflow_app_layout_end(); ?>
