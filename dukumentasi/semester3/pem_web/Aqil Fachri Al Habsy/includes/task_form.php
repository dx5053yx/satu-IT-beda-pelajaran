<?php
/** Helper formulir tugas yang dipakai halaman create dan edit. */

function taskflow_task_categories(PDO $pdo, int $userId): array
{
    $stmt = $pdo->prepare(
        'SELECT id, name, color FROM categories WHERE user_id = :user_id ORDER BY name ASC'
    );
    $stmt->execute(['user_id' => $userId]);
    return $stmt->fetchAll();
}

/** @return array{values: array, errors: array, data: array} */
function taskflow_validate_task_form(PDO $pdo, int $userId): array
{
    $values = [
        'title' => input('title'),
        'description' => input('description'),
        'category_id' => input('category_id'),
        'priority' => input('priority'),
        'status' => input('status'),
        'start_date' => input('start_date'),
        'due_date' => input('due_date'),
    ];
    $errors = [];

    $title = validate_task_title($values['title']);
    $description = validate_task_description($values['description']);
    $priority = validate_in_list($values['priority'], ALLOWED_PRIORITIES, 'Prioritas');
    $status = validate_in_list($values['status'], ALLOWED_STATUSES, 'Status');
    $startDate = validate_date($values['start_date'], 'tanggal mulai');
    $dueDate = validate_date($values['due_date'], 'tenggat waktu');

    if (!$title['valid']) {
        $errors['title'] = $title['error'];
    }
    if (!$description['valid']) {
        $errors['description'] = $description['error'];
    }
    if (!$priority['valid']) {
        $errors['priority'] = $priority['error'];
    }
    if (!$status['valid']) {
        $errors['status'] = $status['error'];
    }
    if (!$startDate['valid']) {
        $errors['start_date'] = $startDate['error'];
    }
    if (!$dueDate['valid']) {
        $errors['due_date'] = $dueDate['error'];
    }

    if ($startDate['valid'] && $dueDate['valid']) {
        $dateRange = validate_date_range($startDate['value'], $dueDate['value']);
        if (!$dateRange['valid']) {
            $errors['due_date'] = $dateRange['error'];
        }
    }

    $categoryId = null;
    if ($values['category_id'] !== '') {
        $parsedCategoryId = filter_var(
            $values['category_id'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );
        if ($parsedCategoryId === false) {
            $errors['category_id'] = 'Kategori tidak valid.';
        } else {
            $categoryCheck = $pdo->prepare(
                'SELECT id FROM categories WHERE id = :id AND user_id = :user_id LIMIT 1'
            );
            $categoryCheck->execute([
                'id' => $parsedCategoryId,
                'user_id' => $userId,
            ]);
            if (!$categoryCheck->fetch()) {
                $errors['category_id'] = 'Kategori yang dipilih tidak tersedia.';
            } else {
                $categoryId = (int) $parsedCategoryId;
            }
        }
    }

    return [
        'values' => $values,
        'errors' => $errors,
        'data' => [
            'title' => $title['value'],
            'description' => $description['value'] === '' ? null : $description['value'],
            'category_id' => $categoryId,
            'priority' => $values['priority'],
            'status' => $values['status'],
            'start_date' => $startDate['valid'] ? $startDate['value'] : null,
            'due_date' => $dueDate['valid'] ? $dueDate['value'] : null,
        ],
    ];
}

function taskflow_status_meta(string $status): array
{
    $labels = [
        'todo' => ['Belum dimulai', 'badge-todo'],
        'in_progress' => ['Dikerjakan', 'badge-progress'],
        'completed' => ['Selesai', 'badge-completed'],
    ];
    return $labels[$status] ?? ['Status tidak dikenal', 'badge-todo'];
}

function taskflow_priority_meta(string $priority): array
{
    $labels = [
        'low' => ['Rendah', 'badge-low'],
        'medium' => ['Sedang', 'badge-medium'],
        'high' => ['Tinggi', 'badge-high'],
    ];
    return $labels[$priority] ?? ['Tidak dikenal', 'badge-low'];
}

function taskflow_render_task_form(
    string $action,
    array $values,
    array $categories,
    array $errors,
    string $submitLabel
): void {
    $priorities = ['low' => 'Rendah', 'medium' => 'Sedang', 'high' => 'Tinggi'];
    $statuses = ['todo' => 'Belum dimulai', 'in_progress' => 'Dikerjakan', 'completed' => 'Selesai'];
    ?>
    <?php if (isset($errors['general'])): ?>
        <p class="form-error" role="alert"><?= e($errors['general']) ?></p>
    <?php endif; ?>
    <form method="post" action="<?= e($action) ?>" novalidate>
        <?= csrf_field() ?>
        <div class="form-group">
            <label for="task-title">Judul tugas</label>
            <input class="form-control<?= isset($errors['title']) ? ' is-invalid' : '' ?>"
                   id="task-title" name="title" type="text" maxlength="160"
                   value="<?= e($values['title']) ?>"<?= isset($errors['title']) ? ' aria-invalid="true" aria-describedby="task-title-error"' : '' ?> required>
            <?php if (isset($errors['title'])): ?><p class="form-error" id="task-title-error"><?= e($errors['title']) ?></p><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="task-description">Deskripsi</label>
            <textarea class="form-control<?= isset($errors['description']) ? ' is-invalid' : '' ?>"
                      id="task-description" name="description" rows="5" maxlength="5000"
                      aria-describedby="task-description-hint<?= isset($errors['description']) ? ' task-description-error' : '' ?>"<?= isset($errors['description']) ? ' aria-invalid="true"' : '' ?>><?= e($values['description']) ?></textarea>
            <p class="form-hint" id="task-description-hint">Opsional, maksimal 5.000 karakter.</p>
            <?php if (isset($errors['description'])): ?><p class="form-error" id="task-description-error"><?= e($errors['description']) ?></p><?php endif; ?>
        </div>

        <div class="form-group">
            <label for="task-category">Kategori</label>
            <select class="form-control<?= isset($errors['category_id']) ? ' is-invalid' : '' ?>"
                    id="task-category" name="category_id"<?= isset($errors['category_id']) ? ' aria-invalid="true" aria-describedby="task-category-error"' : '' ?>>
                <option value="">Tanpa kategori</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= (int) $category['id'] ?>"<?= (string) $values['category_id'] === (string) $category['id'] ? ' selected' : '' ?>><?= e($category['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category_id'])): ?><p class="form-error" id="task-category-error"><?= e($errors['category_id']) ?></p><?php endif; ?>
        </div>

        <div class="task-form-grid">
            <div class="form-group">
                <label for="task-priority">Prioritas</label>
                <select class="form-control<?= isset($errors['priority']) ? ' is-invalid' : '' ?>"
                        id="task-priority" name="priority"<?= isset($errors['priority']) ? ' aria-invalid="true" aria-describedby="task-priority-error"' : '' ?> required>
                    <option value="" disabled<?= $values['priority'] === '' ? ' selected' : '' ?>>Pilih prioritas</option>
                    <?php foreach ($priorities as $value => $label): ?>
                        <option value="<?= e($value) ?>"<?= $values['priority'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['priority'])): ?><p class="form-error" id="task-priority-error"><?= e($errors['priority']) ?></p><?php endif; ?>
            </div>
            <div class="form-group">
                <label for="task-status">Status</label>
                <select class="form-control<?= isset($errors['status']) ? ' is-invalid' : '' ?>"
                        id="task-status" name="status"<?= isset($errors['status']) ? ' aria-invalid="true" aria-describedby="task-status-error"' : '' ?> required>
                    <option value="" disabled<?= $values['status'] === '' ? ' selected' : '' ?>>Pilih status</option>
                    <?php foreach ($statuses as $value => $label): ?>
                        <option value="<?= e($value) ?>"<?= $values['status'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (isset($errors['status'])): ?><p class="form-error" id="task-status-error"><?= e($errors['status']) ?></p><?php endif; ?>
            </div>
            <div class="form-group">
                <label for="task-start-date">Tanggal mulai</label>
                <input class="form-control<?= isset($errors['start_date']) ? ' is-invalid' : '' ?>"
                       id="task-start-date" name="start_date" type="date" value="<?= e($values['start_date']) ?>"<?= isset($errors['start_date']) ? ' aria-invalid="true" aria-describedby="task-start-date-error"' : '' ?>>
                <?php if (isset($errors['start_date'])): ?><p class="form-error" id="task-start-date-error"><?= e($errors['start_date']) ?></p><?php endif; ?>
            </div>
            <div class="form-group">
                <label for="task-due-date">Tenggat waktu</label>
                <input class="form-control<?= isset($errors['due_date']) ? ' is-invalid' : '' ?>"
                       id="task-due-date" name="due_date" type="date" value="<?= e($values['due_date']) ?>"<?= isset($errors['due_date']) ? ' aria-invalid="true" aria-describedby="task-due-date-error"' : '' ?>>
                <?php if (isset($errors['due_date'])): ?><p class="form-error" id="task-due-date-error"><?= e($errors['due_date']) ?></p><?php endif; ?>
            </div>
        </div>

        <div class="form-actions">
            <a class="btn btn-secondary" href="<?= e(base_url('tasks/index.php')) ?>">Batal</a>
            <button class="btn btn-primary" type="submit"><?= e($submitLabel) ?></button>
        </div>
    </form>
    <?php
}
