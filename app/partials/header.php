<?php
?>
<nav class="nav">
    <div class="brand"><a href="<?= asset('index.php') ?>">A-A</a></div>
    <div class="info" id="openNav">INFO</div>
</nav>

<div class="nav-overlay" id="navOverlay">
    <div class="close" id="closeNav">✕</div>
    <ul class="nav-links">
        <li><a class="navlink" href="<?= asset('index.php') ?>">Accueil</a></li>
        <li><a class="navlink" href="<?= asset('about.php') ?>">Projets</a></li>
        <li><a class="navlink" href="<?= asset('learning.php') ?>">Apprentissage</a></li>
        <li><a class="navlink" href="<?= asset('certifications.php') ?>">Certifications</a></li>
        <li><a class="navlink" href="<?= asset('contact.php') ?>">Contact</a></li>
    </ul>
</div>