
<?php

require_once 'includes/functions.php';

// Проверяем права администратора
require_admin();

$page_title = 'Analytics';


// 1. Количество конференций и регистраций по категориям

$categoriesSql = "
    SELECT
        k.name,
        COUNT(DISTINCT c.id) AS event_count,
        COUNT(r.id) AS registrations
    FROM categories k
    JOIN conferences c
        ON c.category_id = k.id
    LEFT JOIN registrations r
        ON r.conference_id = c.id
        AND r.status = 'active'
    GROUP BY k.id, k.name
    HAVING COUNT(DISTINCT c.id) >= 1
    ORDER BY registrations DESC
";

$categories = db()->query($categoriesSql)->fetchAll();


// 2. Количество конференций и мест по городам

$citiesSql = "
    SELECT
        v.city,
        COUNT(c.id) AS event_count,
        SUM(c.capacity) AS total_seats,
        COALESCE(SUM(reg.attendees), 0) AS registrations
    FROM venues v
    JOIN conferences c
        ON c.venue_id = v.id
    LEFT JOIN (
        SELECT
            conference_id,
            COUNT(*) AS attendees
        FROM registrations
        WHERE status = 'active'
        GROUP BY conference_id
    ) reg
        ON reg.conference_id = c.id
    GROUP BY v.city
    ORDER BY registrations DESC
";

$cities = db()->query($citiesSql)->fetchAll();


// 3. Статистика конференций и оценок по месяцам

$monthsSql = "
    SELECT
        DATE_FORMAT(c.starts_at, '%Y-%m') AS event_month,
        COUNT(DISTINCT c.id) AS event_count,
        ROUND(AVG(f.rating), 2) AS avg_rating,
        MAX(f.rating) AS highest_rating
    FROM conferences c
    LEFT JOIN feedback f
        ON f.conference_id = c.id
    GROUP BY DATE_FORMAT(c.starts_at, '%Y-%m')
    ORDER BY event_month
";

$months = db()->query($monthsSql)->fetchAll();


// 4. Пять самых популярных конференций

$popularSql = "
    SELECT
        c.title,
        c.capacity,
        COUNT(r.id) AS attendees
    FROM conferences c
    LEFT JOIN registrations r
        ON r.conference_id = c.id
        AND r.status = 'active'
    GROUP BY c.id, c.title, c.capacity
    ORDER BY attendees DESC, c.title
    LIMIT 5
";

$popular = db()->query($popularSql)->fetchAll();


// Подключаем общую навигацию

require 'includes/header.php';

?>

<h1>Event analytics</h1>

<p class="muted">
    Track attendance, event performance and participant feedback.
</p>


<!-- Статистика по категориям -->

<h2>1. Registrations by category</h2>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Category</th>
                <th>Conferences</th>
                <th>Active registrations</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($categories as $row): ?>

                <tr>
                    <td><?= e($row['name']) ?></td>
                    <td><?= (int) $row['event_count'] ?></td>
                    <td><?= (int) $row['registrations'] ?></td>
                </tr>

            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<!-- Статистика по городам -->

<h2>2. Attendance and available capacity by city</h2>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>City</th>
                <th>Conferences</th>
                <th>Total capacity</th>
                <th>Registered</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($cities as $row): ?>

                <tr>
                    <td><?= e($row['city']) ?></td>
                    <td><?= (int) $row['event_count'] ?></td>
                    <td><?= (int) $row['total_seats'] ?></td>
                    <td><?= (int) $row['registrations'] ?></td>
                </tr>

            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<!-- Статистика по месяцам -->

<h2>3. Monthly statistics and review ratings</h2>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th>Events</th>
                <th>Average rating</th>
                <th>Highest rating</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($months as $row): ?>

                <tr>
                    <td><?= e($row['event_month']) ?></td>

                    <td><?= (int) $row['event_count'] ?></td>

                    <td>
                        <?php if ($row['avg_rating'] === null): ?>
                            —
                        <?php else: ?>
                            <?= e((string) $row['avg_rating']) ?>
                        <?php endif; ?>
                    </td>

                    <td>
                        <?php if ($row['highest_rating'] === null): ?>
                            —
                        <?php else: ?>
                            <?= (int) $row['highest_rating'] ?>
                        <?php endif; ?>
                    </td>
                </tr>

            <?php endforeach; ?>
        </tbody>
    </table>
</div>


<!-- Популярные конференции -->

<h2>4. Top 5 conferences</h2>

<div class="cards">

    <?php foreach ($popular as $row): ?>

        <article class="card">
            <h3><?= e($row['title']) ?></h3>

            <p>
                <?= (int) $row['attendees'] ?>
                /
                <?= (int) $row['capacity'] ?>
                seats booked
            </p>
        </article>

    <?php endforeach; ?>

</div>


<?php require 'includes/footer.php'; ?>
