<?php
require_once __DIR__.'/../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');
try {
    $search = trim((string)($_GET['q'] ?? ''));
    $city = trim((string)($_GET['city'] ?? ''));
    $category = filter_var($_GET['category'] ?? 0, FILTER_VALIDATE_INT)?:0;
    $page = max(1, min(10000, filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT)?:1));
    $sort = $_GET['sort'] ?? 'date';
    $order = match($sort) {
        'title' => 'c.title ASC', 'latest' => 'c.starts_at DESC', default => 'c.starts_at ASC'
    }
    ;
    $where = "c.status = 'published' AND c.starts_at >= NOW()";
    $params = [];
    if ($search !== '') {
        $where .= ' AND (c.title LIKE :search OR c.description LIKE :description)';
        $params['search'] = '%'.mb_substr($search, 0, 100).'%';
        $params['description'] = $params['search'];
    }
    if ($city !== '') {
        $where .= ' AND v.city LIKE :city';
        $params['city'] = '%'.mb_substr($city, 0, 100).'%';
    }
    if ($category > 0) {
        $where .= ' AND c.category_id = :category';
        $params['category'] = $category;
    }
    $base = ' FROM conferences c JOIN categories k ON k.id=c.category_id JOIN venues v ON v.id=c.venue_id WHERE '.$where;
    $count = db()->prepare('SELECT COUNT(*)'.$base);
    $count->execute($params);
    $total = (int)$count->fetchColumn();
    $perPage = 6;
    $pages = max(1, (int)ceil($total / $perPage));
    $page = min($page, $pages);
    $stmt = db()->prepare('SELECT c.id,c.title,c.starts_at,k.name AS category,v.city'.$base.'
        ORDER BY '.$order.'
        LIMIT :limit OFFSET :offset');
    foreach ($params as $key => $value) {
        $stmt->bindValue(':'.$key, $value, $key === 'category'?PDO::PARAM_INT:PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', ($page-1)*$perPage, PDO::PARAM_INT);
    $stmt->execute();
    echo json_encode(['items' => $stmt->fetchAll(), 'total' => $total, 'page' => $page, 'pages' => $pages], JSON_THROW_ON_ERROR);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'Unable to load conferences.']);
}
