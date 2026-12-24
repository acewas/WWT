<?php
declare(strict_types=1);

$configFile = dirname(__DIR__) . '/config.local.php';
if (!is_file($configFile)) {
    http_response_code(503);
    exit('The site is not configured yet. Create public_html/config.local.php with your hosting configuration.');
}

function asset_url(?string $path): string
{
    $path = trim((string)$path);
    if ($path === '' || str_contains($path, '..') || !preg_match('#^[a-zA-Z0-9_./-]+$#', $path)) {
        return '';
    }
    return url($path);
}

function formatted_date(?string $date): string
{
    $timestamp = $date === null ? false : strtotime($date);
    return $timestamp === false ? '' : date('M j, Y', $timestamp);
}

$config = require $configFile;
if (!is_array($config)) {
    http_response_code(503);
    exit('The site configuration is invalid.');
}

ini_set('display_errors', '0');
ini_set('log_errors', '1');
ini_set('session.use_strict_mode', '1');

$isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
session_set_cookie_params([
    'httponly' => true,
    'secure' => $isHttps,
    'samesite' => 'Lax',
    'path' => '/',
]);
session_start();

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

function db(): PDO
{
    global $config;
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = trim((string)($config['database_host'] ?? ''));
    $name = trim((string)($config['database_name'] ?? ''));
    $user = trim((string)($config['database_user'] ?? ''));
    $password = (string)($config['database_password'] ?? '');
    if ($host === '' || $name === '' || $user === '' || $password === '') {
        throw new RuntimeException('Database configuration is incomplete.');
    }

    $dsn = "mysql:host={$host};dbname={$name};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return '/' . ltrim($path, '/');
}

function redirect(string $path): never
{
    header('Location: ' . url($path), true, 303);
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['csrf_token'];
}

function verify_csrf(): void
{
    $submitted = (string)($_POST['csrf_token'] ?? '');
    if ($submitted === '' || !hash_equals(csrf_token(), $submitted)) {
        http_response_code(400);
        exit('The form expired. Reload the page and try again.');
    }
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function flash(string $message, string $kind = 'success'): void
{
    $_SESSION['flash'] = ['message' => $message, 'kind' => $kind];
}

function take_flash(): ?array
{
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($message) ? $message : null;
}

function rows(PDO $pdo, string $sql, array $params = []): array
{
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    return $statement->fetchAll();
}

function row(PDO $pdo, string $sql, array $params = []): ?array
{
    $statement = $pdo->prepare($sql);
    $statement->execute($params);
    $result = $statement->fetch();
    return $result === false ? null : $result;
}

function lines(?string $value): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\R/u', (string)$value) ?: []), 'strlen'));
}

function current_path(): string
{
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    return '/' . trim(is_string($path) ? $path : '/', '/');
}

function render(string $title, string $view, array $data = [], int $status = 200): void
{
    http_response_code($status);
    extract($data, EXTR_SKIP);
    $flashMessage = take_flash();
    ob_start();
    require dirname(__DIR__) . '/views/' . $view . '.php';
    $content = (string)ob_get_clean();
    require __DIR__ . '/layout.php';
    exit;
}

function set_notice(string $message, string $kind = 'success'): void
{
    flash($message, $kind);
}

function valid_email(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

function text_input(string $key, int $maxLength = 10000): string
{
    $value = trim((string)($_POST[$key] ?? ''));
    return function_exists('mb_substr')
        ? mb_substr($value, 0, $maxLength, 'UTF-8')
        : substr($value, 0, $maxLength);
}

function safe_return_path(): string
{
    $path = (string)($_POST['next'] ?? '/');
    if ($path === '' || $path[0] !== '/' || str_starts_with($path, '//')) {
        return '/';
    }
    return $path;
}

function upload_private_file(string $field): ?string
{
    if (!isset($_FILES[$field]) || !is_array($_FILES[$field])) {
        return null;
    }
    $file = $_FILES[$field];
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK || (int)$file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('The file upload failed or is larger than 5 MB.');
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file((string)$file['tmp_name']);
    $extensions = [
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
    ];
    if (!is_string($mime) || !isset($extensions[$mime])) {
        throw new RuntimeException('Upload a PDF, DOC, or DOCX file.');
    }

    $directory = dirname(__DIR__) . '/storage/private';
    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Private upload storage is unavailable.');
    }
    $name = bin2hex(random_bytes(24)) . '.' . $extensions[$mime];
    $destination = $directory . '/' . $name;
    if (!move_uploaded_file((string)$file['tmp_name'], $destination)) {
        throw new RuntimeException('The uploaded file could not be saved.');
    }
    chmod($destination, 0600);
    return 'storage/private/' . $name;
}
