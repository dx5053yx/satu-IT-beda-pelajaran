<?php
/** Login untuk admin dan user yang sudah dibuat admin. */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth_view.php';
require_once __DIR__ . '/includes/demo_accounts.php';
require_get_or_post();

if (is_logged_in()) {
    require_login();
    redirect(base_url('index.php'));
}

try {
    $userCount = (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
} catch (PDOException $e) {
    error_log('TaskFlow Login Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Login tidak dapat diproses saat ini. Silakan coba lagi.');
}

if ($userCount === 0) {
    redirect(base_url('setup.php'));
}

$demoAccounts = taskflow_demo_accounts_config();
$showDemoAccounts = false;
if ($demoAccounts !== null && taskflow_is_local_demo_request()) {
    try {
        $showDemoAccounts = taskflow_demo_accounts_ready(db(), $demoAccounts);
    } catch (PDOException $e) {
        error_log('TaskFlow Demo Account Display Error: ' . $e->getMessage());
    }
}

$email = '';
$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();

    $email = strtolower(input('email'));
    $password = raw_input('password');

    try {
        $stmt = db()->prepare(
            'SELECT id, name, email, password_hash, role, status, must_change_password
             FROM users WHERE email = :email LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        $passwordIsValid = $user && password_verify($password, $user['password_hash']);
        if (!$passwordIsValid || $user['status'] !== 'active') {
            $loginError = 'Email atau password tidak valid.';
        } else {
            $update = db()->prepare('UPDATE users SET last_login_at = CURRENT_TIMESTAMP WHERE id = :id');
            $update->execute(['id' => $user['id']]);

            $_SESSION = [];
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['must_change_password'] = (bool) $user['must_change_password'];
            csrf_token();

            if ($_SESSION['must_change_password']) {
                redirect(base_url('profile/password.php?force=1'));
            }
            redirect(base_url('index.php'));
        }
    } catch (PDOException $e) {
        error_log('TaskFlow Login Error: ' . $e->getMessage());
        http_response_code(500);
        $loginError = 'Login tidak dapat diproses saat ini. Silakan coba lagi.';
    }
}

auth_page_start('Masuk', 'Masuk ke akun Anda', 'Gunakan email dan password yang diberikan admin.');
?>
<?php if ($loginError !== ''): ?>
    <p class="form-error" role="alert"><?= e($loginError) ?></p>
<?php endif; ?>
<form method="post" action="<?= e(base_url('login.php')) ?>" novalidate>
    <?= csrf_field() ?>
    <div class="form-group">
        <label for="email">Email</label>
        <input class="form-control" id="email" name="email" type="email" maxlength="190" autocomplete="username" value="<?= e($email) ?>" required>
    </div>
    <div class="form-group">
        <label for="password">Password</label>
        <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
    </div>
    <button class="btn btn-primary btn-block" type="submit">Masuk</button>
</form>
<?php if ($showDemoAccounts): ?>
    <aside class="demo-credentials" aria-labelledby="demo-credentials-heading">
        <p class="demo-credentials-kicker">Untuk penggunaan lokal</p>
        <h3 id="demo-credentials-heading">Akun demo</h3>
        <p class="demo-credentials-note">Kredensial ini hanya ditampilkan di localhost untuk demonstrasi.</p>
        <?php foreach (['admin' => 'Admin', 'user' => 'User'] as $role => $label): ?>
            <dl class="demo-account">
                <dt class="demo-account-title"><?= e($label) ?> demo</dt>
                <div class="demo-account-row">
                    <dt>Email</dt>
                    <dd><code><?= e($demoAccounts[$role]['email']) ?></code></dd>
                </div>
                <div class="demo-account-row">
                    <dt>Password</dt>
                    <dd><code><?= e($demoAccounts[$role]['password']) ?></code></dd>
                </div>
            </dl>
        <?php endforeach; ?>
    </aside>
<?php endif; ?>
<?php auth_page_end(); ?>
