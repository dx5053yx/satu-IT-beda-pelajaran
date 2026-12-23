<?php
/**
 * Membuat akun demo lokal secara idempotent.
 * Jalankan dari root proyek: php database/seed_demo_accounts.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/demo_accounts.php';

$config = taskflow_demo_accounts_config();
if ($config === null) {
    fwrite(STDERR, "Konfigurasi demo belum aktif atau belum lengkap. Periksa config/demo-accounts.php.\n");
    exit(1);
}

foreach (['admin', 'user'] as $role) {
    $passwordValidation = validate_password($config[$role]['password']);
    $emailValidation = validate_email($config[$role]['email']);
    $nameValidation = validate_name($config[$role]['name']);
    if (!$passwordValidation['valid'] || !$emailValidation['valid'] || !$nameValidation['valid']) {
        fwrite(STDERR, "Konfigurasi akun demo tidak valid. Periksa email, nama, dan panjang password.\n");
        exit(1);
    }
}

$pdo = db();
$created = [];

try {
    $pdo->beginTransaction();
    $activeAdmin = $pdo->query(
        "SELECT id FROM users WHERE role = 'admin' AND status = 'active' LIMIT 1 FOR UPDATE"
    )->fetchColumn();
    if ($activeAdmin === false) {
        throw new RuntimeException('Buat admin pertama melalui setup sebelum menambahkan akun demo.');
    }

    $lookup = $pdo->prepare(
        'SELECT id, role, status, must_change_password, password_hash
         FROM users WHERE email = :email LIMIT 1 FOR UPDATE'
    );
    $insert = $pdo->prepare(
        'INSERT INTO users (name, email, password_hash, role, status, must_change_password)
         VALUES (:name, :email, :password_hash, :role, \'active\', 0)'
    );

    foreach (['admin', 'user'] as $role) {
        $account = $config[$role];
        $lookup->execute(['email' => $account['email']]);
        $existing = $lookup->fetch();

        if ($existing) {
            $matches = $existing['role'] === $role
                && $existing['status'] === 'active'
                && !(bool) $existing['must_change_password']
                && password_verify($account['password'], $existing['password_hash']);

            if (!$matches) {
                throw new RuntimeException(
                    'Email demo sudah digunakan akun lain; tidak ada akun yang ditimpa: ' . $account['email']
                );
            }

            $created[] = ['email' => $account['email'], 'state' => 'sudah tersedia'];
            continue;
        }

        $insert->execute([
            'name' => trim($account['name']),
            'email' => strtolower(trim($account['email'])),
            'password_hash' => password_hash($account['password'], PASSWORD_DEFAULT),
            'role' => $role,
        ]);
        $created[] = ['email' => $account['email'], 'state' => 'dibuat'];
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log('TaskFlow Demo Account Seeder Error: ' . $e->getMessage());
    fwrite(STDERR, $e instanceof RuntimeException
        ? $e->getMessage() . "\n"
        : "Akun demo belum dapat disiapkan. Periksa koneksi database dan coba lagi.\n");
    exit(1);
}

foreach ($created as $account) {
    fwrite(STDOUT, $account['state'] . ': ' . $account['email'] . "\n");
}
