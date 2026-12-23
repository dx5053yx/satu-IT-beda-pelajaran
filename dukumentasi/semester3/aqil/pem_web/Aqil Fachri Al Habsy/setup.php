<?php
/**
 * Setup admin pertama. Halaman ini berhenti bekerja setelah akun pertama dibuat.
 */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth_view.php';

function taskflow_setup_user_count(PDO $pdo): int
{
    return (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
}

/**
 * Mengunci proses setup agar dua request awal tidak membuat dua admin.
 * Hasil: created, exists, atau busy.
 */
function taskflow_create_first_admin(PDO $pdo, string $name, string $email, string $password): string
{
    $lockName = 'taskflow_first_admin_setup';
    $lock = $pdo->prepare('SELECT GET_LOCK(:lock_name, 10)');
    $lock->execute(['lock_name' => $lockName]);

    if ((int) $lock->fetchColumn() !== 1) {
        return 'busy';
    }

    try {
        $pdo->beginTransaction();
        if (taskflow_setup_user_count($pdo) > 0) {
            $pdo->rollBack();
            return 'exists';
        }

        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password_hash, role, status, must_change_password)
             VALUES (:name, :email, :password_hash, \'admin\', \'active\', 0)'
        );
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
        $pdo->commit();

        return 'created';
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    } finally {
        try {
            $release = $pdo->prepare('SELECT RELEASE_LOCK(:lock_name)');
            $release->execute(['lock_name' => $lockName]);
        } catch (PDOException $e) {
            error_log('TaskFlow Setup Lock Error: ' . $e->getMessage());
        }
    }
}

require_get_or_post();
$pdo = db();
try {
    $setupOpen = taskflow_setup_user_count($pdo) === 0;
} catch (PDOException $e) {
    error_log('TaskFlow Setup Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Setup tidak dapat diperiksa saat ini. Pastikan database sudah disiapkan.');
}

if (!$setupOpen) {
    if (is_logged_in()) {
        redirect(base_url('index.php'));
    }
    flash('info', 'Setup admin pertama sudah selesai. Silakan masuk.');
    redirect(base_url('login.php'));
}

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();

    $name = input('name');
    $emailInput = validate_email(input('email'));
    $email = $emailInput['value'];
    $password = raw_input('password');
    $passwordConfirmation = raw_input('password_confirmation');

    $nameValidation = validate_name($name);
    if (!$nameValidation['valid']) {
        $errors['name'] = $nameValidation['error'];
    }
    if (!$emailInput['valid']) {
        $errors['email'] = $emailInput['error'];
    }
    $passwordValidation = validate_password($password);
    if (!$passwordValidation['valid']) {
        $errors['password'] = $passwordValidation['error'];
    }
    if (!hash_equals($password, $passwordConfirmation)) {
        $errors['password_confirmation'] = 'Konfirmasi password tidak sama.';
    }

    if ($errors === []) {
        try {
            $result = taskflow_create_first_admin($pdo, trim($name), $email, $password);
            if ($result === 'created') {
                flash('success', 'Admin pertama berhasil dibuat. Silakan masuk.');
                redirect(base_url('login.php'));
            }
            if ($result === 'exists') {
                flash('info', 'Setup admin pertama sudah selesai. Silakan masuk.');
                redirect(base_url('login.php'));
            }
            $errors['general'] = 'Setup sedang diproses. Tunggu sebentar lalu coba lagi.';
        } catch (Throwable $e) {
            error_log('TaskFlow Setup Error: ' . $e->getMessage());
            $errors['general'] = 'Admin belum dapat dibuat. Periksa database lalu coba lagi.';
        }
    }
}

auth_page_start('Setup Admin', 'Buat admin pertama', 'Akun admin diperlukan untuk mulai menggunakan TaskFlow.');
?>
<?php if (isset($errors['general'])): ?>
    <p class="form-error" role="alert"><?= e($errors['general']) ?></p>
<?php endif; ?>
<form method="post" action="<?= e(base_url('setup.php')) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="form-group">
        <label for="name">Nama</label>
        <input class="form-control<?= isset($errors['name']) ? ' is-invalid' : '' ?>" id="name" name="name" type="text" maxlength="100" autocomplete="name" value="<?= e($name) ?>"<?= isset($errors['name']) ? ' aria-invalid="true" aria-describedby="name-error"' : '' ?> required>
        <?php if (isset($errors['name'])): ?><p class="form-error" id="name-error"><?= e($errors['name']) ?></p><?php endif; ?>
    </div>
    <div class="form-group">
        <label for="email">Email</label>
        <input class="form-control<?= isset($errors['email']) ? ' is-invalid' : '' ?>" id="email" name="email" type="email" maxlength="190" autocomplete="email" value="<?= e($email) ?>"<?= isset($errors['email']) ? ' aria-invalid="true" aria-describedby="email-error"' : '' ?> required>
        <?php if (isset($errors['email'])): ?><p class="form-error" id="email-error"><?= e($errors['email']) ?></p><?php endif; ?>
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input class="form-control<?= isset($errors['password']) ? ' is-invalid' : '' ?>" id="password" name="password" type="password" minlength="10" autocomplete="new-password" aria-describedby="password-hint<?= isset($errors['password']) ? ' password-error' : '' ?>"<?= isset($errors['password']) ? ' aria-invalid="true"' : '' ?> required>
        <p class="form-hint" id="password-hint">Gunakan minimal 10 karakter.</p>
        <?php if (isset($errors['password'])): ?><p class="form-error" id="password-error"><?= e($errors['password']) ?></p><?php endif; ?>
    </div>
    <div class="form-group">
        <label for="password_confirmation">Konfirmasi password</label>
        <input class="form-control<?= isset($errors['password_confirmation']) ? ' is-invalid' : '' ?>" id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"<?= isset($errors['password_confirmation']) ? ' aria-invalid="true" aria-describedby="password-confirmation-error"' : '' ?> required>
        <?php if (isset($errors['password_confirmation'])): ?><p class="form-error" id="password-confirmation-error"><?= e($errors['password_confirmation']) ?></p><?php endif; ?>
    </div>
    <button class="btn btn-primary btn-block" type="submit">Buat admin</button>
</form>
<?php auth_page_end(); ?>
