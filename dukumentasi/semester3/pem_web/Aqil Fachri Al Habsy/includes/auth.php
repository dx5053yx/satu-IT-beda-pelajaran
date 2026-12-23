<?php
/**
 * Autentikasi & Otorisasi — TaskFlow
 *
 * Helper untuk login state, role check, dan isolasi data.
 */

/**
 * Memeriksa apakah user sudah login.
 */
function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

/**
 * Mendapatkan ID user yang sedang login.
 */
function current_user_id(): ?int
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Mendapatkan role user yang sedang login.
 */
function current_user_role(): ?string
{
    return $_SESSION['user_role'] ?? null;
}

/**
 * Mendapatkan nama user yang sedang login.
 */
function current_user_name(): ?string
{
    return $_SESSION['user_name'] ?? null;
}

/**
 * Memeriksa apakah user harus ganti password.
 */
function must_change_password(): bool
{
    return !empty($_SESSION['must_change_password']);
}

/**
 * Memastikan user sudah login. Jika belum, redirect ke login.
 */
function require_login(bool $allowForcedPasswordChange = false): void
{
    if (!is_logged_in()) {
        redirect(base_url('login.php'));
    }

    // Verifikasi ulang bahwa akun masih aktif di database
    try {
        $stmt = db()->prepare('SELECT status, role, name, must_change_password FROM users WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => current_user_id()]);
        $user = $stmt->fetch();
    } catch (PDOException $e) {
        error_log('TaskFlow Auth Error: ' . $e->getMessage());
        http_response_code(500);
        exit('Sesi tidak dapat diverifikasi saat ini. Silakan coba lagi.');
    }

    if (!$user || $user['status'] !== 'active') {
        // Akun tidak ditemukan atau dinonaktifkan, paksa logout
        session_unset();
        session_destroy();
        // Mulai session baru untuk flash message
        session_start();
        session_regenerate_id(true);
        flash('error', 'Akun Anda telah dinonaktifkan.');
        redirect(base_url('login.php'));
    }

    // Perbarui data session jika ada perubahan di database
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_name'] = $user['name'];
    $_SESSION['must_change_password'] = (bool) $user['must_change_password'];

    if ($_SESSION['must_change_password'] && !$allowForcedPasswordChange) {
        redirect(base_url('profile/password.php?force=1'));
    }
}

/**
 * Memastikan user memiliki role tertentu.
 */
function require_role(string $role): void
{
    require_login();

    if (current_user_role() !== $role) {
        http_response_code(403);
        exit('Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}

/**
 * Memastikan user yang harus ganti password diarahkan ke halaman tersebut.
 * Panggil di semua halaman terlindungi kecuali halaman ganti password itu sendiri.
 */
function enforce_password_change(): void
{
    if (is_logged_in() && must_change_password()) {
        redirect(base_url('profile/password.php?force=1'));
    }
}
