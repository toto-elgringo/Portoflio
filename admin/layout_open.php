<?php
if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
  session_start();
}
require_once __DIR__ . '/bootstrap.php';
$authUser = $_SESSION['user'] ?? null;
$entities = require __DIR__ . '/entities.php';
$current = $_GET['entity'] ?? 'dashboard';
function e($s)
{
  return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="fr">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Backoffice Portfolio</title>
  <link rel="icon" href="data:,">
  <style>
    <?php include __DIR__ . '/static.css'; ?>
  </style>
</head>

<body>
  <div class="layout">
    <aside>
      <div class="brand">⚙️ Backoffice</div>
      <nav>
        <a href="?entity=dashboard" class="<?= ($current === 'dashboard') ? 'active' : '' ?>">🏠 Tableau de bord</a>
        <?php foreach ($entities as $key => $meta): ?>
          <a href="?entity=crud&table=<?= e($key) ?>" class="<?= ($current === 'crud' && ($_GET['table'] ?? '') === $key) ? 'active' : '' ?>">📁 <?= e($meta['label']) ?></a>
        <?php endforeach; ?>
        <a href="?entity=password" class="<?= ($current === 'password') ? 'active' : '' ?>">🔐 Mot de passe</a>
        <a href="?entity=logout">🚪 Déconnexion</a>
      </nav>
    </aside>
    <main>