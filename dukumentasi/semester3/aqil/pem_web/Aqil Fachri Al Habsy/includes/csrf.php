<?php
/**
 * CSRF Protection — TaskFlow
 *
 * Token acak disimpan di session dan diverifikasi pada setiap POST mutasi.
 */

/**
 * Menghasilkan atau mengambil CSRF token dari session.
 */
function csrf_token(): string
{
    $token = $_SESSION['_csrf_token'] ?? null;
    if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/D', $token)) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

/**
 * Menghasilkan hidden input HTML untuk CSRF token.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Memverifikasi CSRF token dari POST request.
 * Menghentikan eksekusi jika token tidak valid.
 */
function verify_csrf(): void
{
    $token = $_POST['_csrf_token'] ?? '';

    if (!is_string($token) || $token === '' || !hash_equals(csrf_token(), $token)) {
        http_response_code(400);
        exit('Sesi tidak valid atau telah kedaluwarsa. Silakan muat ulang halaman dan coba lagi.');
    }
}
