<?php
require_once 'includes/functions.php';
require_login();
$page_title = 'My profile';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $first = trim($_POST['first'] ?? '');
    $last = trim($_POST['last'] ?? '');
    if (mb_strlen($first) < 2 || mb_strlen($first) > 70 || mb_strlen($last) < 2 || mb_strlen($last) > 70) {
        $error = 'Names must be 2–70 characters.';
    } else {
        $q = db()->prepare('UPDATE users
        SET first_name=?,last_name=?
        WHERE id=?');
        $q->execute([$first, $last, user()['id']]);
        $_SESSION['user']['first_name'] = $first;
        $_SESSION['user']['last_name'] = $last;
        flash('Profile updated.');
        redirect('profile.php');
    }
}
$q = db()->prepare("SELECT COUNT(*)
        FROM registrations
        WHERE user_id=? AND status='active'");
$q->execute([user()['id']]);
$ticketCount = $q->fetchColumn();
require 'includes/header.php';
?>
<h1>My profile</h1>
<div class="grid-2">
    <div class="card">
        <h2><?= e(user()['first_name'].' '.user()['last_name']) ?>
        </h2>
        <p>Email: <?= e(user()['email']) ?>
        </p>
        <p>Role: <?= e(user()['role']) ?>
        </p>
        <p>Active registrations: <strong><?= (int)$ticketCount ?>
        </strong>
        </p>
        <a class="btn" href="my_registrations.php">My tickets</a>
    </div>
    <form class="card" method="post" data-validate>
        <h2>Edit profile</h2>
        <?php
 if ($error):
        ?>
        <p class="error"><?= e($error) ?>
        </p>
        <?php
 endif;
        ?>
        <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
        <label>First name<input name="first" required minlength="2" maxlength="70" value="<?= e(user()['first_name']) ?>">
        </label>
        <label>Last name<input name="last" required minlength="2" maxlength="70" value="<?= e(user()['last_name']) ?>">
        </label>
        <button class="btn">Save changes</button>
    </form>
</div>
<?php
require 'includes/footer.php';
?>
