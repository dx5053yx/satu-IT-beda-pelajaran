<?php
/**
 * Flash Messages — TaskFlow
 *
 * Pesan satu kali yang ditampilkan setelah redirect (PRG pattern).
 * Tipe: success, error, warning, info
 */

/**
 * Menyimpan flash message ke session.
 */
function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Mengambil dan menghapus semua flash messages dari session.
 *
 * @return array<array{type: string, message: string}>
 */
function get_flash_messages(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $messages;
}

/**
 * Merender flash messages sebagai HTML.
 */
function render_flash_messages(): string
{
    $messages = get_flash_messages();
    if (empty($messages)) {
        return '';
    }

    $html = '';
    foreach ($messages as $msg) {
        $type = e($msg['type']);
        $text = e($msg['message']);
        $html .= '<div class="alert alert-' . $type . '" role="alert">';
        $html .= '<span class="alert-message">' . $text . '</span>';
        $html .= '<button type="button" class="alert-close" aria-label="Tutup">&times;</button>';
        $html .= '</div>';
    }
    return $html;
}
