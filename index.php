<?php
require_once 'includes/functions.php';
$page_title = 'Home';
$events = db()->query("SELECT c.id,c.title,c.starts_at,v.city,k.name AS category
        FROM conferences c
        JOIN venues v ON v.id=c.venue_id
        JOIN categories k ON k.id=c.category_id
        WHERE c.status='published' AND c.starts_at>=NOW()
        ORDER BY c.starts_at
        LIMIT 3")->fetchAll();
require 'includes/header.php';
?>
<section class="hero">
    <span class="eyebrow">THE NEXT BIG IDEA STARTS HERE</span>
    <h1>Meet the minds shaping tomorrow.</h1>
    <p>Discover conferences across Kazakhstan. Find your people, exchange ideas and make meaningful connections.</p>
    <a class="btn" href="conferences.php">Explore conferences →</a>
</section>
<div class="section-heading">
    <div><span class="section-label">WHAT’S NEXT</span><h2>Upcoming conferences</h2></div>
    <a href="conferences.php">View all events →</a>
</div>
<div class="cards">
    <?php
 foreach ($events as $event):
    ?>
    <article class="card event-card">
        <div class="event-art <?= e(strtolower($event['category'])) ?>"><?= e($event['category']) ?> / CONFHUB</div>
        <span class="tag"><?= e($event['category']) ?>
        </span>
        <h3><?= e($event['title']) ?>
        </h3>
        <p class="muted">📍 <?= e($event['city']) ?> · 📅 <?= e(date('d M Y', strtotime($event['starts_at']))) ?>
        </p>
        <a class="btn" href="details.php?id=<?= (int)$event['id'] ?>">View details</a>
    </article>
    <?php
 endforeach;
    ?>
    <?php
 if (!$events):
    ?>
    <p>No upcoming conferences yet.</p>
    <?php
 endif;
    ?>
</div>
<?php
require 'includes/footer.php';
?>
