<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Galerie Blender</title>

    <link rel="stylesheet" href="style.css" />

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/programming.png">

    <!-- Poppins Font -->
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Bibliothèque exterieur -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>

</head>

<style>

</style>

<body>

    
    <div class="load-container">
        <div class="loader">Chargement...</div>
    </div>

    <div class="fade-in">

    <?php include "headerOther.php" ?>





    <section class="blenderGalery">
        <div class="container blenderGaleryContainer">
            <h1 class="blenderGaleryTitle">Projets Blender</h1>
            <h2 class="blenderGalerySubTitle">Cliquer pour voir<i class="bx bx-down-arrow-alt"></i></h2>

            <div class="blenderContent">





                <div class="blenderGaleryCard" id="showPopup100">
                    <img src="assets/Blender/Cyberpunk Low Poly.png" alt="">
                    <h2>Cyberpunk Low Poly</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup101">
                    <img src="assets/Blender/cardbot robot.png" alt="">
                    <h2>Cardbot robot</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup102">
                    <video src="assets/Blender/Cardboard Robot.mkv" autoplay loop muted></video>
                    <h2>Cardboard Robot</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup103">
                    <video src="assets/Blender/Driving Animation.mp4" autoplay loop muted></video>
                    <h2>Driving Animation</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup104">
                    <img src="assets/Blender/Mechanical Walking Robot.png" alt="">
                    <h2>Mechanical Walking Robot</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup105">
                    <video src="assets/Blender/Mechanical walking Robot.mkv" autoplay loop muted></video>
                    <h2>Mechanical walking Robot</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup106">
                    <video src="assets/Blender/halo spaceship.mkv" autoplay loop muted></video>
                    <h2>Halo spaceship</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup107">
                    <img src="assets/Blender/Kokura Lego.png" alt="">
                    <h2>Kokura Lego</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup108">
                    <img src="assets/Blender/Mustang 1965.png" alt="">
                    <h2>Mustang 1965</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup109">
                    <video src="assets/Blender/Chess.mkv" autoplay loop muted></video>
                    <h2>Chess</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup110">
                    <video src="assets/Blender/Glass robot.mkv" autoplay loop muted></video>
                    <h2>Glass robot</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup111">
                    <video src="assets/Blender/Sunset Plain.mkv" autoplay loop muted></video>
                    <h2>Sunset Plain</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup112">
                    <img src="assets/Blender/Snow path.png" alt="">
                    <h2>Snow path</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup113">
                    <video src="assets/Blender/The Ball.mkv" autoplay loop muted></video>
                    <h2>The Ball</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup114">
                    <img src="assets/Blender/Fuzz Fish full.png" alt="">
                    <h2>Fuzz Fish</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup115">
                    <video src="assets/Blender/Glow Flower.mkv" autoplay loop muted></video>
                    <h2>Glow Flower</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup116">
                    <img src="assets/Blender/Death Star.png" alt="">
                    <h2>Death Star</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup117">
                    <img src="assets/Blender/salle médievale.png" alt="">
                    <h2>Salle médievale</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup118">
                    <img src="assets/Blender/stylized head sculpt.png" alt="">
                    <h2>Stylized head sculpt</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup119">
                    <img src="assets/Blender/Longship.png" alt="">
                    <h2>Longship</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup120">
                    <img src="assets/Blender/Barrel.png" alt="">
                    <h2>Barrel</h2>
                </div>

                <div class="blenderGaleryCard" id="showPopup121">
                    <video src="assets/Blender/The Donnut.mkv" autoplay loop muted></video>
                    <h2>The Donnut</h2>
                </div>

            </div>
        </div>

















        <div class="overlay" id="overlay3"></div> <!-- permet d'assombrir le fond -->

        <div class="popup" id="popup100">
            <button class="close-btn" id="closePopup100">&times;</button>
            <h2>Cyberpunk Low Poly</h2>
            <img src="assets/Blender/Cyberpunk Low Poly.png" alt="">
        </div>

        <div class="popup" id="popup101">
            <button class="close-btn" id="closePopup101">&times;</button>
            <h2>Cardbot robot</h2>
            <img src="assets/Blender/cardbot robot.png" alt="">
        </div>

        <div class="popup" id="popup102">
            <button class="close-btn" id="closePopup102">&times;</button>
            <h2>Cardboard Robot</h2>
            <video controls src="assets/Blender/Cardboard Robot.mkv" autoplay loop muted class="speciaFormat3"></video>
        </div>

        <div class="popup" id="popup103">
            <button class="close-btn" id="closePopup103">&times;</button>
            <h2>Driving Animation</h2>
            <video controls src="assets/Blender/Driving Animation.mp4" autoplay loop muted></video>
        </div>

        <div class="popup" id="popup104">
            <button class="close-btn" id="closePopup104">&times;</button>
            <h2>Mechanical Walking Robot</h2>
            <img src="assets/Blender/Mechanical Walking Robot.png" alt="">
        </div>

        <div class="popup" id="popup105">
            <button class="close-btn" id="closePopup105">&times;</button>
            <h2>Mechanical walking Robot</h2>
            <video controls src="assets/Blender/Mechanical walking Robot.mkv" autoplay loop muted></video>
        </div>

        <div class="popup" id="popup106">
            <button class="close-btn" id="closePopup106">&times;</button>
            <h2>Halo spaceship</h2>
            <video controls src="assets/Blender/halo spaceship.mkv" autoplay loop muted></video>
        </div>

        <div class="popup" id="popup107">
            <button class="close-btn" id="closePopup107">&times;</button>
            <h2>Kokura Lego</h2>
            <img src="assets/Blender/Kokura Lego.png" alt="">
        </div>

        <div class="popup" id="popup108">
            <button class="close-btn" id="closePopup108">&times;</button>
            <h2>Mustang 1965</h2>
            <img src="assets/Blender/Mustang 1965.png" alt="">
        </div>

        <div class="popup" id="popup109">
            <button class="close-btn" id="closePopup109">&times;</button>
            <h2>Chess</h2>
            <video controls src="assets/Blender/Chess.mkv" autoplay loop muted></video>
        </div>

        <div class="popup" id="popup110">
            <button class="close-btn" id="closePopup110">&times;</button>
            <h2>Glass robot</h2>
            <video controls src="assets/Blender/Glass robot.mkv" autoplay loop muted></video>
        </div>

        <div class="popup" id="popup111">
            <button class="close-btn" id="closePopup111">&times;</button>
            <h2>Sunset Plain</h2>
            <video controls src="assets/Blender/Sunset Plain.mkv" autoplay loop muted></video>
        </div>

        <div class="popup" id="popup112">
            <button class="close-btn" id="closePopup112">&times;</button>
            <h2>Snow path</h2>
            <img src="assets/Blender/Snow path.png" alt="">
        </div>

        <div class="popup" id="popup113">
            <button class="close-btn" id="closePopup113">&times;</button>
            <h2>The Ball</h2>
            <video controls src="assets/Blender/The Ball.mkv" autoplay loop muted></video>
        </div>

        <div class="popup" id="popup114">
            <button class="close-btn" id="closePopup114">&times;</button>
            <h2>Fuzz Fish</h2>
            <img src="assets/Blender/Fuzz Fish full.png" alt="">
        </div>

        <div class="popup" id="popup115">
            <button class="close-btn" id="closePopup115">&times;</button>
            <h2>Glow Flower</h2>
            <video controls src="assets/Blender/Glow Flower.mkv" autoplay loop muted></video>
        </div>

        <div class="popup" id="popup116">
            <button class="close-btn" id="closePopup116">&times;</button>
            <h2>Death Star</h2>
            <img src="assets/Blender/Death Star.png" alt="" class="speciaFormat3">
        </div>

        <div class="popup" id="popup117">
            <button class="close-btn" id="closePopup117">&times;</button>
            <h2>Salle médievale</h2>
            <img src="assets/Blender/salle médievale.png" alt="" class="speciaFormat3">
        </div>

        <div class="popup" id="popup118">
            <button class="close-btn" id="closePopup118">&times;</button>
            <h2>Stylized head sculpt</h2>
            <img src="assets/Blender/stylized head sculpt.png" alt="" class="speciaFormat1">
        </div>

        <div class="popup" id="popup119">
            <button class="close-btn" id="closePopup119">&times;</button>
            <h2>Longship</h2>
            <img src="assets/Blender/Longship.png" alt="" class="speciaFormat1">
        </div>

        <div class="popup" id="popup120">
            <button class="close-btn" id="closePopup120">&times;</button>
            <h2>Barrel</h2>
            <img src="assets/Blender/Barrel.png" alt="" class="speciaFormat2">
        </div>

        <div class="popup" id="popup121">
            <button class="close-btn" id="closePopup121">&times;</button>
            <h2>The Donnut</h2>
            <video controls src="assets/Blender/The Donnut.mkv" autoplay loop muted class="speciaFormat1"></video>
        </div>

    </section>











    <?php include "footer.php" ?>

    </div>


    <script src="index.js"></script>
    <script src="blenderGalery.js"></script>



</body>

</html>