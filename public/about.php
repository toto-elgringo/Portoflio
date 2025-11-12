<?php
require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/functions/helpers.php';

$pageTitle = "Portfolio";
$pageStyles = ["css/index.css"];
$pageScripts = ["js/index.js", "js/script.js"];
require __DIR__ . '/../app/partials/head.php';
?>

<body class="">
    <?php require __DIR__ . '/../app/partials/header.php'; ?>
    <main class="viewport" id="viewport">
        <?php require_once __DIR__ . '/../app/functions/db_bootstrap.php';
        include __DIR__ . '/../app/views/home_dynamic.php'; ?>
    </main>


    <div id="projectDrawer" class="project-drawer" role="dialog" aria-modal="true" aria-hidden="true">
        <div class="drawer-header">
            <div id="projectDrawerTitle" class="drawer-title">Titre</div>
            <button class="drawer-close" type="button" aria-label="Fermer" id="projectDrawerClose">&times;</button>
        </div>
        <div class="drawer-body">
            <section class="drawer-section">
                <h3 class="drawer-section-title">Description:</h3>
                <p id="projectDrawerDesc" class="drawer-paragraph">Description du Projet</p>
            </section>

            <section class="drawer-section">
                <h3 class="drawer-section-title">Compétences</h3>
                <div id="projectDrawerSkills" class="drawer-tags"></div>
            </section>

            <section class="drawer-section">
                <h3 class="drawer-section-title">Stacks</h3>
                <div id="projectDrawerStacks" class="drawer-tags"></div>
            </section>

            <section class="drawer-section">
                <h3 class="drawer-section-title">Durée du Projet</h3>
                <p id="projectDrawerTime" class="drawer-time">Temps du Projet</p>
            </section>

            <a id="projectDrawerLink" class="drawer-cta" href="#" target="_blank" rel="noopener">Voir le Projet</a>
        </div>
    </div>
    <div id="projectDrawerBackdrop" class="project-drawer-backdrop" aria-hidden="true"></div>



    <div class="page-transition" id="pageTransition"></div>
    <?php require __DIR__ . '/../app/partials/footer.php'; ?>
    <?php require __DIR__ . '/../app/partials/scripts.php'; ?>
</body>