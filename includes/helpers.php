<?php
/**
 * Security, formatting, CSRF, URL, and upload helpers.
 */

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function format_inr(int|float|string $amount): string
{
    $num = (int) $amount;
    $str = (string) abs($num);
    if (strlen($str) > 3) {
        $last3 = substr($str, -3);
        $rest = substr($str, 0, -3);
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);
        $formatted = $rest . ',' . $last3;
    } else {
        $formatted = $str;
    }
    return ($num < 0 ? '-' : '') . '₹' . $formatted;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function base_prefix(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
    return str_contains($script, '/admin/') ? '../' : '';
}

function asset_url(string $path): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    $clean = ltrim(str_replace('\\', '/', $path), '/');
    return base_prefix() . $clean;
}

function whatsapp_link(string $message = ''): string
{
    $base = 'https://wa.me/' . rawurlencode(WHATSAPP_NUMBER);
    if ($message !== '') {
        return $base . '?text=' . rawurlencode($message);
    }
    return $base;
}

function sanitize_slug(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-') ?: 'listing';
}

function current_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function require_admin(): void
{
    if (!current_admin_logged_in()) {
        redirect('login.php');
    }
}

/**
 * Validates and stores uploaded images safely inside uploads/.
 * Returns array of relative paths like ['uploads/room_xxx.jpg'].
 */
function handle_image_uploads(string $inputName, int $maxFiles = 4, int $maxSizeBytes = 4194304): array
{
    if (empty($_FILES[$inputName]) || !is_array($_FILES[$inputName]['name'])) {
        return ['paths' => [], 'errors' => []];
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $allowedMime = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $paths = [];
    $errors = [];
    $count = min(count($_FILES[$inputName]['name']), $maxFiles);

    for ($i = 0; $i < $count; $i++) {
        $err = $_FILES[$inputName]['error'][$i] ?? UPLOAD_ERR_NO_FILE;
        if ($err === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if ($err !== UPLOAD_ERR_OK) {
            $errors[] = 'One of the uploaded images failed to upload (code ' . (int) $err . ').';
            continue;
        }

        $tmp = $_FILES[$inputName]['tmp_name'][$i] ?? '';
        $size = (int) ($_FILES[$inputName]['size'][$i] ?? 0);
        $origName = (string) ($_FILES[$inputName]['name'][$i] ?? 'image');

        if ($size <= 0 || $size > $maxSizeBytes) {
            $errors[] = e($origName) . ' exceeds the 4 MB image size limit.';
            continue;
        }

        $info = @getimagesize($tmp);
        $mime = $info['mime'] ?? '';
        if (!$info || !isset($allowedMime[$mime])) {
            $errors[] = e($origName) . ' must be a valid JPG, PNG, or WEBP image.';
            continue;
        }

        $ext = $allowedMime[$mime];
        $filename = 'room_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $dest = UPLOAD_DIR . DIRECTORY_SEPARATOR . $filename;

        if (move_uploaded_file($tmp, $dest)) {
            $paths[] = 'uploads/' . $filename;
        } else {
            $errors[] = 'Could not save uploaded image ' . e($origName) . '.';
        }
    }

    return ['paths' => $paths, 'errors' => $errors];
}

function active_nav(string $target): string
{
    $current = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    return $current === $target ? 'active' : '';
}
