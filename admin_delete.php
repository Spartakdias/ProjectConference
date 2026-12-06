<?php
require_once 'includes/functions.php';
require_admin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('POST required.');
}
check_csrf();
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if (!$id || $id < 1) {
    http_response_code(422);
    exit('Invalid conference ID.');
}
try {
    $q = db()->prepare('DELETE
        FROM conferences
        WHERE id=?');
    $q->execute([$id]);
    flash($q->rowCount()?'Conference deleted.':'Conference not found.');
    redirect('admin.php');
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    exit('Could not delete conference.');
}
