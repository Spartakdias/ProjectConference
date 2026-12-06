<?php
require_once __DIR__.'/../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
function reply(int $status, string $message, array $other = []): never {
    http_response_code($status);
    echo json_encode(['message' => $message] + $other);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    reply(405, 'POST required.');
}
if (!logged_in()) {
    reply(401, 'Please log in first.');
}
if (!hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) {
    reply(419, 'Invalid security token.');
}
$id = filter_var($_POST['conference_id'] ?? null, FILTER_VALIDATE_INT);
$action = $_POST['action'] ?? '';
if (!$id || $id < 1 || !in_array($action, ['join', 'cancel'], true)) {
    reply(422, 'Invalid request.');
}
$pdo = db();
try {
    $pdo->beginTransaction();
    // Lock conference to prevent overbooking when two users join at the same moment.
    $q = $pdo->prepare('SELECT capacity,starts_at,status
        FROM conferences
        WHERE id=?
        FOR UPDATE');
    $q->execute([$id]);
    $event = $q->fetch();
    if (!$event) {
        $pdo->rollBack();
        reply(404, 'Conference not found.');
    }
    $q = $pdo->prepare('SELECT status
        FROM registrations
        WHERE conference_id=? AND user_id=?');
    $q->execute([$id, user()['id']]);
    $current = $q->fetchColumn();
    if ($action === 'join') {
        if ($event['status'] !== 'published' || strtotime($event['starts_at']) <= time()) {
            $pdo->rollBack();
            reply(422, 'Registration is closed.');
        }
        if ($current === 'active') {
            $pdo->rollBack();
            reply(409, 'You are already registered.');
        }
        $q = $pdo->prepare("SELECT COUNT(*)
        FROM registrations
        WHERE conference_id=? AND status='active'");
        $q->execute([$id]);
        if ((int)$q->fetchColumn() >= (int)$event['capacity']) {
            $pdo->rollBack();
            reply(409, 'No seats available.');
        }
        $q = $pdo->prepare("INSERT INTO registrations(user_id,conference_id,status)
        VALUES(?,?,'active')
        ON DUPLICATE KEY UPDATE status='active',created_at=CURRENT_TIMESTAMP");
        $q->execute([user()['id'], $id]);
        $registered = true;
        $message = 'You successfully joined the conference!';
    } else {
        if ($current !== 'active') {
            $pdo->rollBack();
            reply(409, 'You are not registered.');
        }
        $q = $pdo->prepare("UPDATE registrations
        SET status='cancelled'
        WHERE user_id=? AND conference_id=?");
        $q->execute([user()['id'], $id]);
        $registered = false;
        $message = 'Your registration was cancelled.';
    }
    $q = $pdo->prepare("SELECT COUNT(*)
        FROM registrations
        WHERE conference_id=? AND status='active'");
    $q->execute([$id]);
    $left = (int)$event['capacity']-(int)$q->fetchColumn();
    $pdo->commit();
    reply(200, $message, ['registered' => $registered, 'seats' => $left]);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log($e->getMessage());
    reply(500, 'Could not save registration.');
}
