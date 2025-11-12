<?php
require_once __DIR__ . '/bootstrap.php';
$entity = $_GET['entity'] ?? null;
if (!$entity) {
  $entity = isset($_SESSION['user']) ? 'dashboard' : 'login';
}
switch ($entity) {
  case 'login':
    require __DIR__ . '/login.php';
    break;
  case 'logout':
    require __DIR__ . '/logout.php';
    break;
  case 'dashboard':
    require __DIR__ . '/dashboard.php';
    break;
  case 'password':
    require __DIR__ . '/password.php';
    break;
  case 'crud':
    require __DIR__ . '/crud.php';
    break;
  default:
    http_response_code(404);
    echo '404';
}
