<?php
require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/functions/helpers.php';

$pageTitle = "Certifications & Diplômes";
$pageStyles = ["https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap", "https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css", "css/certifications.css"];
$pageScripts = ["js/script.js", "js/certifications.js"];
require __DIR__ . '/../app/partials/head.php';
?>

<body class="">
  <?php require __DIR__ . '/../app/partials/header.php'; ?>



  <header class="header">
    <div class="container">
      <h1 class="header-title">Certifications &amp; Diplômes</h1>
    </div>
  </header>
  <nav class="navigation">
    <div class="container">
      <div class="filter-buttons">
        <button class="filter-btn active" data-filter="all">
          <i class="fas fa-th"></i>
          Tout
        </button>
        <button class="filter-btn" data-filter="diplomes">
          <i class="fas fa-graduation-cap"></i>
          Diplômes
        </button>
        <button class="filter-btn" data-filter="certifications">
          <i class="fas fa-certificate"></i>
          Certifications
        </button>
        <button class="filter-btn" data-filter="formations">
          <i class="fas fa-book"></i>
          Formations
        </button>
      </div>
    </div>
  </nav>
  <main class="main-content">
    <div class="container">
      <div class="certifications-grid" id="certificationsGrid">
        <?php require_once __DIR__ . '/../app/functions/db_bootstrap.php';
        include __DIR__ . '/../app/views/certifications_dynamic.php'; ?>


      </div>
      <section class="statistics">
        <div class="stats-container">
          <div class="stat-item">
            <div class="stat-number" id="totalCertifications">6</div>
            <div class="stat-label">Total</div>
          </div>
          <div class="stat-item">
            <div class="stat-number" id="diplomes">2</div>
            <div class="stat-label">Diplômes</div>
          </div>
          <div class="stat-item">
            <div class="stat-number" id="certifications">2</div>
            <div class="stat-label">Certifications</div>
          </div>
          <div class="stat-item">
            <div class="stat-number" id="formations">2</div>
            <div class="stat-label">Formations</div>
          </div>
        </div>
      </section>
    </div>
  </main>
  <div class="modal-overlay" id="modalOverlay">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="modalTitle">
          Détails de la certification
        </h2>
        <button class="modal-close" onclick="closeCertificationModal()">
          <i class="fas fa-times"></i>
        </button>
      </div>
      <div class="modal-body" id="modalBody">
      </div>
    </div>
  </div>
  <div class="page-transition" id="pageTransition"></div>
  <?php require __DIR__ . '/../app/partials/footer.php'; ?>
  <?php require __DIR__ . '/../app/partials/scripts.php'; ?>
</body>