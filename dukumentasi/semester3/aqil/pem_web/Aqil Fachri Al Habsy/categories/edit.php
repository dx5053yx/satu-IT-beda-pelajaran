<?php
/** Mengubah kategori milik user yang sedang login. */
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/layout.php';
require_once dirname(__DIR__) . '/includes/category_form.php';

require_role('user');
require_get_or_post();

$categoryId = query_int('id');
if ($categoryId < 1) {
    http_response_code(404);
    exit('Kategori tidak ditemukan.');
}

try {
    $lookup = db()->prepare(
        'SELECT id, name, color FROM categories WHERE id = :id AND user_id = :user_id LIMIT 1'
    );
    $lookup->execute([
        'id' => $categoryId,
        'user_id' => current_user_id(),
    ]);
    $category = $lookup->fetch();
} catch (PDOException $e) {
    error_log('TaskFlow Category Edit Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Kategori belum dapat dimuat. Silakan coba lagi.');
}

if (!$category) {
    http_response_code(404);
    exit('Kategori tidak ditemukan.');
}

$name = $category['name'];
$color = is_string($category['color']) && preg_match('/^#[0-9A-Fa-f]{6}$/D', $category['color'])
    ? $category['color']
    : '#64748B';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();

    $nameInput = validate_category_name(input('name'));
    $name = $nameInput['value'];
    $colorInput = validate_color(input('color'));
    $color = $colorInput['value'];

    if (!$nameInput['valid']) {
        $errors['name'] = $nameInput['error'];
    }
    if (!$colorInput['valid']) {
        $errors['color'] = $colorInput['error'];
    }

    if ($errors === []) {
        try {
            $duplicate = db()->prepare(
                'SELECT id FROM categories
                 WHERE user_id = :user_id AND name = :name AND id <> :id
                 LIMIT 1'
            );
            $duplicate->execute([
                'user_id' => current_user_id(),
                'name' => $name,
                'id' => $categoryId,
            ]);

            if ($duplicate->fetch()) {
                $errors['name'] = 'Anda sudah memiliki kategori dengan nama tersebut.';
            } else {
                $update = db()->prepare(
                    'UPDATE categories SET name = :name, color = :color
                     WHERE id = :id AND user_id = :user_id'
                );
                $update->execute([
                    'name' => $name,
                    'color' => $color,
                    'id' => $categoryId,
                    'user_id' => current_user_id(),
                ]);

                if ($update->rowCount() === 0) {
                    $exists = db()->prepare(
                        'SELECT id FROM categories WHERE id = :id AND user_id = :user_id LIMIT 1'
                    );
                    $exists->execute([
                        'id' => $categoryId,
                        'user_id' => current_user_id(),
                    ]);
                    if (!$exists->fetch()) {
                        http_response_code(404);
                        exit('Kategori tidak ditemukan.');
                    }
                }

                flash('success', 'Kategori berhasil diperbarui.');
                redirect(base_url('categories/index.php'));
            }
        } catch (PDOException $e) {
            error_log('TaskFlow Category Update Error: ' . $e->getMessage());
            $errors['general'] = taskflow_is_duplicate_category_error($e)
                ? 'Anda sudah memiliki kategori dengan nama tersebut.'
                : 'Kategori belum dapat diperbarui. Silakan coba lagi.';
        }
    }
}

taskflow_app_layout_start('Edit Kategori', 'Perbarui nama atau warna kategori.', 'categories');
?>
<section class="card category-form-card" aria-labelledby="category-form-heading">
    <h2 class="sr-only" id="category-form-heading">Form edit kategori</h2>
    <?php taskflow_render_category_form(base_url('categories/edit.php?id=' . $categoryId), $name, $color, 'Simpan Perubahan', $errors); ?>
</section>
<?php taskflow_app_layout_end(); ?>
