<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KPALIME</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="../css/style.css?" rel="stylesheet">
</head>

<body class="light-theme">
    <?php require_once '../php/navbar.php'; ?>

    <!-- Carrousel d'images -->
    <div id="carouselExampleIndicators" class="carousel slide custom-carousel" data-ride="carousel">
        <ol class="carousel-indicators">
            <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
            <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
        </ol>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img class="d-block w-100" src="../images/vuedelaville.jpg" alt="First slide">
                <div class="carousel-caption d-none d-md-block">
                    <h2>Découvrez Kpalimé</h2>
                    <h4>La perle des Plateaux togolais, réputée pour sa nature luxuriante et son artisanat.</h4>
                </div>
            </div>
            <div class="carousel-item">
                <img class="d-block w-100" src="../images/vue5.jpg" alt="Second slide">
                <div class="carousel-caption d-none d-md-block">
                    <h4>Explorez les paysages verdoyants et les cascades de la région.</h4>
                </div>
            </div>
            <div class="carousel-item">
                <img class="d-block w-100" src="../images/vue.jpg" alt="Third slide">
                <div class="carousel-caption d-none d-md-block">
                    <h4>Entre tradition et modernité, découvrez cette ville chaleureuse.</h4>
                </div>
            </div>
        </div>
        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </a>
    </div>

    <!-- Section "Ma Ville" -->
    <section class="maVille">
        <h1>A la découverte de ma ville</h1>
        <div class="row">
            <div class="maVille-col">
                <img src="../images/montkloto.JPG" alt="">
                <h3>Le Mont Kloto</h3>
                <p>Depuis les hauteurs du mont Kloto, Kpalimé se dévoile sous un angle unique.</p>
            </div>
            <div class="maVille-col">
                <img src="../images/marche.jpg" alt="">
                <h3>Le marché central</h3>
                <p>Coloré et animé, le marché central reflète la diversité culturelle de Kpalimé.</p>
            </div>
            <div class="maVille-col">
                <img src="../images/centre_artisanal.jpg" alt="">
                <h3>Centre artisanal</h3>
                <p>Découvrez des œuvres faites main et plongez dans la culture locale.</p>
            </div>
        </div>
    </section>

    <!-- Section "À propos" -->
    <section class="apropos">
        <div class="img-apropos">
            <img src="../images/vue6.jpg" alt="À propos de nous">
        </div>
        <div>
            <h1>Histoire de Kpalimé</h1>
            <p>Kpalimé, située dans la région des Plateaux, est un carrefour culturel et naturel.</p>
            <a href="#" class="btn">En savoir plus</a>
        </div>
    </section>

    <!-- Section "Carte" -->
    <section class="map-section">
        <h1>Localisation de Kpalimé</h1>
        <div class="map-container">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31571.86723653971!2d0.617553!3d6.900282!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1021f7b6c7e7b7f5%3A0x8f7b7b7b7b7b7b7b!2sKpalim%C3%A9%2C%20Togo!5e0!3m2!1sen!2sfr!4v1680000000000!5m2!1sen!2sfr"
                width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy">
            </iframe>
        </div>
    </section>

    <?php require_once '../php/footer.php'; ?>
    <script src="../js/script.js"></script>
</body>

</html>