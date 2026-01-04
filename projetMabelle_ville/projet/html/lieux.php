<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../css/lieux.css?v=<?php echo time(); ?>">
    <title>Lieux</title>
</head>

<body>
<?php require_once '../php/navbar.php'; ?>

    <section class="lieux-container">
        <h1>Lieux incontournables à visiter à Kpalimé</h1>
        <div class="lieux-cards">
            <div class="lieu-card">
                <img src="../images/cascadewomé.jpg" alt="Cascade de Womé"/>
                <h2>Cascade de Womé</h2>
                <p>Nichée dans un écrin de verdure à quelques kilomètres du centre-ville, la cascade de Womé est un havre de paix. Après une petite randonnée à travers la forêt tropicale, on découvre une chute d’eau spectaculaire où l’on peut se baigner dans une eau fraîche et pure. L’environnement est calme, propice à la détente et à la contemplation de la nature.</p>
            </div>
            <div class="lieu-card">
                <img src="../images/montagou.webp" alt="Mont Agou">
                <h2>Mont Agou</h2>
                <p>Culminant à 986 mètres, le mont Agou est le point le plus élevé du Togo. Accessible en voiture jusqu’à un certain point, puis à pied pour les plus aventureux, il offre une vue panoramique incroyable sur la région de Kpalimé. En chemin, on traverse des villages pittoresques, des plantations de café et de cacao, et une végétation luxuriante.</p>
            </div>
            <div class="lieu-card">
                <img src="../images/cascadekpimé.jpg" alt="Cascade de Kpimé">
                <h2>Cascade de Kpimé</h2>
                <p>Moins connue que celle de Womé, la cascade de Kpimé est tout aussi belle. Située à quelques kilomètres de Kpalimé, elle est entourée de végétation dense et offre un cadre tranquille pour la baignade et les pique-niques. C’est aussi un excellent spot pour les amateurs de photographie nature.</p>
            </div>
            <div class="lieu-card">
                <img src="../images/chateauviale.JPG" alt="Château Vial ">
                <h2>Château Vial </h2>
                <p>Un bâtiment historique datant de l’époque coloniale, aujourd’hui partiellement en ruine mais encore visité pour son architecture et son histoire. Situé sur les hauteurs, il offre une vue imprenable sur la ville de Kpalimé. C’est un lieu chargé d’histoire, très prisé des amateurs de patrimoine.</p>
            </div>
        </div>
    </section>

    <?php require_once '../php/footer.php'; ?>

    <script src="../js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
</body>

</html>