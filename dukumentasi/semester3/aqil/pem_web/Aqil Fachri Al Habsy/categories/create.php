<?php
/** Membuat kategori untuk user yang sedang login. */
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/layout.php';
require_once dirname(__DIR__) . '/includes/category_form.php';

require_role('user');
require_get_or_post();

$name = '';
$color = '#64748B';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();

    $name = input('name');
    $colorInput = validate_color(input('color'));
    $color = $colorInput['value'];
    $nameInput = validate_category_name($name);
    $name = $nameInput['value'];

    if (!$nameInput['valid']) {
        $errors['name'] = $nameInput['error'];
    }
    if (!$colorInput['valid']) {
        $errors['color'] = $colorInput['error'];
    }

    if ($errors === []) {
        try {
            $pdo = db();
            $duplicate = $pdo->prepare(
                'SELECT id FROM categories WHERE user_id = :user_id AND name = :name LIMIT 1'
            );
            $duplicate->execute([
                'user_id' => current_user_id(),
                'name' => $name,
            ]);

            if ($duplicate->fetch()) {
                $errors['name'] = 'Anda sudah memiliki kategori dengan nama tersebut.';
            } else {
                $insert = $pdo->prepare(
                    'INSERT INTO categories (user_id, name, color)
                     VALUES (:user_id, :name, :color)'
                );
                $insert->execute([
                    'user_id' => current_user_id(),
                    'name' => $name,
                    'color' => $color,
                ]);
                flash('success', 'Kategori berhasil dibuat.');
                redirect(base_url('categories/index.php'));
            }
        } catch (PDOException $e) {
            error_log('TaskFlow Category Create Error: ' . $e->getMessage());
            $errors['general'] = taskflow_is_duplicate_category_error($e)
                ? 'Anda sudah memiliki kategori dengan nama tersebut.'
                : 'Kategori belum dapat dibuat. Silakan coba lagi.';
        }
    }
}

taskflow_app_layout_start('Tambah Kategori', 'Buat kategori baru untuk tugas Anda.', 'categories');
?>
<section class="card category-form-card" aria-labelledby="category-form-heading">
    <h2 class="sr-only" id="category-form-heading">Form kategori baru</h2>
    <?php taskflow_render_category_form(base_url('categories/create.php'), $name, $color, 'Simpan Kategori', $errors); ?>
</section>
<?php taskflow_app_layout_end(); ?>
