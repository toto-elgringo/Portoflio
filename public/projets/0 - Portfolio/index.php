<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Portfolio ANDRE Antoine Lycée Saint Vincent Senlis</title>

  <link rel="stylesheet" href="style.css" />

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="assets/programming.png">

  <!-- Poppins Font -->
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Sigmar&family=Yatra+One&display=swap" rel="stylesheet">

  <!-- Bibliothèque exterieur -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>

</head>

<body>



  <div class="load-container">
    <div class="loader">Chargement...</div>
  </div>

  <div class="fade-in">
    <?php include_once "header.php" ?>






    <section class="home" id="home">
      <div class="container homeContainer">
        <h1 class="homeTitle">Bonjour, je suis <br><span>ANTOINE </span></h1>

        <p class="homeAbout">Développeur FUll Stack Junior</p>

        <div class="homeScroll">
          <a href="#footer" class="homeScrollLink"><i class="bx bx-down-arrow-alt"></i>Scroll down</a>
        </div>

        <img src="assets/2N9A0210-removebg-preview-transformed.png" alt="homeImg" class="homeImg">
      </div>
    </section>

















    <section class="about" id="about">
      <h2 class="aboutTitle">A Propos</h2>

      <div class="container aboutContainer">

        <div class="aboutContent">

          <div class="aboutImgContainer">
            <img src="assets/moi_1.4-removebg-preview.png" alt="aboutImg" class="aboutImg">
          </div>

          <div class="content">
            <h2 class="aboutSubtitle">Je suis ANDRE Antoine</h2>
            <p class="aboutProfession">Developper Web</p>
            <p class="aboutText">
              Bonjour, je suis <b>ANDRE Antoine</b>, développeur FullStack Junior vivant à Crepy-en-Valois.
              Je suis passionné par le développement web et je suis toujours à la recherche de nouveaux défis.
              Je suis actuellement à la recherche d'un emploi ou d'un stage dans le développement web.
              Je suis étudiant au <b>Lycée Saint Vincent à Senlis.</b>
              J'apprends beaucoup de choses sur le développement web.
            </p>

            <div class="aboutSocial">
              <a target="_blank" href="https://www.linkedin.com/in/antoine-andr%C3%A9-990838311/"
                class="aboutSocialIcon"><i class="bx bxl-linkedin"></i></a>
              <a target="_blank" href="https://github.com/toto-elgringo" class="aboutSocialIcon"><i
                  class="bx bxl-github"></i></a>
            </div>

            <button class="button" style="vertical-align:middle"><a href="assets/ANDRE Antoine CV.pdf"
                download>Télécharger</a></button>
          </div>
        </div>

      </div>
    </section>

































    <section class="projects" id="projects">


      <div class="projectsLabel">
        <div class="container projectLabelContainer">
          <h2 class="projectsTitle">Projets</h2>
        </div>
      </div>

      <div class="container projectsContainer">

        <div class="projectsImg">
          <img src="assets/AlexJohnson3.jpg" alt="AlexJohnsonProject">

          <div class="projectsLink" id="showPopup1">
            <span class="projectsSubtitle">Web</span>

            <h2 class="projectsTitleSecond">Alex AlexJohnson</h2>

            <p class="viewMore">Voir plus<i class='bx bx-link-external'></i></p>
          </div>
        </div>

        <div class="projectsImg">
          <img src="assets/StVincentIntegration.jpg" alt="IntegrationStVincentProject">

          <div class="projectsLink" id="showPopup2">
            <span class="projectsSubtitle">Web</span>

            <h2 class="projectsTitleSecond">Projet Intégration ST-Vincent</h2>

            <p class="viewMore">Voir plus<i class='bx bx-link-external'></i></p>
          </div>
        </div>

        <div class="projectsImg">
          <img src="assets/VetX.jpg" alt="VetXProject">

          <div class="projectsLink" id="showPopup3">
            <span class="projectsSubtitle">Web</span>

            <h2 class="projectsTitleSecond">Intégration Vex X</h2>

            <p class="viewMore">Voir plus<i class='bx bx-link-external'></i></p>
          </div>
        </div>

        <div class="projectsImg">
          <img src="assets/poc2.png" alt="PocProject">

          <div class="projectsLink" id="showPopup4">
            <span class="projectsSubtitle">Web</span>

            <h2 class="projectsTitleSecond">Examen POC BTS 3h</h2>

            <p class="viewMore">Voir plus<i class='bx bx-link-external'></i></p>
          </div>
        </div>

        <div class="projectsImg">
          <img src="assets/Trading.jpg" alt="TradingProject">

          <div class="projectsLink" id="showPopup5">
            <span class="projectsSubtitle">Algorithme</span>

            <h2 class="projectsTitleSecond">Bot de Trading</h2>

            <p class="viewMore">Voir plus<i class='bx bx-link-external'></i></p>
          </div>
        </div>

        <div class="projectsImg">
          <img src="assets/Godot.png" alt="GodotProject">

          <div class="projectsLink" id="showPopup6">
            <span class="projectsSubtitle">Application</span>

            <h2 class="projectsTitleSecond">Jeu de 2D Godot</h2>

            <p class="viewMore">Voir plus<i class='bx bx-link-external'></i></p>
          </div>
        </div>

        <div class="projectsImg" id="Blender">
          <img src="assets/Cyberpunk2.png" alt="BlenderProject">

          <div class="projectsLink" id="showPopup7">
            <span class="projectsSubtitle">Design</span>

            <h2 class="projectsTitleSecond">Animation 3D Blender</h2>

            <p class="viewMore">Voir plus<i class='bx bx-link-external'></i></p>
          </div>
        </div>

        <div class="projectsImg">
          <img src="assets/Portfolio1.png" alt="Portfolio1">

          <div class="projectsLink" id="showPopup8">
            <span class="projectsSubtitle">Web</span>

            <h2 class="projectsTitleSecond">Première version du Portfolio</h2>

            <p class="viewMore">Voir plus<i class='bx bx-link-external'></i></p>
          </div>
        </div>

        <div class="projectsImg">
          <img src="assets/portfolio2.png" alt="Portfolio2">

          <div class="projectsLink" id="showPopup9">
            <span class="projectsSubtitle">Web</span>

            <h2 class="projectsTitleSecond">Portfolio Final</h2>

            <p class="viewMore">Voir plus<i class='bx bx-link-external'></i></p>
          </div>
        </div>

        <div class="projectsImg">
          <p id="JsProjects">JS</p>

          <div class="projectsLink" id="showPopup10">
            <span class="projectsSubtitle">Web</span>

            <h2 class="projectsTitleSecond">Portfolio Final</h2>

            <p class="viewMore">Voir plus<i class='bx bx-link-external'></i></p>
          </div>
        </div>


        <div class="overlay" id="overlay2"></div>


        <div class="popup" id="popup1">
          <button class="close-btn" id="closePopup1">&times;</button>
          <h2>Alex Johnson - HTML/CSS - Travail individuel</h2>
          <p>
            Ce premier projet vise à appliquer les fondamentaux du développement web en créant une landing page complète.
            L'objectif est de maîtriser la structure HTML et le style CSS tout en suivant les meilleures pratiques de codage.
          </p>

          <p>
            <b>Compétences et concepts abordés :</b>
          </p>

          <ul>
            <li>Créer une landing page attrayante et fonctionnelle</li>
            <li>Utiliser les meilleures pratiques de codage pour garantir un code propre et maintenable</li>
            <li>Apprentissage et application de la méthodologie de structuration d'un site web pour une meilleure organisation</li>
            <li>Implémentation des effets de survol pour améliorer l'expérience utilisateur</li>
          </ul>
          <p>Durée estimée : 8 heures de codage</p>

          <a href="Réalisation Alex Johnson/index2.html" target="_blank"
            class="projectsLinkName">Voir le Projet<i class='bx bx-link-external'></i></a>
        </div>

        <div class="popup" id="popup2">
          <button class="close-btn" id="closePopup2">&times;</button>
          <h2>Intégration 2 - HTML/CSS/JS - Travail en binôme</h2>
          <p>
            Ce deuxième projet approfondit les compétences d'intégration Web en introduisant JavaScript et en développant une page à sections multiples.
            Il met l'accent sur l'intégration progressive et l'adaptation à différents appareils.
          </p>

          <p>
            <b>Compétences et concepts abordés :</b>
          </p>

          <ul>
            <li>Structurer et intégrer progressivement une page à sections multiples</li>
            <li>Développer un site Web réactif qui s'adapte à différentes tailles d'écran (ordinateur de bureau, tablette et mobile)</li>
            <li>Implémenter un diaporama interactif à l'aide de JavaScript</li>
            <li>Travailler en binôme, encourager le travail d'équipe et la répartition des tâches</li>
          </ul>
          <p>Durée estimée : 15 heures de codage</p>

          <a href="Intégration ST Vincent/ProjetFinalHome.html" class="projectsLinkName"
            target="_blank">Voir le Projet<i class='bx bx-link-external'></i></a>
        </div>

        <div class="popup" id="popup3">
          <button class="close-btn" id="closePopup3">&times;</button>
          <h2>VetX - HTML/CSS/JS - Travail en groupe de trois</h2>
          <p>
            Ce troisième projet vise à répondre à un réel besoin professionnel.
            Il s'agit de concevoir un site Web multi-pages avec une gestion responsive avancée tout en suivant un brief détaillé.
          </p>

          <p>
            <b>Compétences et concepts abordés :</b>
          </p>

          <ul>
            <li>Comprendre et répondre à une demande réelle du client</li>
            <li>Développer un site Web multi-pages</li>
            <li>Mettre en œuvre une conception responsive avancée pour s'adapter à différents appareils et résolutions</li>
            <li>Répartition et organisation des tâches : chaque membre de l'équipe doit s'engager dans toutes les compétences (HTML, CSS, JS) pour assurer la polyvalence et l'apprentissage collectif</li>
            <li>Suivre un brief client avec des livrables structurés à différentes étapes</li>
          </ul>
          <p>Durée estimée : 20 heures de codage</p>

          <a href="Vet X/home.html" class="projectsLinkName" target="_blank">Voir le Projet<i
              class='bx bx-link-external'></i></a>
        </div>

        <div class="popup" id="popup4">
          <button class="close-btn" id="closePopup4">&times;</button>
          <h2>POC 2025 - Examen Individuel de 3h</h2>

          <p>Cet exercice final est un test pratique en autonomie,
            réalisé dans un temps limité à 3 heure.
            L'objectif est d'évaluer la capacité de chaque participant à appliquer rapidement ses connaissances à un scénario réel.</p>
          <p>Il s'agit d'un défi technique conçu pour évaluer la rapidité, la logique de développement et la résolution de problèmes sous des contraintes de temps.</p>

          <a href="POC-BTS1/Index.html" class="projectsLinkName" target="_blank">Voir le Projet<i
              class='bx bx-link-external'></i></a>
        </div>

        <div class="popup" id="popup5">
          <button class="close-btn" id="closePopup5">&times;</button>
          <h2>Trading Bot - Pin Script - Travail Personnel</h2>
          <p>
            Trading bot codé en langage Pin Script sur le logiciel TradingView.
          </p>

          <p>
            <b>Compétences et concepts abordés :</b>
          </p>

          <ul>
            <li>Utilisation des API des plateformes de trading (Binance, Kraken, etc.) pour récupérer des données et passer des ordres.</li>
            <li>Gestion des tâches automatisées (backtesting, exécution des ordres, gestion des logs).</li>
            <li>Apprentissage et application de la méthodologie de structuration d'un site web pour une meilleure organisation</li>
            <li>Sécurité informatique : Protection des clés API, sécurisation des données sensibles.</li>
          </ul>
          <p>Durée estimée : 20 heures de codage</p>

        </div>

        <div class="popup" id="popup6">
          <button class="close-btn" id="closePopup6">&times;</button>
          <h2>Godot 2D Game - GDScript - Travail Personnel</h2>
          <p>
            Jeux 2D créés avec le moteur de jeu Godot en utilisant GDScript.
            Jeux de plateforme où le but est de collecter des pièces tout en évitant les trous et les ennemis.
          </p>

          <p>
            <b>Compétences et concepts abordés :</b>
          </p>

          <ul>
            <li>Moteur de jeu : compréhension approfondie du fonctionnement de Godot : scènes, nœuds, signaux</li>
            <li>Physique 2D : implémentation des collisions, des forces et des mouvements d'objets.</li>
            <li>Shaders : création d'effets visuels à l'aide de shaders 2D.</li>
          </ul>
          <p>Durée estimée : 8 heures de codage</p>

          <a href="assets/First Game.exe" class="projectsLinkName" target="_blank" download="">Télécharger le projet en .exe<i
              class='bx bx-link-external'></i></a>
        </div>

        <div class="popup" id="popup7">
          <button class="close-btn" id="closePopup7">&times;</button>
          <h2>Blender - Travail personnel</h2>
          <p>
            Création de différents modèles 3D et animations avec Blender.
            Style low poly et intégration de modèles procéduraux.
          </p>

          <p>
            <b>Compétences et concepts abordés :</b>
          </p>

          <ul>
            <li>Modélisation 3D : maîtrise de la modélisation polygonale, de la sculpture et de la retopologie pour créer des personnages, des accessoires et des environnements.</li>
            <li>Résolution de problèmes : débogage des problèmes de rigging, correction des déformations de maillage ou dépannage des erreurs de rendu.</li>
            <li>Optimisation : réduction du nombre de polygones, optimisation de l'éclairage et simulations de cuisson pour maintenir des temps de rendu raisonnables.</li>
            <li>Storyboarding : esquisse de scènes et de séquences pour planifier le flux des animations.</li>
            <li>Animation : utilisation d'images clés, d'interpolation et d'éditeurs de graphiques pour un mouvement fluide, y compris des cycles de marche et des animations faciales.</li>
          </ul>
          <p>Durée estimée : indéfinie</p>

          <a href="blenrderGalery.php" class="projectsLinkName" target="_blank">Voir la Galerie<i
              class='bx bx-link-external'></i></a>
        </div>

        <div class="popup" id="popup8">
          <button class="close-btn" id="closePopup8">&times;</button>
          <h2>Portfolio version 1 - HTML/CSS/JS/PHP - Travail en individuel</h2>
          <p>
            Première version de mon portfolio jamais publié, car je ne le trouvais pas au niveau. De plus, je ne l'avais pas terminé.
          </p>

          <p>
            J'ai donc décidé de faire une version 2 beaucoup plus aboutie, qui est actuellement celle-ci.
          </p>

          <p>Durée estimée : 10 heures de codage</p>

          <a href="2 - V1/index.html" class="projectsLinkName"
            target="_blank">Voir le Projet<i class='bx bx-link-external'></i></a>
        </div>

        <div class="popup" id="popup9">
          <button class="close-btn" id="closePopup9">&times;</button>
          <h2>Portfolio - HTML/CSS/JS/PHP - Travail en individuel</h2>
          <p>
            Création d'un Portfolio professionel afin de postuler dans une entreprise pour mon stage du 2 juin 2025 au 27 juin 2025.
          </p>

          <p>
            <b>Compétences et concepts abordés :</b>
          </p>

          <ul>
            <li>Apprentissage de la mise en forme d'un format professionel</li>
            <li>Outils de design : Maîtrise de logiciels comme Figma,pour créer des maquettes.</li>
            <li>Savoir répondre a un cahier des charges</li>
            <li>Feedback et itération : Recueil de retours utilisateurs pour améliorer le portfolio en continu.</li>
            <li>Gestion des cookies</li>
            <li>Hébergement et déploiement : Savoir mettre en ligne sois-même son site web en utilisant des logiciels comme FileZilla</li>
          </ul>
          <p>Durée estimée : indéfinie</p>

          <a href="index.php" class="projectsLinkName" target="_blank">Voir le projet<i
              class='bx bx-link-external'></i></a>
        </div>

        <div class="popup" id="popup10">
          <button class="close-btn" id="closePopup10">&times;</button>
          <h2>Projets JS - HTML/CSS/JS - Travail en individuel</h2>
          <p>
            Création de 4 application en JS
          </p>

          <p>
            <b>Compétences et concepts abordés :</b>
          </p>

          <ul>
            <li>Apprentissage de la gestion d'API avec JS</li>
            <li>Utilisation de DOM</li>
            <li>Savoir répondre a un cahier des charges</li>
            <li>Apprentissage des différentes notions de JS (Variables, tableaux, objets, etc...)</li>
            <li>Gestion du LocalStorage</li>
          </ul>
          <p>Durée estimée : 5 heures</p>

          <a href="projetsJs/Quiz/index.html" class="projectsLinkName" target="_blank">Voir le projet Quiz<i
              class='bx bx-link-external'></i></a>
          <a href="projetsJs/CurrencyAPI/index.html" class="projectsLinkName" target="_blank">Voir le projet Conversion Monétaire<i
              class='bx bx-link-external'></i></a>
          <a href="projetsJs/TodoList/index.html" class="projectsLinkName" target="_blank">Voir le projet TodoList<i
              class='bx bx-link-external'></i></a>
          <a href="projetsJs/WeatherAPI/index.html" class="projectsLinkName" target="_blank">Voir le projet Météo<i
              class='bx bx-link-external'></i></a>
        </div>


      </div>
    </section>














    <section class="contact" id="contact">
      <div class="container contactContainer">

        <h2 class="contactTitle">Contact</h2>

        <form action="mail.php" method="POST">

          <div class="form-group">
            <label for="name">Nom Complet</label>
            <input type="text" id="name" name="name" required>
          </div>

          <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>
          </div>

          <div class="form-group">
            <label for="objet">Objet</label>
            <input type="text" id="objet" name="objet" required>
          </div>

          <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" required></textarea>
          </div>

          <button type="submit">Envoyer</button>

        </form>

      </div>
    </section>



    <?php include_once "footer.php" ?>

  </div>





  <script src="index.js"></script>


</body>

</html>