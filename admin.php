<?php
require_once 'includes/functions.php';

require_admin();

$page_title = 'Admin dashboard';

// Получение конференций и количества участников
$events = db()->query("
    SELECT
        c.id,
        c.title,
        c.starts_at,
        c.capacity,
        c.status,
        k.name AS category,
        v.city,
        COUNT(r.id) AS attendees
    FROM conferences c
    JOIN categories k ON k.id = c.category_id
    JOIN venues v ON v.id = c.venue_id
    LEFT JOIN registrations r
        ON r.conference_id = c.id AND r.status = 'active'
    GROUP BY c.id, c.title, c.starts_at, c.capacity,
             c.status, k.name, v.city
    ORDER BY c.starts_at DESC
")->fetchAll();

require 'includes/header.php';
?>

<h1>Admin dashboard</h1>

<p class="muted">
    Manage your events, monitor registrations and keep your schedule up to date.
</p>

<a class="btn" href="admin_conference.php">+ Create conference</a>
<a class="btn secondary" href="reports.php">View analytics</a>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Category</th>
                <th>Date</th>
                <th>Seats taken</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($events as $event): ?>
                <tr>
                    <td>
                        <a href="details.php?id=<?= (int) $event['id'] ?>">
                            <?= e($event['title']) ?>
                        </a>
                    </td>

                    <td><?= e($event['category']) ?></td>

                    <td><?= e(date('d M Y', strtotime($event['starts_at']))) ?></td>

                    <td>
                        <?= (int) $event['attendees'] ?> / <?= (int) $event['capacity'] ?>
                    </td>

                    <td><?= e($event['status']) ?></td>

                    <td>
                        <a class="btn small secondary"
                           href="admin_conference.php?id=<?= (int) $event['id'] ?>">
                            Edit
                        </a>

                        <form method="post" action="admin_delete.php"
                              style="display:inline"
                              data-confirm="Delete this conference and its sessions/registrations? This cannot be undone.">

                            <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                            <input type="hidden" name="id" value="<?= (int) $event['id'] ?>">

                            <button type="submit" class="btn small danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require 'includes/footer.php'; ?>
