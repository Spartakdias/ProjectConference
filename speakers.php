<?php
require_once 'includes/functions.php';
$page_title = 'Speakers';
$items = db()->query('SELECT s.id,s.full_name,s.bio,COUNT(cs.conference_id) AS conferences
        FROM speakers s
        LEFT
        JOIN conference_speakers cs ON cs.speaker_id=s.id
        GROUP BY s.id,s.full_name,s.bio
        ORDER BY s.full_name')->fetchAll();
require 'includes/header.php';
?>
<h1>Our speakers</h1>
<div class="cards">
    <?php
 foreach ($items as $item):
    ?>
    <article class="card">
        <h2><?= e($item['full_name']) ?>
        </h2>
        <p><?= e($item['bio']) ?>
        </p>
        <p class="muted">Conferences: <?= (int)$item['conferences'] ?>
        </p>
    </article>
    <?php
 endforeach;
    ?>
</div>
<?php
require 'includes/footer.php';
?>
