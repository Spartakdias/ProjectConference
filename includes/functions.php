<?php
require_once __DIR__ . '/db.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax',
    'use_strict_mode' => true]);
}

// Безопасный вывод текста в HTML (защита от XSS).
function e(?string $text): string {
    return htmlspecialchars($text ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Получаем текущего пользователя из сессии.
function user(): ?array {
    return $_SESSION['user'] ?? null;
}

// Проверяем, выполнен ли вход.
function logged_in(): bool {
    return user() !== null;
}

// Проверяем роль администратора.
function admin(): bool {
    return (user()['role'] ?? '') === 'admin';
}

// Запрещаем доступ гостям.
function require_login(): void {
    if (!logged_in()) {
        header('Location: login.php');
        exit;
    }
}

// Проверяем права на сервере.
function require_admin(): void {
    require_login();
    if (!admin()) {
        http_response_code(403);
        exit('403 Forbidden: admin only');
    }
}

// Создаём токен защиты формы.
function csrf(): string {
    if (!isset($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(24));
    }
    return $_SESSION['csrf'];
}

// Проверяем токен перед изменением данных.
function check_csrf(): void {
    if (!hash_equals(csrf(), (string) ($_POST['csrf'] ?? ''))) {
        http_response_code(419);
        exit('Invalid security token. Reload and try again.');
    }
}
function redirect(string $url): void {
    header('Location: ' . $url);
    exit;
}
function flash(string $message): void {
    $_SESSION['flash'] = $message;
}
function take_flash(): string {
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $message;
}

// Получаем конференцию и связанные данные.
function find_conference(int $id): ?array {
    $query = db()->prepare('SELECT c.*, k.name AS category, v.name AS venue, v.city, v.address
        FROM conferences c JOIN categories k ON k.id = c.category_id
        JOIN venues v ON v.id = c.venue_id WHERE c.id = ?');
    $query->execute([$id]);
    return $query->fetch() ?: null;
}
function request_int(string $name): int {
    return filter_input(INPUT_GET, $name, FILTER_VALIDATE_INT) ?: 0;
}

// Считаем количество свободных мест.
function capacity_left(int $conferenceId): int {
    $q = db()->prepare("SELECT c.capacity - (SELECT COUNT(*)
        FROM registrations r
        WHERE r.conference_id = c.id AND r.status = 'active') AS left_count
        FROM conferences c
        WHERE c.id = ?");
    $q->execute([$conferenceId]);
    return (int) ($q->fetchColumn() ?: 0);
}
