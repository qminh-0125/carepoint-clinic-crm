<?php

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function render(string $view, array $data = [], int $status = 200, ?string $layout = 'layouts/main'): void
{
    http_response_code($status);
    $GLOBALS['__view_data'] = $data;

    extract($data, EXTR_SKIP);
    ob_start();
    require APP_ROOT . '/app/Views/' . $view . '.php';
    $content = ob_get_clean();

    if ($layout === null) {
        echo $content;
        return;
    }

    require APP_ROOT . '/app/Views/' . $layout . '.php';
}

function partial(string $name, array $data = []): void
{
    extract($data, EXTR_SKIP);
    require APP_ROOT . '/app/Views/partials/' . $name . '.php';
}

function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

function get_flash(): array
{
    $messages = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $messages;
}

function old(string $key, mixed $default = ''): mixed
{
    return $GLOBALS['__view_data']['old'][$key] ?? $_SESSION['_old'][$key] ?? $default;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function current_user_name(): string
{
    return $_SESSION['user_name'] ?? '';
}

function current_user_role(): string
{
    return $_SESSION['user_role'] ?? '';
}

function is_admin(): bool
{
    return current_user_role() === 'admin';
}

function require_admin(): void
{
    require_login();

    if (!is_admin()) {
        flash('error', 'Tài khoản này không có quyền xóa dữ liệu.');
        redirect('/dashboard');
    }
}

function require_login(): void
{
    $timeout = (int) ($GLOBALS['app_config']['session_timeout'] ?? 900);

    if (!is_logged_in()) {
        flash('error', 'Vui lòng đăng nhập để tiếp tục.');
        redirect('/login');
    }

    if (!empty($_SESSION['last_activity']) && time() - (int) $_SESSION['last_activity'] > $timeout) {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }
        session_destroy();
        session_start();
        flash('error', 'Phiên đăng nhập đã hết hạn.');
        redirect('/login');
    }

    $_SESSION['last_activity'] = time();
}

function log_app_error(Throwable|string $error): void
{
    $message = $error instanceof Throwable ? $error->getMessage() : $error;
    $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
    file_put_contents(APP_ROOT . '/storage/logs/app.log', $line, FILE_APPEND);
}

function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        render('errors/405', ['title' => 'Yêu cầu không hợp lệ'], 405);
        exit;
    }
}

function patient_status_label(string $status): string
{
    return [
        'new' => 'Mới',
        'contacted' => 'Đã liên hệ',
        'scheduled' => 'Đã hẹn lịch',
        'closed' => 'Đã đóng',
    ][$status] ?? $status;
}

function appointment_status_label(string $status): string
{
    return [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'done' => 'Đã khám',
        'cancelled' => 'Đã hủy',
    ][$status] ?? $status;
}

function department_label(string $department): string
{
    return [
        'general' => 'Tổng quát',
        'dental' => 'Nha khoa',
        'cardiology' => 'Tim mạch',
        'dermatology' => 'Da liễu',
        'pediatrics' => 'Nhi khoa',
    ][$department] ?? $department;
}

function gender_label(string $gender): string
{
    return [
        'male' => 'Nam',
        'female' => 'Nữ',
        'other' => 'Khác',
    ][$gender] ?? $gender;
}
