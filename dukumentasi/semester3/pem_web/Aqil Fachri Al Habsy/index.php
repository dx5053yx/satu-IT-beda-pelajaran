<?php
/**
 * TaskFlow — Entry Point
 *
 * Menampilkan landing page untuk pengunjung publik dan mengarahkan session
 * aktif ke dashboard sesuai role.
 */

require_once __DIR__ . '/includes/bootstrap.php';

// Halaman publik tetap bisa dibuka tanpa koneksi database.
if (!is_logged_in()) {
    require __DIR__ . '/landing.php';
    exit;
}

// Ambil ulang status dan role akun dari database pada setiap request terlindungi.
// Helper ini juga mengarahkan akun yang wajib mengganti password.
require_login();

// Sudah login, arahkan ke dashboard sesuai role
if (current_user_role() === 'admin') {
    redirect(base_url('admin/index.php'));
}

redirect(base_url('dashboard/index.php'));
