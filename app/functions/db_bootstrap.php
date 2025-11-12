<?php
$init = dirname(__DIR__, 2) . '/init_db.php';
if (!file_exists($init)) {
  http_response_code(500);
  die('init_db.php introuvable.');
}
require_once $init;
if (!function_exists('e')) {
  function e($s)
  {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
  }
}
if (!function_exists('format_date')) {
  function format_date($sqlDate)
  {
    if (!$sqlDate) return '';
    $t = strtotime($sqlDate);
    if ($t === false) return e($sqlDate);
    return date('d/m/Y', $t);
  }
}
