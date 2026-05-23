<?php

require_once __DIR__ . '/db.php';

define('VIEWS_PATH', __DIR__ . '/../views');

function view(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require VIEWS_PATH . '/' . $template . '.php';
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_set_cookie_params([
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function url(string $path = ''): string
{
    return BASE_URL . $path;
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    start_session();
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token)
        && !empty($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function require_csrf(): void
{
    if (!verify_csrf()) {
        http_response_code(419);
        die('Güvenlik doğrulaması başarısız (CSRF). Lütfen sayfayı yenileyip tekrar deneyin.');
    }
}

function set_flash(string $type, string $message): void
{
    start_session();
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flashes(): array
{
    start_session();
    $flashes = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashes;
}

function is_logged_in(): bool
{
    start_session();
    return !empty($_SESSION['user_id']);
}

function current_user(): ?array
{
    if (!is_logged_in()) {
        return null;
    }
    return [
        'id'   => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? '',
    ];
}

function login_user(array $user): void
{
    start_session();
    session_regenerate_id(true);
    $_SESSION['user_id']   = $user['id'];
    $_SESSION['user_name'] = $user['name'];
}

function logout_user(): void
{
    start_session();
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function require_login(): void
{
    if (!is_logged_in()) {
        set_flash('error', 'Bu sayfayı görüntülemek için giriş yapmalısınız.');
        redirect(url('/login.php'));
    }
}

function is_active(string $file): bool
{
    return basename($_SERVER['PHP_SELF']) === $file;
}

function is_valid_isbn(string $isbn): bool
{
    $clean = preg_replace('/[\s-]/', '', $isbn);
    if ($clean === '') {
        return true;
    }
    return (bool) preg_match('/^(?:\d{13}|\d{9}[\dXx])$/', $clean);
}

function handle_cover_upload(string $field, ?string &$error = null): ?string
{
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$field];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = 'Dosya yüklenirken bir hata oluştu (kod: ' . (int) $file['error'] . ').';
        return null;
    }

    if ($file['size'] > MAX_UPLOAD_SIZE) {
        $error = 'Görsel boyutu çok büyük. En fazla ' . round(MAX_UPLOAD_SIZE / 1024 / 1024, 1) . ' MB olmalı.';
        return null;
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    if (!in_array($mime, ALLOWED_IMAGE_MIME, true)) {
        $error = 'Geçersiz dosya türü. Yalnızca JPG, PNG veya WEBP yükleyebilirsiniz.';
        return null;
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($ext === 'jpeg') {
        $ext = 'jpg';
    }
    if (!in_array($ext, ALLOWED_IMAGE_EXT, true)) {
        $error = 'Geçersiz dosya uzantısı.';
        return null;
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $safeName = 'cover_' . date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
    $target   = UPLOAD_DIR . $safeName;

    if (!is_uploaded_file($file['tmp_name']) || !move_uploaded_file($file['tmp_name'], $target)) {
        $error = 'Dosya kaydedilemedi.';
        return null;
    }

    return $safeName;
}

function delete_cover(?string $filename): void
{
    if (!$filename) {
        return;
    }
    $path = UPLOAD_DIR . basename($filename);
    if (is_file($path)) {
        @unlink($path);
    }
}

function query_string(array $overrides = []): string
{
    $params = array_merge($_GET, $overrides);
    $params = array_filter($params, static fn($v) => $v !== '' && $v !== null);
    return http_build_query($params);
}

function sort_link(string $column, string $label, string $currentSort, string $currentDir): string
{
    $newDir = ($currentSort === $column && strtoupper($currentDir) === 'ASC') ? 'desc' : 'asc';

    $arrow = '';
    if ($currentSort === $column) {
        $arrow = strtoupper($currentDir) === 'ASC' ? ' ▲' : ' ▼';
    }

    $href = url('/books.php?' . query_string(['sort' => $column, 'dir' => $newDir, 'page' => 1]));

    return '<a href="' . e($href) . '" class="inline-flex items-center hover:text-brand-600">' . e($label) . $arrow . '</a>';
}
