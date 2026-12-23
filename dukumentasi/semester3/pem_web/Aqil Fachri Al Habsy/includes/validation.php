<?php
/**
 * Validasi Server-Side — TaskFlow
 *
 * Kumpulan fungsi validasi untuk form input.
 */

// Allowlist nilai yang diizinkan
const ALLOWED_STATUSES    = ['todo', 'in_progress', 'completed'];
const ALLOWED_PRIORITIES  = ['low', 'medium', 'high'];
const ALLOWED_SORT_COLS   = ['created_at', 'updated_at', 'due_date', 'title', 'priority', 'status'];
const ALLOWED_SORT_DIR    = ['asc', 'desc'];
const ALLOWED_USER_STATUS = ['active', 'inactive'];
const ALLOWED_ROLES       = ['admin', 'user'];

/**
 * Validasi email: trim, lowercase, dan cek format.
 *
 * @return array{valid: bool, value: string, error: string}
 */
function validate_email(string $email): array
{
    $email = strtolower(trim($email));

    if ($email === '') {
        return ['valid' => false, 'value' => $email, 'error' => 'Email wajib diisi.'];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['valid' => false, 'value' => $email, 'error' => 'Format email tidak valid.'];
    }

    if (mb_strlen($email) > 190) {
        return ['valid' => false, 'value' => $email, 'error' => 'Email terlalu panjang.'];
    }

    return ['valid' => true, 'value' => $email, 'error' => ''];
}

/**
 * Validasi password (minimal 10 karakter).
 */
function validate_password(string $password): array
{
    if (mb_strlen($password) < 10) {
        return ['valid' => false, 'error' => 'Password minimal 10 karakter.'];
    }

    return ['valid' => true, 'error' => ''];
}

/**
 * Validasi nama (wajib, maks 100 karakter).
 */
function validate_name(string $name): array
{
    $name = trim($name);

    if ($name === '') {
        return ['valid' => false, 'value' => $name, 'error' => 'Nama wajib diisi.'];
    }

    if (mb_strlen($name) > 100) {
        return ['valid' => false, 'value' => $name, 'error' => 'Nama maksimal 100 karakter.'];
    }

    return ['valid' => true, 'value' => $name, 'error' => ''];
}

/**
 * Validasi judul tugas (wajib, 1–160 karakter).
 */
function validate_task_title(string $title): array
{
    $title = trim($title);

    if ($title === '') {
        return ['valid' => false, 'value' => $title, 'error' => 'Judul tugas wajib diisi.'];
    }

    if (mb_strlen($title) > 160) {
        return ['valid' => false, 'value' => $title, 'error' => 'Judul tugas maksimal 160 karakter.'];
    }

    return ['valid' => true, 'value' => $title, 'error' => ''];
}

/**
 * Validasi deskripsi tugas (opsional, maks 5000 karakter).
 */
function validate_task_description(string $desc): array
{
    $desc = trim($desc);

    if (mb_strlen($desc) > 5000) {
        return ['valid' => false, 'value' => $desc, 'error' => 'Deskripsi maksimal 5.000 karakter.'];
    }

    return ['valid' => true, 'value' => $desc, 'error' => ''];
}

/**
 * Validasi nama kategori (wajib, 1–80 karakter).
 */
function validate_category_name(string $name): array
{
    $name = trim($name);

    if ($name === '') {
        return ['valid' => false, 'value' => $name, 'error' => 'Nama kategori wajib diisi.'];
    }

    if (mb_strlen($name) > 80) {
        return ['valid' => false, 'value' => $name, 'error' => 'Nama kategori maksimal 80 karakter.'];
    }

    return ['valid' => true, 'value' => $name, 'error' => ''];
}

/**
 * Validasi warna hex (#RRGGBB).
 */
function validate_color(string $color): array
{
    $color = trim($color);

    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $color)) {
        return ['valid' => false, 'value' => $color, 'error' => 'Format warna tidak valid. Gunakan format #RRGGBB.'];
    }

    return ['valid' => true, 'value' => $color, 'error' => ''];
}

/**
 * Validasi bahwa nilai termasuk dalam allowlist.
 */
function validate_in_list(string $value, array $list, string $label = 'Nilai'): array
{
    if (!in_array($value, $list, true)) {
        return ['valid' => false, 'error' => $label . ' tidak valid.'];
    }

    return ['valid' => true, 'error' => ''];
}

/**
 * Validasi format tanggal (YYYY-MM-DD).
 * Mengembalikan null jika kosong (tanggal opsional).
 */
function validate_date(?string $date, string $label = 'Tanggal'): array
{
    $date = trim($date ?? '');

    if ($date === '') {
        return ['valid' => true, 'value' => null, 'error' => ''];
    }

    $d = DateTime::createFromFormat('Y-m-d', $date);
    if (!$d || $d->format('Y-m-d') !== $date) {
        return ['valid' => false, 'value' => $date, 'error' => 'Format ' . $label . ' tidak valid.'];
    }

    return ['valid' => true, 'value' => $date, 'error' => ''];
}

/**
 * Validasi bahwa tanggal mulai tidak melewati tenggat waktu.
 */
function validate_date_range(?string $startDate, ?string $dueDate): array
{
    if ($startDate !== null && $dueDate !== null) {
        if ($startDate > $dueDate) {
            return ['valid' => false, 'error' => 'Tanggal mulai tidak boleh melewati tenggat waktu.'];
        }
    }

    return ['valid' => true, 'error' => ''];
}
