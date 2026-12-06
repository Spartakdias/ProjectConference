<?php
$page_title = $page_title ?? 'ConfHub';
$notice = take_flash();
$currentPage = basename($_SERVER['SCRIPT_NAME']);

// Подсвечиваем текущий раздел навигации.
function navigationLink($url, $label, $currentPage)
{
    $active = $url === $currentPage ? ' class="active" aria-current="page"' : '';
    echo '<a href="' . e($url) . '"' . $active . '>' . e($label) . '</a>';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?> | ConfHub</title>
    <link rel="stylesheet" href="css/style.css">
    <script defer src="js/app.js"></script>
</head>
<body>
<header class="site-header">
    <a class="logo" href="index.php">confhub<span>.</span></a>
    <nav aria-label="Main navigation">
        <?php navigationLink('index.php', 'Home', $currentPage); ?>
        <?php navigationLink('conferences.php', 'Explore', $currentPage); ?>
        <?php navigationLink('speakers.php', 'Speakers', $currentPage); ?>
        <?php navigationLink('schedule.php', 'Schedule', $currentPage); ?>
    </nav>
    <nav class="account-nav" aria-label="Account navigation">
        <?php if (logged_in()): ?>
            <?php navigationLink('my_registrations.php', 'My tickets', $currentPage); ?>
            <?php navigationLink('profile.php', 'Profile', $currentPage); ?>
            <?php if (admin()): ?>
                <?php navigationLink('admin.php', 'Manage', $currentPage); ?>
                <?php navigationLink('reports.php', 'Analytics', $currentPage); ?>
            <?php endif; ?>
            <form action="logout.php" method="post" class="inline-form">
                <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
                <button class="link-button">Log out</button>
            </form>
        <?php else: ?>
            <?php navigationLink('login.php', 'Log in', $currentPage); ?>
            <a href="register.php">Get started</a>
        <?php endif; ?>
    </nav>
</header>
<main>
    <?php if ($notice): ?>
        <p class="notice" role="status"><?= e($notice) ?></p>
    <?php endif; ?>
