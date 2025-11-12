<?php
require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/functions/helpers.php';

$pageTitle = "About";
$pageStyles = ["css/about.css"];
$pageScripts = ["https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js", "js/script.js", "js/about.js"];
require __DIR__ . '/../app/partials/head.php';
?>

<body class="about-page">
  <?php require __DIR__ . '/../app/partials/header.php'; ?>


  <main>
    <section class="meta">
      <span class="meta-left">À propos de moi ↓</span>
      <span class="meta-right">Portfolio 2025</span>
    </section>
    <section class="hero">
      <h1 class="big-line line-1">CREATIVE</h1>
      <h1 class="big-line line-2">STUDENT</h1>
      <h1 class="big-line line-3">DEVELOPER</h1>
    </section>
    <section class="intro">
      <p>
        Mon approche combine créativité et rigueur technique pour livrer des
        solutions qui dépassent les attentes.<br />
        Je suis toujours à la recherche de nouveaux défis et d'opportunités
        d'apprentissage.
      </p>
    </section>
    <section class="black-panel">
      <div class="bio-grid">
        <p class="bio-text">
          Je suis ANDRE Antoine <br>
          Développeur passionné, je suis en BTS SIO en 2ème année au Lycée
          Saint Vincent de Senlis.<br />
          Je suis développeur Full Stacks avec une approche rigoureuse et
          créative pour vous livrer des solutions de qualité.
        </p>
        <div class="bio-photo">
          <img src="../images/moi 1.jpg" alt="Photo de moi">
        </div>
      </div>
      <hr class="divider" />
      <div class="stacks">
        <div class="stack-title">STACKS</div>
        <div class="stack-block">
          HTML   CSS   JS   REACT   SCSS   TWIG
            PHP   SYMFONY   GSAP   BLENDER   C#
            PYTHON   PINE SCRIPT   SQL
        </div>
      </div>
      <div class="projects">
        <div class="projects-title">QUELQUES PROJETS</div>

        <?php require_once __DIR__ . '/../app/functions/db_bootstrap.php';
        require_once __DIR__ . '/../app/views/about_dynamic.php'; ?>

      </div>
    </section>
  </main>




  <div class="page-transition" id="pageTransition"></div>

  <?php require __DIR__ . '/../app/partials/footer.php'; ?>
  <?php require __DIR__ . '/../app/partials/scripts.php'; ?>
  <script src="js/axeptio.js"></script>
</body>

</html>