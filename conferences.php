<?php
require_once 'includes/functions.php';
$page_title = 'Conferences';
$categories = db()->query('SELECT id,name
        FROM categories
        ORDER BY name')->fetchAll();
require 'includes/header.php';
?>
<h1>Explore conferences</h1>
<p class="muted">Find your next event by topic, location or date.</p>
<form class="controls" id="conference-filters" role="search">
    <label>Search<input type="search" name="q" placeholder="e.g. AI or web" maxlength="100">
    </label>
    <label>Category<select name="category">
        <option value="">All categories</option>
        <?php
 foreach ($categories as $category):
        ?>
        <option value="<?= (int)$category['id'] ?>"><?= e($category['name']) ?>
        </option>
        <?php
 endforeach;
        ?>
    </select>
</label>
<label>City<input name="city" placeholder="Any city" maxlength="100">
</label>
<label>Sort<select name="sort">
    <option value="date">Date: earliest</option>
    <option value="latest">Date: latest</option>
    <option value="title">Title: A–Z</option>
</select>
</label>
</form>
<p id="results-status" role="status" aria-live="polite">Loading conferences...</p>
<div id="conference-results" class="cards">
</div>
<div class="pagination" id="pages">
</div>
<?php
require 'includes/footer.php';
?>
