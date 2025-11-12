<?php
http_response_code(404);
require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/functions/helpers.php';
$pageTitle = "Page non trouvée (404)";
$pageStyles = ["css/404.css"];
$pageScripts = ["js/script.js"];
require __DIR__ . '/../app/partials/head.php';
?>

<body class="page not-found">
  <?php require __DIR__ . '/../app/partials/header.php'; ?>
  <main class="nf-wrap">
    <div class="nf-card">
      <div class="nf-code">404</div>
      <h1 class="nf-title">Oups… cette page n’existe pas.</h1>
      <p class="nf-text">Le lien est peut-être cassé ou la page a été déplacée.</p>
      <div class="nf-actions">
        <a class="btn nf-btn" href="<?= asset('index.php') ?>">Retour à l’accueil</a>
        <a class="btn nf-btn ghost" href="<?= asset('contact.php') ?>">Contact</a>
      </div>
    </div>
  </main>
  <?php require __DIR__ . '/../app/partials/scripts.php'; ?>
</body>