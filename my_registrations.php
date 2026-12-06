<?php
require_once 'includes/functions.php';
require_login();
$page_title = 'My tickets';
$q = db()->prepare('SELECT r.status,r.created_at,c.id,c.title,c.starts_at,v.city
        FROM registrations r
        JOIN conferences c ON c.id=r.conference_id
        JOIN venues v ON v.id=c.venue_id
        WHERE r.user_id=?
        ORDER BY c.starts_at DESC');
$q->execute([user()['id']]);
$items = $q->fetchAll();
require 'includes/header.php';
?>
<h1>My conference registrations</h1>
<div class="cards">
    <?php
 foreach ($items as $item):
    ?>
    <article class="card">
        <span class="tag"><?= e($item['status']) ?>
        </span>
        <h3><?= e($item['title']) ?>
        </h3>
        <p class="muted"><?= e($item['city']) ?> · <?= e(date('d M Y', strtotime($item['starts_at']))) ?>
        </p>
        <a class="btn" href="details.php?id=<?= (int)$item['id'] ?>">View details</a>
    </article>
    <?php
 endforeach;
    ?>
    <?php
 if (!$items):
    ?>
    <p>No registrations yet. <a href="conferences.php">Browse conferences</a>
    </p>
    <?php
 endif;
    ?>
</div>
<?php
require 'includes/footer.php';
?>
