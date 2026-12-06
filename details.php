<?php
require_once 'includes/functions.php';
$id = request_int('id');
$event = $id > 0 ? find_conference($id) : null;
if (!$event) {
    http_response_code(404);
    $page_title = 'Not found';
    require 'includes/header.php';
    echo '<h1>Conference not found</h1>
<a href="conferences.php">Back to conferences</a>';
    require 'includes/footer.php';
    exit;
}
$page_title = $event['title'];
$q = db()->prepare('SELECT s.full_name
        FROM speakers s
        JOIN conference_speakers cs ON cs.speaker_id=s.id
        WHERE cs.conference_id=?');
$q->execute([$id]);
$speakers = $q->fetchAll();
$q = db()->prepare('SELECT title,starts_at
        FROM sessions
        WHERE conference_id=?
        ORDER BY starts_at');
$q->execute([$id]);
$sessions = $q->fetchAll();
$q = db()->prepare('SELECT ROUND(AVG(rating),1) AS average_rating,COUNT(*) AS review_count
        FROM feedback
        WHERE conference_id=?');
$q->execute([$id]);
$rating = $q->fetch();
$q = db()->prepare('SELECT f.rating,f.comment,u.first_name
        FROM feedback f
        JOIN users u ON u.id=f.user_id
        WHERE f.conference_id=?
        ORDER BY f.created_at DESC
        LIMIT 10');
$q->execute([$id]);
$reviews = $q->fetchAll();
$hasRegistration = false;
if (logged_in()) {
    $q = db()->prepare("SELECT 1
        FROM registrations
        WHERE conference_id=? AND user_id=? AND status='active'");
    $q->execute([$id, user()['id']]);
    $hasRegistration = (bool)$q->fetchColumn();
}
require 'includes/header.php';
?>
<section class="card detail">
    <span class="tag"><?= e($event['category']) ?>
    </span>
    <h1><?= e($event['title']) ?>
    </h1>
    <p><?= nl2br(e($event['description'])) ?>
    </p>
    <h2>Conference information</h2>
    <p>📍 <?= e($event['venue']) ?>, <?= e($event['city']) ?> — <?= e($event['address']) ?>
    </p>
    <p>📅 <?= e(date('d F Y, H:i', strtotime($event['starts_at']))) ?>
    </p>
    <p>Available seats: <strong id="seats"><?= capacity_left($id) ?>
    </strong> / <?= (int)$event['capacity'] ?>
    </p>
    <p>Speaker(s): <?= e(implode(', ', array_column($speakers, 'full_name')) ?: 'To be announced') ?>
    </p>
    <div class="schedule">
        <h2>Conference program</h2>
        <?php
 foreach ($sessions as $session):
        ?>
        <p><?= e(date('H:i', strtotime($session['starts_at']))) ?> — <?= e($session['title']) ?>
        </p>
        <?php
 endforeach;
        ?>
        <?php
 if (!$sessions):
        ?>
        <p>Program will be announced.</p>
        <?php
 endif;
        ?>
    </div>
    <?php
 if (logged_in()):
    ?>
    <div id="registration-action" data-id="<?= $id ?>" data-registered="<?= $hasRegistration?'1':'0' ?>" data-available="<?= capacity_left($id) ?>" data-csrf="<?= e(csrf()) ?>">
        <button id="registration-button" class="btn" <?= (!$hasRegistration && (capacity_left($id) <= 0 || $event['status'] !== 'published' || strtotime($event['starts_at']) <= time()))?'disabled':'' ?>><?= $hasRegistration?'Cancel registration':'Join conference' ?>
        </button>
        <p id="registration-message" role="status" aria-live="polite">
        </p>
    </div>
    <?php
 else:
    ?>
    <p>
    <a class="btn" href="login.php">Login to join</a>
    </p>
    <?php
 endif;
    ?>
</section>
<h2>Reviews</h2>
<p class="muted"><?= (int)$rating['review_count'] ?> reviews · Average rating: <?= $rating['average_rating'] === null?'No ratings yet':e((string)$rating['average_rating']).'/5' ?>
</p>
<div class="cards">
    <?php
 foreach ($reviews as $review):
    ?>
    <article class="card">
        <strong><?= e($review['first_name']) ?> · <?= (int)$review['rating'] ?>/5</strong>
        <p><?= e($review['comment']) ?>
        </p>
    </article>
    <?php
 endforeach;
    ?>
</div>
<?php
if (logged_in()):
?>
<form class="panel" action="feedback.php" method="post" data-validate>
    <h2>Leave a review</h2>
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
    <input type="hidden" name="conference_id" value="<?= $id ?>">
    <label>Rating<select name="rating" required>
        <option value="">Select rating</option>
        <?php
 for ($i = 1;$i <= 5;$i++):
        ?>
        <option value="<?= $i ?>"><?= $i ?>/5</option>
        <?php
 endfor;
        ?>
    </select>
</label>
<label>Your comment<textarea name="comment" required minlength="3" maxlength="500">
    </textarea>
</label>
<button class="btn">Save review</button>
</form>
<?php
endif;
?>
<?php
require 'includes/footer.php';
?>
