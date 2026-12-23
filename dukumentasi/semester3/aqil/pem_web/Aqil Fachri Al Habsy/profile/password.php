<?php
/** Ganti password sendiri, termasuk password sementara yang diwajibkan admin. */
require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/auth_view.php';
require_get_or_post();

require_login(true);

$errors = [];
$generalError = '';
$isForced = must_change_password();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();

    $currentPassword = raw_input('current_password');
    $newPassword = raw_input('new_password');
    $confirmation = raw_input('password_confirmation');

    $passwordValidation = validate_password($newPassword);
    if (!$passwordValidation['valid']) {
        $errors['new_password'] = $passwordValidation['error'];
    }
    if (!hash_equals($newPassword, $confirmation)) {
        $errors['password_confirmation'] = 'Konfirmasi password tidak sama.';
    }

    try {
        $pdo = db();
        $lookup = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id AND status = \'active\' LIMIT 1');
        $lookup->execute(['id' => current_user_id()]);
        $user = $lookup->fetch();

        if (!$user || !password_verify($currentPassword, $user['password_hash'])) {
            $errors['current_password'] = 'Password saat ini tidak valid.';
        }

        if ($errors === []) {
            $update = $pdo->prepare(
                'UPDATE users
                 SET password_hash = :password_hash, must_change_password = 0
                 WHERE id = :id AND status = \'active\''
            );
            $update->execute([
                'password_hash' => password_hash($newPassword, PASSWORD_DEFAULT),
                'id' => current_user_id(),
            ]);

            if ($update->rowCount() !== 1) {
                $generalError = 'Password belum dapat diperbarui. Silakan coba lagi.';
            } else {
                session_regenerate_id(true);
                $_SESSION['must_change_password'] = false;
                unset($_SESSION['_csrf_token']);
                flash('success', 'Password berhasil diperbarui.');
                redirect(base_url('index.php'));
            }
        }
    } catch (PDOException $e) {
        error_log('TaskFlow Password Error: ' . $e->getMessage());
        http_response_code(500);
        $generalError = 'Password belum dapat diperbarui saat ini. Silakan coba lagi.';
    }
}

auth_page_start(
    'Ganti Password',
    $isForced ? 'Ganti password sementara' : 'Ganti password',
    $isForced ? 'Anda perlu membuat password baru sebelum melanjutkan.' : 'Masukkan password saat ini dan password baru.'
);
?>
<?php if ($generalError !== ''): ?>
    <p class="form-error" role="alert"><?= e($generalError) ?></p>
<?php endif; ?>
<form method="post" action="<?= e(base_url('profile/password.php' . ($isForced ? '?force=1' : ''))) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="form-group">
        <label for="current_password">Password saat ini</label>
        <input class="form-control<?= isset($errors['current_password']) ? ' is-invalid' : '' ?>" id="current_password" name="current_password" type="password" autocomplete="current-password"<?= isset($errors['current_password']) ? ' aria-invalid="true" aria-describedby="current-password-error"' : '' ?> required>
        <?php if (isset($errors['current_password'])): ?><p class="form-error" id="current-password-error"><?= e($errors['current_password']) ?></p><?php endif; ?>
    </div>
    <div class="form-group">
        <label for="new_password">Password baru</label>
        <input class="form-control<?= isset($errors['new_password']) ? ' is-invalid' : '' ?>" id="new_password" name="new_password" type="password" minlength="10" autocomplete="new-password" aria-describedby="new-password-hint<?= isset($errors['new_password']) ? ' new-password-error' : '' ?>"<?= isset($errors['new_password']) ? ' aria-invalid="true"' : '' ?> required>
        <p class="form-hint" id="new-password-hint">Gunakan minimal 10 karakter.</p>
        <?php if (isset($errors['new_password'])): ?><p class="form-error" id="new-password-error"><?= e($errors['new_password']) ?></p><?php endif; ?>
    </div>
    <div class="form-group">
        <label for="password_confirmation">Konfirmasi password baru</label>
        <input class="form-control<?= isset($errors['password_confirmation']) ? ' is-invalid' : '' ?>" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"<?= isset($errors['password_confirmation']) ? ' aria-invalid="true" aria-describedby="password-confirmation-error"' : '' ?> required>
        <?php if (isset($errors['password_confirmation'])): ?><p class="form-error" id="password-confirmation-error"><?= e($errors['password_confirmation']) ?></p><?php endif; ?>
    </div>
    <button class="btn btn-primary btn-block" type="submit">Simpan password</button>
</form>
<?php if ($isForced): ?>
    <form method="post" action="<?= e(base_url('logout.php')) ?>" class="auth-secondary-action">
        <?= csrf_field() ?>
        <button class="btn btn-secondary btn-block" type="submit">Keluar</button>
    </form>
<?php else: ?>
    <p class="form-hint"><a href="<?= e(base_url('index.php')) ?>">Kembali ke dashboard</a></p>
<?php endif; ?>
<?php auth_page_end(); ?>
