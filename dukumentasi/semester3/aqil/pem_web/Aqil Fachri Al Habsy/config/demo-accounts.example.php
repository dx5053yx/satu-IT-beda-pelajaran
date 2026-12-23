<?php
/**
 * Salin menjadi config/demo-accounts.php untuk akun demo lokal.
 * Jangan commit file config/demo-accounts.php; isinya ditampilkan pada login lokal.
 */

return [
    'enabled' => false,
    'admin' => [
        'name' => 'Admin Demo',
        'email' => 'demo.admin@example.test',
        'password' => '',
    ],
    'user' => [
        'name' => 'User Demo',
        'email' => 'demo.user@example.test',
        'password' => '',
    ],
];
