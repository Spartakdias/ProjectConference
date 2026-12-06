<?php
require_once 'includes/functions.php';
if (logged_in()) {
    redirect('profile.php');
}
$page_title = 'Login';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !is_string($password)) {
        $error = 'Invalid email or password.';
    } else {
        $q = db()->prepare('SELECT id,first_name,last_name,email,password_hash,role
        FROM users
        WHERE email=?');
        $q->execute([strtolower($email)]);
        $account = $q->fetch();
        if (!$account || !password_verify($password, $account['password_hash'])) {
            $error = 'Invalid email or password.';
        } else {
            session_regenerate_id(true);
            unset($account['password_hash']);
            $_SESSION['user'] = $account;
            flash('Welcome back, '.$account['first_name'].'!');
            redirect('profile.php');
        }
    }
}
require 'includes/header.php';
?>
<form class="panel" method="post">
    <h1>Welcome back</h1>
    <?php
 if ($error):
    ?>
    <p class="error" role="alert"><?= e($error) ?>
    </p>
    <?php
 endif;
    ?>
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
    <label>Email<input type="email" name="email" required autocomplete="email">
    </label>
    <label>Password<input type="password" name="password" required autocomplete="current-password">
    </label>
    <button class="btn">Login</button>
    <p>New here? <a href="register.php">Create account</a>
    </p>
</form>
<?php
require 'includes/footer.php';
?>
