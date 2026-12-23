<?php
/**
 * Konfigurasi Database — TaskFlow
 *
 * Salin file ini menjadi database.php:
 *   cp config/database.example.php config/database.php
 *
 * Lalu sesuaikan nilai di bawah dengan instalasi XAMPP Anda.
 * JANGAN commit file database.php ke repository.
 */

return [
    'host'     => '127.0.0.1',
    'port'     => '3306',
    // Isi path socket bila MySQL lokal tidak menerima koneksi TCP.
    // Contoh XAMPP Linux: /opt/lampp/var/mysql/mysql.sock
    'socket'   => '',
    'dbname'   => 'taskflow_db',
    'username' => 'root',
    'password' => '',
    'charset'  => 'utf8mb4',
];
