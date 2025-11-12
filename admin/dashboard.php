<?php
require_once __DIR__ . '/bootstrap.php';
require_login();
$entities = require __DIR__ . '/entities.php';
$current = 'dashboard';
include __DIR__ . '/layout_open.php';
$counts = [];
foreach ($entities as $table => $meta) {
  try {
    $counts[$table] = (int)$pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
  } catch (Throwable $e) {
    $counts[$table] = 0;
  }
}
?>
<div class="header">
  <h1>Tableau de bord</h1><span class="badge">Connecté : <?= e($_SESSION['user']['username'] ?? '') ?></span>
</div>
<div class="grid">
  <?php foreach ($entities as $table => $meta): ?>
    <div class="col-6">
      <div class="card">
        <h2><?= e($meta['label']) ?></h2>
        <p><strong><?= $counts[$table] ?? 0 ?></strong> enregistrements</p>
        <a class="btn btn-primary" href="?entity=crud&table=<?= e($table) ?>">Gérer</a>
      </div>
    </div>
  <?php endforeach; ?>
</div>
<?php include __DIR__ . '/layout_close.php'; ?>