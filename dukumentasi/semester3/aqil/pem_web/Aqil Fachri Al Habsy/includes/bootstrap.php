<?php
/**
 * Bootstrap — TaskFlow
 *
 * File ini dimuat oleh setiap halaman sebagai titik masuk utama.
 * Memuat konfigurasi, koneksi database, dan semua helper.
 */

// Cegah akses langsung via browser
if (basename($_SERVER['SCRIPT_FILENAME']) === 'bootstrap.php') {
    http_response_code(403);
    exit('Akses ditolak.');
}

// Mulai session dengan konfigurasi aman
if (session_status() === PHP_SESSION_NONE) {
    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly'  => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

// Tentukan base path aplikasi
define('BASE_PATH', dirname(__DIR__));
date_default_timezone_set('Asia/Jakarta');

// Muat semua helper
require_once BASE_PATH . '/includes/database.php';
require_once BASE_PATH . '/includes/helpers.php';
require_once BASE_PATH . '/includes/csrf.php';
require_once BASE_PATH . '/includes/flash.php';
require_once BASE_PATH . '/includes/auth.php';
require_once BASE_PATH . '/includes/validation.php';
