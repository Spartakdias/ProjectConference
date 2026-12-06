<?php
require_once 'includes/functions.php';
require_admin();

$id = request_int('id');
$event = $id ? find_conference($id) : null;

if ($id && !$event) {
    http_response_code(404);
    exit('Conference not found.');
}

$pdo = db();
$page_title = $id ? 'Edit conference' : 'Create conference';
$error = '';

// Получение категорий и площадок
$categories = $pdo->query("
    SELECT id, name
    FROM categories
    ORDER BY name
")->fetchAll();

$venues = $pdo->query("
    SELECT id, name, city
    FROM venues
    ORDER BY name
")->fetchAll();

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categoryId = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
    $venueId = filter_var($_POST['venue_id'] ?? null, FILTER_VALIDATE_INT);
    $capacity = filter_var($_POST['capacity'] ?? null, FILTER_VALIDATE_INT);
    $startsAt = trim($_POST['starts_at'] ?? '');
    $status = $_POST['status'] ?? 'published';

    $date = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $startsAt);

    // Валидация данных
    if (mb_strlen($title) < 3 || mb_strlen($title) > 160) {
        $error = 'Title must be 3–160 characters.';
    } elseif (mb_strlen($description) < 10 || mb_strlen($description) > 5000) {
        $error = 'Description must be 10–5000 characters.';
    } elseif (!$categoryId || !$venueId) {
        $error = 'Choose a valid category and venue.';
    } elseif (!$capacity || $capacity < 1 || $capacity > 100000) {
        $error = 'Capacity must be between 1 and 100000.';
    } elseif (!$date || $date->format('Y-m-d\TH:i') !== $startsAt) {
        $error = 'Invalid date and time.';
    } elseif (!in_array($status, ['published', 'cancelled'], true)) {
        $error = 'Invalid status.';
    }

    // Работа с базой данных
    if (!$error) {
        try {
            // Проверка категории
            $categoryStatement = $pdo->prepare("
                SELECT COUNT(*)
                FROM categories
                WHERE id = ?
            ");
            $categoryStatement->execute([$categoryId]);

            // Проверка площадки
            $venueStatement = $pdo->prepare("
                SELECT COUNT(*)
                FROM venues
                WHERE id = ?
            ");
            $venueStatement->execute([$venueId]);

            if (!$categoryStatement->fetchColumn() || !$venueStatement->fetchColumn()) {
                $error = 'Category or venue not found.';
            }

            // Проверка количества занятых мест
            if (!$error && $id) {
                $statement = $pdo->prepare("
                    SELECT COUNT(*)
                    FROM registrations
                    WHERE conference_id = ? AND status = 'active'
                ");
                $statement->execute([$id]);

                $activeRegistrations = (int) $statement->fetchColumn();

                if ($capacity < $activeRegistrations) {
                    $error = 'Capacity cannot be smaller than active registrations.';
                }
            }

            // Сохранение конференции
            if (!$error) {
                $data = [
                    $title,
                    $description,
                    $categoryId,
                    $venueId,
                    $date->format('Y-m-d H:i:s'),
                    $capacity,
                    $status
                ];

                if ($id) {
                    // Редактирование конференции
                    $statement = $pdo->prepare("
                        UPDATE conferences
                        SET title = ?,
                            description = ?,
                            category_id = ?,
                            venue_id = ?,
                            starts_at = ?,
                            capacity = ?,
                            status = ?
                        WHERE id = ?
                    ");

                    $data[] = $id;
                    $statement->execute($data);
                    flash('Conference updated.');
                } else {
                    // Создание конференции
                    $statement = $pdo->prepare("
                        INSERT INTO conferences (
                            title, description, category_id,
                            venue_id, starts_at, capacity, status
                        )
                        VALUES (?, ?, ?, ?, ?, ?, ?)
                    ");

                    $statement->execute($data);
                    flash('Conference created.');
                }

                redirect('admin.php');
            }
        } catch (PDOException $exception) {
            error_log($exception->getMessage());
            $error = 'Could not save conference.';
        }
    }
}

// Получение значения поля формы
function field(string $name, ?array $event): string
{
    return e((string) ($_POST[$name] ?? ($event[$name] ?? '')));
}

$selectedCategory = $_POST['category_id'] ?? ($event['category_id'] ?? '');
$selectedVenue = $_POST['venue_id'] ?? ($event['venue_id'] ?? '');
$selectedStatus = $_POST['status'] ?? ($event['status'] ?? 'published');

$dateValue = $event
    ? date('Y-m-d\TH:i', strtotime($event['starts_at']))
    : '';

$dateValue = $_POST['starts_at'] ?? $dateValue;

require 'includes/header.php';
?>

<h1><?= e($page_title) ?></h1>

<p>
    <a href="admin.php">← Back to admin</a>
</p>

<form class="panel" method="post" data-validate>
    <?php if ($error): ?>
        <p class="error" role="alert"><?= e($error) ?></p>
    <?php endif; ?>

    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">

    <label>
        Title
        <input name="title" minlength="3" maxlength="160"
               value="<?= field('title', $event) ?>" required>
    </label>

    <label>
        Description
        <textarea name="description" minlength="10" maxlength="5000"
                  required><?= field('description', $event) ?></textarea>
    </label>

    <label>
        Category
        <select name="category_id" required>
            <option value="">Select category</option>

            <?php foreach ($categories as $category): ?>
                <?php $selected = (string) $selectedCategory === (string) $category['id']; ?>

                <option value="<?= (int) $category['id'] ?>"
                        <?= $selected ? 'selected' : '' ?>>
                    <?= e($category['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Venue
        <select name="venue_id" required>
            <option value="">Select venue</option>

            <?php foreach ($venues as $venue): ?>
                <?php $selected = (string) $selectedVenue === (string) $venue['id']; ?>

                <option value="<?= (int) $venue['id'] ?>"
                        <?= $selected ? 'selected' : '' ?>>
                    <?= e($venue['name'] . ' — ' . $venue['city']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>
        Date and time
        <input type="datetime-local" name="starts_at"
               value="<?= e($dateValue) ?>" required>
    </label>

    <label>
        Capacity
        <input type="number" name="capacity" min="1" max="100000"
               value="<?= field('capacity', $event) ?>" required>
    </label>

    <label>
        Status
        <select name="status">
            <option value="published"
                    <?= $selectedStatus === 'published' ? 'selected' : '' ?>>
                Published
            </option>

            <option value="cancelled"
                    <?= $selectedStatus === 'cancelled' ? 'selected' : '' ?>>
                Cancelled
            </option>
        </select>
    </label>

    <button type="submit" class="btn">
        <?= $id ? 'Save changes' : 'Create conference' ?>
    </button>
</form>

<?php require 'includes/footer.php'; ?>
