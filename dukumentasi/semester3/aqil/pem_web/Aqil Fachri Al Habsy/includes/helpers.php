<?php
/**
 * Helper Umum — TaskFlow
 *
 * Fungsi utilitas yang digunakan di seluruh aplikasi.
 */

/**
 * Escape output HTML untuk mencegah XSS.
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Mengarahkan browser ke URL tertentu dan menghentikan eksekusi.
 */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/**
 * Mendapatkan base URL aplikasi.
 */
function base_url(string $path = ''): string
{
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $scriptDir = dirname($scriptName);
    $base = $scriptDir === '.' ? '' : rtrim($scriptDir, '/');
    $appRootFound = false;

    $scriptFile = realpath($_SERVER['SCRIPT_FILENAME'] ?? '');
    $appRoot = realpath(defined('BASE_PATH') ? BASE_PATH : __DIR__ . '/..');

    // Kurangi direktori route saat ini dari URL, agar tautan selalu kembali
    // ke akar aplikasi meski folder XAMPP bernama selain "taskflow".
    if ($scriptFile !== false && $appRoot !== false) {
        $rootPrefix = rtrim($appRoot, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
        if (str_starts_with($scriptFile, $rootPrefix)) {
            $relativeScript = substr($scriptFile, strlen($rootPrefix));
            $relativeDir = dirname(str_replace(DIRECTORY_SEPARATOR, '/', $relativeScript));
            $directoryDepth = $relativeDir === '.' ? 0 : substr_count($relativeDir, '/') + 1;

            for ($level = 0; $level < $directoryDepth; $level++) {
                $base = dirname($base);
            }

            if ($base === '.' || $base === DIRECTORY_SEPARATOR) {
                $base = '';
            }
            $appRootFound = true;
        }
    }

    // Fallback untuk server yang tidak menyediakan SCRIPT_FILENAME yang valid.
    if (!$appRootFound) {
        $pos = strpos($base, '/taskflow');
        if ($pos !== false) {
            $base = substr($base, 0, $pos) . '/taskflow';
        }
    }

    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

/**
 * Memastikan request menggunakan method POST.
 * Digunakan pada endpoint aksi yang hanya menerima POST.
 */
function require_post(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        exit('Method Not Allowed.');
    }
}

/** Membatasi halaman formulir pada request GET dan POST. */
function require_get_or_post(): void
{
    if (!in_array($_SERVER['REQUEST_METHOD'], ['GET', 'POST'], true)) {
        http_response_code(405);
        exit('Method Not Allowed.');
    }
}

/**
 * Mendapatkan nilai input dari POST dengan trim.
 */
function input(string $key, string $default = ''): string
{
    $value = $_POST[$key] ?? $default;
    return is_string($value) || is_numeric($value) ? trim((string) $value) : $default;
}

/**
 * Mendapatkan nilai password dari POST tanpa mengubah spasi yang disengaja.
 */
function raw_input(string $key): string
{
    $value = $_POST[$key] ?? '';
    return is_string($value) ? $value : '';
}

/**
 * Mendapatkan nilai input dari GET dengan trim.
 */
function query(string $key, string $default = ''): string
{
    $value = $_GET[$key] ?? $default;
    return is_string($value) || is_numeric($value) ? trim((string) $value) : $default;
}

/**
 * Mendapatkan integer dari GET.
 */
function query_int(string $key, int $default = 0): int
{
    $val = $_GET[$key] ?? null;
    if (!is_string($val) || $val === '' || !ctype_digit($val)) {
        return $default;
    }

    $parsed = filter_var($val, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0]]);
    return $parsed === false ? $default : $parsed;
}

/** Format tanggal database dengan nama bulan Bahasa Indonesia. */
function taskflow_format_date(string $date): string
{
    $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
    if (!$parsed || $parsed->format('Y-m-d') !== $date) {
        return 'Tanggal tidak valid';
    }

    $months = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    return $parsed->format('j') . ' ' . $months[(int) $parsed->format('n')] . ' ' . $parsed->format('Y');
}
