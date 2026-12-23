<?php
/** Mengganti password akun user dengan password sementara. */
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
require_once dirname(__DIR__, 2) . '/includes/layout.php';
require_once dirname(__DIR__, 2) . '/includes/admin_users.php';

require_role('admin');
require_get_or_post();

$userId = query_int('id');
if ($userId < 1) {
    http_response_code(404);
    exit('Pengguna tidak ditemukan.');
}

try {
    $lookup = db()->prepare(
        "SELECT id, name, email FROM users WHERE id = :id AND role = 'user' LIMIT 1"
    );
    $lookup->execute(['id' => $userId]);
    $user = $lookup->fetch();
} catch (PDOException $e) {
    error_log('TaskFlow Admin Password Reset Lookup Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Data pengguna belum dapat dimuat. Silakan coba lagi.');
}

if (!$user) {
    http_response_code(404);
    exit('Pengguna tidak ditemukan.');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();

    $password = raw_input('password');
    $errors = taskflow_validate_temporary_password($password, raw_input('password_confirmation'));
    if ($errors === []) {
        try {
            $update = db()->prepare(
                "UPDATE users
                 SET password_hash = :password_hash, must_change_password = 1
                 WHERE id = :id AND role = 'user'"
            );
            $update->execute([
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'id' => $userId,
            ]);
            if ($update->rowCount() === 0) {
                http_response_code(404);
                exit('Pengguna tidak ditemukan.');
            }

            flash('success', 'Password sementara berhasil diatur. Pengguna wajib menggantinya setelah login.');
            redirect(base_url('admin/users/index.php'));
        } catch (PDOException $e) {
            error_log('TaskFlow Admin Password Reset Error: ' . $e->getMessage());
            $errors['general'] = 'Password belum dapat direset. Silakan coba lagi.';
        }
    }
}

taskflow_app_layout_start('Reset Password', 'Atur password sementara untuk akun pengguna.', 'users');
?>
<section class="card user-form-card" aria-labelledby="reset-password-heading">
    <h2 id="reset-password-heading">Reset password untuk <?= e($user['name']) ?></h2>
    <p class="text-muted"><?= e($user['email']) ?></p>
    <?php if (isset($errors['general'])): ?><p class="form-error" role="alert"><?= e($errors['general']) ?></p><?php endif; ?>
    <form method="post" action="<?= e(base_url('admin/users/reset-password.php?id=' . $userId)) ?>" novalidate>
        <?= csrf_field() ?>
        <?php taskflow_render_temporary_password_fields($errors); ?>
        <div class="form-actions">
            <a class="btn btn-secondary" href="<?= e(base_url('admin/users/index.php')) ?>">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan Password Sementara</button>
        </div>
    </form>
</section>
<?php taskflow_app_layout_end(); ?>
