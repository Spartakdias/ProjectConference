<?php
require_once 'includes/functions.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed');
}
check_csrf();
$_SESSION = [];
session_regenerate_id(true);
session_destroy();
redirect('index.php');
