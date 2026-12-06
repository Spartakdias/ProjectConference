<?php
require_once 'includes/functions.php';
$page_title = 'Conference schedule';
$items = db()->query("SELECT s.title AS session_title,s.starts_at,c.id AS conference_id,c.title AS conference_title,v.city
        FROM sessions s
        JOIN conferences c ON c.id=s.conference_id
        JOIN venues v ON v.id=c.venue_id
        WHERE c.status='published'
        ORDER BY s.starts_at")->fetchAll();
require 'includes/header.php';
?>
<h1>Conference schedule</h1>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Date / time</th>
                <th>Session</th>
                <th>Conference</th>
                <th>City</th>
            </tr>
        </thead>
        <tbody>
            <?php
 foreach ($items as $item):
            ?>
            <tr>
                <td><?= e(date('d M Y H:i', strtotime($item['starts_at']))) ?>
                </td>
                <td><?= e($item['session_title']) ?>
                </td>
                <td>
                <a href="details.php?id=<?= (int)$item['conference_id'] ?>"><?= e($item['conference_title']) ?>
                </a>
                </td>
                <td><?= e($item['city']) ?>
                </td>
            </tr>
            <?php
 endforeach;
            ?>
        </tbody>
    </table>
</div>
<?php
require 'includes/footer.php';
?>
