<?php
/** Membuat akun user dan password sementara pertamanya. */
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
require_once dirname(__DIR__, 2) . '/includes/layout.php';
require_once dirname(__DIR__, 2) . '/includes/admin_users.php';

require_role('admin');
require_get_or_post();

$values = ['name' => '', 'email' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();

    try {
        $pdo = db();
        $profile = taskflow_validate_admin_user_profile($pdo);
        $values = $profile['values'];
        $errors = $profile['errors'];
        $password = raw_input('password');
        $passwordErrors = taskflow_validate_temporary_password($password, raw_input('password_confirmation'));
        $errors += $passwordErrors;

        if ($errors === []) {
            $insert = $pdo->prepare(
                'INSERT INTO users (name, email, password_hash, role, status, must_change_password)
                 VALUES (:name, :email, :password_hash, \'user\', \'active\', 1)'
            );
            $insert->execute([
                'name' => $profile['data']['name'],
                'email' => $profile['data']['email'],
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ]);
            flash('success', 'Akun berhasil dibuat. Berikan password sementara kepada pengguna; mereka wajib menggantinya setelah login.');
            redirect(base_url('admin/users/index.php'));
        }
    } catch (PDOException $e) {
        error_log('TaskFlow Admin User Create Error: ' . $e->getMessage());
        $errors['general'] = taskflow_is_duplicate_email_error($e)
            ? 'Email tersebut sudah digunakan oleh akun lain.'
            : 'Akun belum dapat dibuat. Silakan coba lagi.';
    }
}

taskflow_app_layout_start('Tambah Pengguna', 'Buat akun user dengan password sementara.', 'users');
?>
<section class="card user-form-card" aria-labelledby="user-form-heading">
    <h2 class="sr-only" id="user-form-heading">Form pengguna baru</h2>
    <?php if (isset($errors['general'])): ?><p class="form-error" role="alert"><?= e($errors['general']) ?></p><?php endif; ?>
    <form method="post" action="<?= e(base_url('admin/users/create.php')) ?>" novalidate>
        <?= csrf_field() ?>
        <?php taskflow_render_admin_user_profile_fields($values, $errors); ?>
        <?php taskflow_render_temporary_password_fields($errors); ?>
        <div class="form-actions">
            <a class="btn btn-secondary" href="<?= e(base_url('admin/users/index.php')) ?>">Batal</a>
            <button class="btn btn-primary" type="submit">Buat Akun</button>
        </div>
    </form>
</section>
<?php taskflow_app_layout_end(); ?>
