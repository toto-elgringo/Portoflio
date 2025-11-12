<?php
require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/functions/helpers.php';

$pageTitle = "Apprentissage";
$pageStyles = ["css/learning.css"];
$pageScripts = ["https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/ScrollTrigger.min.js", "js/script.js"];
require __DIR__ . '/../app/partials/head.php';
?>

<body class="page learning-page white-bg">
    <?php require __DIR__ . '/../app/partials/header.php'; ?>


    <div class="page-wrapper">
        <header class="page-header center-header">
            <h1 class="page-title">Parcours d'Apprentissage</h1>
            <p class="page-subtitle">Une roadmap structurée pour maîtriser les technologies web modernes</p>
        </header>
        <section class="timeline">
            <?php require_once __DIR__ . '/../app/functions/db_bootstrap.php';
            include __DIR__ . '/../app/views/learning_dynamic.php'; ?>

            <div class="timeline-line"></div>
        </section>
    </div>


    <div class="page-transition" id="pageTransition"></div>

    <?php require __DIR__ . '/../app/partials/footer.php'; ?>
    <?php require __DIR__ . '/../app/partials/scripts.php'; ?>
</body>

</html>