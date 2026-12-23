<?php
/** Helpers untuk akun demo lokal yang opsional. */

/** Membaca konfigurasi demo lokal dan memvalidasi struktur dasarnya. */
function taskflow_demo_accounts_config(): ?array
{
    $configFile = BASE_PATH . '/config/demo-accounts.php';
    // File lokal opsional ini mungkin tidak dapat dibaca oleh user Apache.
    // Jangan biarkan konfigurasi demo yang tidak tersedia mematikan halaman login.
    if (!is_file($configFile) || !is_readable($configFile)) {
        return null;
    }

    $config = require $configFile;
    if (!is_array($config) || ($config['enabled'] ?? false) !== true) {
        return null;
    }

    foreach (['admin', 'user'] as $role) {
        $account = $config[$role] ?? null;
        if (!is_array($account)) {
            return null;
        }

        foreach (['name', 'email', 'password'] as $key) {
            if (!isset($account[$key]) || !is_string($account[$key]) || $account[$key] === '') {
                return null;
            }
        }

        if (!filter_var($account['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($account['password']) < 10) {
            return null;
        }
    }

    return $config;
}

/** Tampilkan kredensial hanya pada request loopback dari browser lokal. */
function taskflow_is_local_demo_request(): bool
{
    $hostHeader = (string) ($_SERVER['HTTP_HOST'] ?? '');
    $requestHost = parse_url('http://' . $hostHeader, PHP_URL_HOST);
    $requestHost = is_string($requestHost) ? strtolower(trim($requestHost, '[]')) : '';
    $remoteAddress = strtolower(trim((string) ($_SERVER['REMOTE_ADDR'] ?? ''), '[]'));

    return in_array($requestHost, ['localhost', '127.0.0.1', '::1'], true)
        && in_array($remoteAddress, ['127.0.0.1', '::1'], true);
}

/** Pastikan kedua akun sesuai role, aktif, dan sandinya cocok dengan konfigurasi lokal. */
function taskflow_demo_accounts_ready(PDO $pdo, array $config): bool
{
    $lookup = $pdo->prepare(
        'SELECT role, status, must_change_password, password_hash
         FROM users WHERE email = :email LIMIT 1'
    );

    foreach (['admin', 'user'] as $role) {
        $account = $config[$role];
        $lookup->execute(['email' => $account['email']]);
        $stored = $lookup->fetch();

        if (!$stored
            || $stored['role'] !== $role
            || $stored['status'] !== 'active'
            || (bool) $stored['must_change_password']
            || !password_verify($account['password'], $stored['password_hash'])) {
            return false;
        }
    }

    return true;
}
