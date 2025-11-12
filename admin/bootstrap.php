<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
  session_start();
}
define('PROJECT_ROOT', dirname(__DIR__));
define('PUBLIC_DIR', PROJECT_ROOT . '/public');
define('UPLOAD_DIR_IMAGES', PUBLIC_DIR . '/uploads/images');
define('UPLOAD_DIR_VIDEOS', PUBLIC_DIR . '/uploads/videos');
if (!is_dir(UPLOAD_DIR_IMAGES)) {
  @mkdir(UPLOAD_DIR_IMAGES, 0777, true);
}
if (!is_dir(UPLOAD_DIR_VIDEOS)) {
  @mkdir(UPLOAD_DIR_VIDEOS, 0777, true);
}

$initPathCandidates = [
  PROJECT_ROOT . '/init_db.php',
  PROJECT_ROOT . '/app/init_db.php'
];
$initLoaded = false;
foreach ($initPathCandidates as $path) {
  if (file_exists($path)) {
    require_once $path;
    $initLoaded = true;
    break;
  }
}
if (!$initLoaded) {
  http_response_code(500);
  die('init_db.php introuvable à la racine ou dans /app.');
}

if (!isset($pdo)) {
  http_response_code(500);
  die('La connexion PDO $pdo n\'est pas accessible.');
}

if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(32));
}
function csrf_field()
{
  echo '<input type="hidden" name="csrf" value="' . htmlspecialchars($_SESSION['csrf']) . '">';
}
function csrf_check()
{
  if (($_POST['csrf'] ?? '') !== ($_SESSION['csrf'] ?? null)) {
    http_response_code(400);
    die('Jeton CSRF invalide.');
  }
}
function require_login()
{
  if (!isset($_SESSION['user'])) {
    header('Location: ?entity=login');
    exit;
  }
}
