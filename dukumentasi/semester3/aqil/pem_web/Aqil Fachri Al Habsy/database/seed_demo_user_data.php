<?php
/**
 * Mengisi kategori dan tugas contoh hanya untuk user demo lokal.
 * Jalankan dari root proyek: php database/seed_demo_user_data.php
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/includes/bootstrap.php';
require_once dirname(__DIR__) . '/includes/demo_accounts.php';

$config = taskflow_demo_accounts_config();
if ($config === null || !isset($config['user'])) {
    fwrite(STDERR, "Konfigurasi akun demo belum aktif atau belum lengkap.\n");
    exit(1);
}

$demoUser = $config['user'];
$categories = [
    'Kuliah' => '#2563EB',
    'TaskFlow' => '#7C3AED',
    'Pribadi' => '#0F766E',
];

$pdo = db();
$categoryStates = [];
$taskStates = [];
$today = new DateTimeImmutable('today');
$now = new DateTimeImmutable('now');

$taskSeeds = [
    [
        'title' => 'Review materi basis data',
        'description' => 'Baca ulang catatan relasi, normalisasi, dan query SQL.',
        'category' => 'Kuliah',
        'priority' => 'medium',
        'status' => 'todo',
        'start_offset' => 0,
        'due_offset' => 1,
    ],
    [
        'title' => 'Selesaikan laporan praktikum',
        'description' => 'Rapikan hasil praktikum dan lengkapi kesimpulan.',
        'category' => 'Kuliah',
        'priority' => 'high',
        'status' => 'in_progress',
        'start_offset' => -1,
        'due_offset' => 2,
    ],
    [
        'title' => 'Implementasi filter daftar tugas',
        'description' => 'Periksa filter status, prioritas, dan kategori pada halaman tugas.',
        'category' => 'TaskFlow',
        'priority' => 'high',
        'status' => 'todo',
        'start_offset' => 0,
        'due_offset' => 3,
    ],
    [
        'title' => 'Rapikan tampilan dashboard',
        'description' => 'Cek ringkasan statistik dan daftar tugas mendatang.',
        'category' => 'TaskFlow',
        'priority' => 'medium',
        'status' => 'in_progress',
        'start_offset' => -1,
        'due_offset' => 4,
    ],
    [
        'title' => 'Backup berkas proyek',
        'description' => 'Simpan salinan source code dan dokumentasi proyek.',
        'category' => 'Pribadi',
        'priority' => 'low',
        'status' => 'completed',
        'start_offset' => -5,
        'due_offset' => -2,
    ],
    [
        'title' => 'Susun jadwal belajar minggu ini',
        'description' => 'Tentukan waktu belajar untuk setiap mata kuliah.',
        'category' => 'Pribadi',
        'priority' => 'low',
        'status' => 'todo',
        'start_offset' => 0,
        'due_offset' => 6,
    ],
];

try {
    $pdo->beginTransaction();

    $userLookup = $pdo->prepare(
        'SELECT id, role, status, must_change_password, password_hash
         FROM users WHERE email = :email LIMIT 1 FOR UPDATE'
    );
    $userLookup->execute(['email' => strtolower(trim($demoUser['email']))]);
    $storedUser = $userLookup->fetch();

    if (!$storedUser
        || $storedUser['role'] !== 'user'
        || $storedUser['status'] !== 'active'
        || (bool) $storedUser['must_change_password']
        || !password_verify($demoUser['password'], $storedUser['password_hash'])) {
        throw new RuntimeException('Akun user demo tidak cocok atau belum aktif; data tidak ditambahkan.');
    }
    $userId = (int) $storedUser['id'];

    $categoryLookup = $pdo->prepare(
        'SELECT id FROM categories WHERE user_id = :user_id AND name = :name LIMIT 1 FOR UPDATE'
    );
    $categoryInsert = $pdo->prepare(
        'INSERT INTO categories (user_id, name, color) VALUES (:user_id, :name, :color)'
    );

    $categoryIds = [];
    foreach ($categories as $name => $color) {
        $categoryLookup->execute(['user_id' => $userId, 'name' => $name]);
        $categoryId = $categoryLookup->fetchColumn();
        if ($categoryId === false) {
            $categoryInsert->execute(['user_id' => $userId, 'name' => $name, 'color' => $color]);
            $categoryId = $pdo->lastInsertId();
            $categoryStates[] = ['name' => $name, 'state' => 'ditambahkan'];
        } else {
            $categoryStates[] = ['name' => $name, 'state' => 'sudah ada'];
        }
        $categoryIds[$name] = (int) $categoryId;
    }

    $taskLookup = $pdo->prepare(
        'SELECT id FROM tasks WHERE user_id = :user_id AND title = :title LIMIT 1 FOR UPDATE'
    );
    $taskInsert = $pdo->prepare(
        'INSERT INTO tasks
            (user_id, category_id, title, description, priority, status, start_date, due_date, completed_at)
         VALUES
            (:user_id, :category_id, :title, :description, :priority, :status, :start_date, :due_date, :completed_at)'
    );

    foreach ($taskSeeds as $task) {
        $taskLookup->execute(['user_id' => $userId, 'title' => $task['title']]);
        if ($taskLookup->fetchColumn() !== false) {
            $taskStates[] = ['title' => $task['title'], 'state' => 'sudah ada'];
            continue;
        }

        $startDate = $today->modify(($task['start_offset'] >= 0 ? '+' : '') . $task['start_offset'] . ' days');
        $dueDate = $today->modify(($task['due_offset'] >= 0 ? '+' : '') . $task['due_offset'] . ' days');
        $completedAt = $task['status'] === 'completed' ? $now->format('Y-m-d H:i:s') : null;

        $taskInsert->execute([
            'user_id' => $userId,
            'category_id' => $categoryIds[$task['category']],
            'title' => $task['title'],
            'description' => $task['description'],
            'priority' => $task['priority'],
            'status' => $task['status'],
            'start_date' => $startDate->format('Y-m-d'),
            'due_date' => $dueDate->format('Y-m-d'),
            'completed_at' => $completedAt,
        ]);
        $taskStates[] = ['title' => $task['title'], 'state' => 'ditambahkan'];
    }

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('TaskFlow Demo User Data Seeder Error: ' . $e->getMessage());
    fwrite(STDERR, $e instanceof RuntimeException
        ? $e->getMessage() . "\n"
        : "Data demo belum dapat disiapkan. Periksa koneksi database lalu coba lagi.\n");
    exit(1);
}

foreach ($categoryStates as $category) {
    fwrite(STDOUT, 'Kategori ' . $category['state'] . ': ' . $category['name'] . "\n");
}
foreach ($taskStates as $task) {
    fwrite(STDOUT, 'Tugas ' . $task['state'] . ': ' . $task['title'] . "\n");
}
