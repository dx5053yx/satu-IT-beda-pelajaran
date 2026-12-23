<?php
/** Mengubah nama dan email akun user tanpa mengubah role. */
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
    error_log('TaskFlow Admin User Edit Lookup Error: ' . $e->getMessage());
    http_response_code(500);
    exit('Data pengguna belum dapat dimuat. Silakan coba lagi.');
}

if (!$user) {
    http_response_code(404);
    exit('Pengguna tidak ditemukan.');
}

$values = ['name' => $user['name'], 'email' => $user['email']];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_post();
    verify_csrf();

    try {
        $pdo = db();
        $profile = taskflow_validate_admin_user_profile($pdo, $userId);
        $values = $profile['values'];
        $errors = $profile['errors'];

        if ($errors === []) {
            $update = $pdo->prepare(
                "UPDATE users SET name = :name, email = :email WHERE id = :id AND role = 'user'"
            );
            $update->execute([
                'name' => $profile['data']['name'],
                'email' => $profile['data']['email'],
                'id' => $userId,
            ]);

            if ($update->rowCount() === 0) {
                $exists = $pdo->prepare("SELECT id FROM users WHERE id = :id AND role = 'user' LIMIT 1");
                $exists->execute(['id' => $userId]);
                if (!$exists->fetch()) {
                    http_response_code(404);
                    exit('Pengguna tidak ditemukan.');
                }
            }

            flash('success', 'Data pengguna berhasil diperbarui.');
            redirect(base_url('admin/users/index.php'));
        }
    } catch (PDOException $e) {
        error_log('TaskFlow Admin User Update Error: ' . $e->getMessage());
        $errors['general'] = taskflow_is_duplicate_email_error($e)
            ? 'Email tersebut sudah digunakan oleh akun lain.'
            : 'Data pengguna belum dapat diperbarui. Silakan coba lagi.';
    }
}

taskflow_app_layout_start('Edit Pengguna', 'Perbarui nama dan email akun user.', 'users');
?>
<section class="card user-form-card" aria-labelledby="user-form-heading">
    <h2 class="sr-only" id="user-form-heading">Form edit pengguna</h2>
    <?php if (isset($errors['general'])): ?><p class="form-error" role="alert"><?= e($errors['general']) ?></p><?php endif; ?>
    <form method="post" action="<?= e(base_url('admin/users/edit.php?id=' . $userId)) ?>" novalidate>
        <?= csrf_field() ?>
        <?php taskflow_render_admin_user_profile_fields($values, $errors); ?>
        <p class="form-hint">Role akun tidak dapat diubah dari halaman ini.</p>
        <div class="form-actions">
            <a class="btn btn-secondary" href="<?= e(base_url('admin/users/index.php')) ?>">Batal</a>
            <button class="btn btn-primary" type="submit">Simpan Perubahan</button>
        </div>
    </form>
</section>
<?php taskflow_app_layout_end(); ?>
