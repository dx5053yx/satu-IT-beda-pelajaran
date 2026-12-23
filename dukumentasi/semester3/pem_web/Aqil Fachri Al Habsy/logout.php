<?php
/** Logout hanya melalui POST agar tidak mengubah session melalui GET. */
require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/auth_view.php';
require_get_or_post();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();

    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'domain' => $params['domain'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }
    session_destroy();
    redirect(base_url('login.php'));
}

auth_page_start('Keluar', 'Keluar dari TaskFlow', 'Pilih tombol di bawah untuk mengakhiri sesi Anda.');
?>
<form method="post" action="<?= e(base_url('logout.php')) ?>">
    <?= csrf_field() ?>
    <button class="btn btn-primary btn-block" type="submit">Keluar</button>
</form>
<p class="form-hint"><a href="<?= e(base_url('index.php')) ?>">Kembali ke aplikasi</a></p>
<?php auth_page_end(); ?>
