<?php
/** Handler POST untuk aktivasi/nonaktivasi akun user. */
require_once dirname(__DIR__, 2) . '/includes/bootstrap.php';
require_once dirname(__DIR__, 2) . '/includes/admin_users.php';

require_role('admin');
require_post();
verify_csrf();

$userId = filter_var(input('id'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$newStatus = input('new_status');
if ($userId === false || !in_array($newStatus, ALLOWED_USER_STATUS, true)) {
    http_response_code(400);
    exit('Permintaan status pengguna tidak valid.');
}

$returnSearch = mb_substr(input('return_q'), 0, 190);
$returnStatus = input('return_status');
if (!in_array($returnStatus, ALLOWED_USER_STATUS, true)) {
    $returnStatus = '';
}
$returnPage = filter_var(input('return_page'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$returnPage = $returnPage === false ? 1 : (int) $returnPage;
$returnUrl = taskflow_admin_users_list_url($returnSearch, $returnStatus, $returnPage);

$pdo = null;
try {
    $pdo = db();
    $pdo->beginTransaction();
    $lookup = $pdo->prepare('SELECT id, role, status FROM users WHERE id = :id LIMIT 1 FOR UPDATE');
    $lookup->execute(['id' => $userId]);
    $user = $lookup->fetch();

    if (!$user) {
        $pdo->rollBack();
        http_response_code(404);
        exit('Pengguna tidak ditemukan.');
    }

    if ((int) $user['id'] === current_user_id() && $newStatus === 'inactive') {
        $pdo->rollBack();
        flash('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
        redirect($returnUrl);
    }

    if ($user['role'] === 'admin' && $user['status'] === 'active' && $newStatus === 'inactive') {
        $activeAdmins = $pdo->query(
            "SELECT id FROM users WHERE role = 'admin' AND status = 'active' FOR UPDATE"
        )->fetchAll(PDO::FETCH_COLUMN);
        if (count($activeAdmins) <= 1) {
            $pdo->rollBack();
            flash('error', 'Admin aktif terakhir tidak dapat dinonaktifkan.');
            redirect($returnUrl);
        }
    }

    if ($user['role'] !== 'user') {
        $pdo->rollBack();
        http_response_code(403);
        exit('Akun admin tidak dapat diubah melalui manajemen pengguna.');
    }

    if ($user['status'] === $newStatus) {
        $pdo->rollBack();
        flash('info', 'Status akun tidak berubah.');
        redirect($returnUrl);
    }

    $update = $pdo->prepare(
        "UPDATE users SET status = :new_status WHERE id = :id AND role = 'user' AND status = :current_status"
    );
    $update->execute([
        'new_status' => $newStatus,
        'id' => $userId,
        'current_status' => $user['status'],
    ]);
    if ($update->rowCount() !== 1) {
        $pdo->rollBack();
        flash('error', 'Status akun belum dapat diperbarui. Muat ulang daftar pengguna lalu coba lagi.');
        redirect($returnUrl);
    }

    $pdo->commit();
    flash('success', $newStatus === 'active' ? 'Akun pengguna berhasil diaktifkan.' : 'Akun pengguna berhasil dinonaktifkan.');
    redirect($returnUrl);
} catch (PDOException $e) {
    if ($pdo instanceof PDO && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('TaskFlow Admin User Status Error: ' . $e->getMessage());
    flash('error', 'Status akun belum dapat diperbarui. Silakan coba lagi.');
    redirect($returnUrl);
}
