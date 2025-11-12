<?php
require __DIR__ . '/../app/config/config.php';
require __DIR__ . '/../app/functions/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $objet = $_POST['objet'] ?? '';
    $message = $_POST['message'] ?? '';

    $retour = mail("totoandre2507@gmail.com", $objet, "De: " . $name . " (" . $email . ")\n\n" . $message);

    header("Location: " . $_SERVER['PHP_SELF'] . "?sent=1");
    exit;
}

$pageTitle = "Contact";
$pageStyles = ["css/contact.css"];
$pageScripts = ["js/script.js"];
require __DIR__ . '/../app/partials/head.php';
?>

<body class="page contact-page white-bg">
    <?php require __DIR__ . '/../app/partials/header.php'; ?>


    <div class="page-wrapper contact-layout">
        <header class="page-header center-header">
            <h1 class="page-title">CONTACT</h1>
        </header>
        <section class="page-content contact-grid">
            <!-- Colonne gauche -->
            <div class="contact-left">
                <h2 class="contact-intro">Je suis disponible et à votre écoute !<br />Comment puis-je vous aider ?</h2>
                <p class="contact-desc">Si vous avez des questions concernant un projet,<br />une collaboration ou toute autre demande, n’hésitez pas à m’écrire.</p>
                <div class="contact-icons">
                    <a aria-label="LinkedIn" class="icon-square" href="https://www.linkedin.com/in/antoine-andr%C3%A9-990838311/" target="_blank">
                        <svg fill="none" stroke="white" stroke-width="2" viewbox="0 0 24 24">
                            <path d="M4 4h4v16H4zM8 7a2 2 0 1 1-4 0 2 2 0 0 1 4 0zM14 10h4a4 4 0 0 1 4 4v6h-4v-6a2 2 0 0 0-2-2h-2v8h-4v-16h4z"></path>
                        </svg>
                    </a>
                    <a aria-label="GitHub" class="icon-square" href="https://github.com/toto-elgringo" target="_blank">
                        <svg fill="white" viewbox="0 0 24 24">
                            <path d="M12 .5a12 12 0 0 0-3.79 23.4c.6.11.82-.26.82-.58v-2.03c-3.34.73-4.04-1.6-4.04-1.6-.55-1.4-1.34-1.77-1.34-1.77-1.09-.75.08-.74.08-.74 1.2.08 1.83 1.23 1.83 1.23 1.07 1.84 2.81 1.31 3.5 1 .11-.78.42-1.31.76-1.61-2.67-.3-5.47-1.34-5.47-5.95 0-1.31.47-2.38 1.24-3.22-.12-.3-.54-1.51.12-3.15 0 0 1.01-.32 3.3 1.23a11.5 11.5 0 0 1 6 0c2.28-1.55 3.29-1.23 3.29-1.23.66 1.64.24 2.85.12 3.15.77.84 1.24 1.91 1.24 3.22 0 4.62-2.8 5.65-5.48 5.95.43.37.81 1.1.81 2.22v3.29c0 .32.21.7.82.58A12 12 0 0 0 12 .5"></path>
                        </svg>
                    </a>
                    <a aria-label="Email" class="icon-square" href="mailto:totoandre2507@gmail.com">
                        <svg fill="none" stroke="white" stroke-width="2" viewbox="0 0 24 24">
                            <path d="M4 6h16v12H4z"></path>
                            <path d="M22 6l-10 7L2 6"></path>
                        </svg>
                    </a>
                </div>
            </div>
            <!-- Colonne droite -->
            <div class="contact-right">
                <?php if (isset($_GET['sent'])): ?>
                    <div class="success-message">Votre message a bien été envoyé !</div>
                <?php endif; ?>
                <form class="contact-form" method="POST" action="">
                    <label for="name">Nom complet</label>
                    <input id="name" name="name" required type="text" />
                    <label for="email">Email</label>
                    <input id="email" name="email" required type="email" />
                    <label for="objet">Objet</label>
                    <input id="objet" name="objet" required type="text" />
                    <label for="message">Message</label>
                    <textarea id="message" name="message" required rows="6"></textarea>
                    <button type="submit">ENVOYER</button>
                </form>
            </div>
        </section>
    </div>



    <div class="page-transition" id="pageTransition"></div>

    <?php require __DIR__ . '/../app/partials/footer.php'; ?>
    <?php require __DIR__ . '/../app/partials/scripts.php'; ?>
</body>

</html>