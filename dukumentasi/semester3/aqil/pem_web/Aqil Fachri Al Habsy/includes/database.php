<?php
/**
 * Koneksi Database PDO — TaskFlow
 *
 * Menyediakan singleton PDO. Panggil db() untuk mendapatkan koneksi.
 */

/**
 * Mengembalikan instance PDO tunggal.
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $configFile = BASE_PATH . '/config/database.php';

    if (!file_exists($configFile)) {
        http_response_code(500);
        exit('Konfigurasi database belum tersedia. Salin config/database.example.php menjadi config/database.php dan sesuaikan isinya.');
    }

    $config = require $configFile;
    $requiredKeys = ['host', 'port', 'dbname', 'username', 'password', 'charset'];
    if (!is_array($config) || array_diff($requiredKeys, array_keys($config)) !== []) {
        http_response_code(500);
        exit('Konfigurasi database tidak lengkap. Periksa config/database.php.');
    }
    foreach ($requiredKeys as $key) {
        if (!is_string($config[$key])) {
            http_response_code(500);
            exit('Konfigurasi database tidak valid. Periksa config/database.php.');
        }
    }
    $socket = $config['socket'] ?? '';
    if (!is_string($socket)) {
        http_response_code(500);
        exit('Konfigurasi database tidak valid. Periksa config/database.php.');
    }

    $dsn = $socket !== ''
        ? sprintf('mysql:unix_socket=%s;dbname=%s;charset=%s', $socket, $config['dbname'], $config['charset'])
        : sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['dbname'],
            $config['charset']
        );

    try {
        $pdo = new PDO($dsn, $config['username'], $config['password'], [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        // Jangan tampilkan detail error database ke browser
        error_log('TaskFlow DB Error: ' . $e->getMessage());
        http_response_code(500);
        exit('Gagal terhubung ke database. Periksa konfigurasi dan pastikan MySQL sudah berjalan.');
    }

    return $pdo;
}
