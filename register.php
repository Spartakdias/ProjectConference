<?php
require_once 'includes/functions.php';

// Авторизованный пользователь не должен регистрироваться повторно.
if (logged_in()) {
    redirect('profile.php');
}

$page_title = 'Register';
$error = '';

// Обрабатываем отправленную форму.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    // Получаем данные формы.
    $first = trim($_POST['first'] ?? '');
    $last = trim($_POST['last'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Проверяем введённые данные.
    if (
        mb_strlen($first) < 2 ||
        mb_strlen($first) > 70 ||
        mb_strlen($last) < 2 ||
        mb_strlen($last) > 70
    ) {
        $error = 'Names must be 2–70 characters.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
        $error = 'Enter a valid email.';
    } elseif (strlen($password) < 8 || strlen($password) > 72) {
        $error = 'Password must be 8–72 characters.';
    } elseif ($password !== ($_POST['confirm'] ?? '')) {
        $error = 'Passwords do not match.';
    } else {
        try {
            // Хешируем пароль и сохраняем пользователя.
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $sql = 'INSERT INTO users (first_name, last_name, email, password_hash)
                    VALUES (?, ?, ?, ?)';

            $statement = db()->prepare($sql);
            $statement->execute([
                $first,
                $last,
                strtolower($email),
                $passwordHash
            ]);

            flash('Account created. Please log in.');
            redirect('login.php');
        } catch (PDOException $ex) {
            if ($ex->getCode() === '23000') {
                $error = 'This email is already registered.';
            } else {
                error_log($ex->getMessage());
                $error = 'Database error. Please try again.';
            }
        }
    }
}
require 'includes/header.php';
?>
<form class="panel" method="post" data-validate>
    <h1>Create account</h1>
    <?php
 if ($error):
    ?>
    <p class="error" role="alert"><?= e($error) ?>
    </p>
    <?php
 endif;
    ?>
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
    <label>First name<input name="first" value="<?= e($_POST['first'] ?? '') ?>" minlength="2" maxlength="70" required>
    </label>
    <label>Last name<input name="last" value="<?= e($_POST['last'] ?? '') ?>" minlength="2" maxlength="70" required>
    </label>
    <label>Email<input type="email" name="email" value="<?= e($_POST['email'] ?? '') ?>" maxlength="190" required>
    </label>
    <label>Password<input type="password" name="password" minlength="8" maxlength="72" required>
    </label>
    <label>Confirm password<input type="password" name="confirm" minlength="8" maxlength="72" required>
    </label>
    <p class="hint">Use at least 8 characters. This project stores password hashes, not passwords.</p>
    <button class="btn">Register</button>
    <p>Already registered? <a href="login.php">Login</a>
    </p>
</form>
<?php
require 'includes/footer.php';
?>
