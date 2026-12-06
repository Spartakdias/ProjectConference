<?php
require_once 'includes/functions.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}
check_csrf();
$id = filter_var($_POST['conference_id'] ?? null, FILTER_VALIDATE_INT);
$rating = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT);
$comment = trim($_POST['comment'] ?? '');
if (!$id || !find_conference($id) || !$rating || $rating < 1 || $rating > 5 || mb_strlen($comment) < 3 || mb_strlen($comment) > 500) {
    http_response_code(422);
    exit('Invalid review.');
}
$q = db()->prepare('INSERT INTO feedback(user_id,conference_id,rating,comment)
        VALUES(?,?,?,?)
        ON DUPLICATE KEY UPDATE rating=VALUES(rating), comment=VALUES(comment),created_at=CURRENT_TIMESTAMP');
$q->execute([user()['id'], $id, $rating, $comment]);
flash('Review saved.');
redirect('details.php?id='.$id);
