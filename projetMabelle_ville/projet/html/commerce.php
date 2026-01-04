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
    <link rel="stylesheet" href="../css/commerce.css?v=<?php echo time(); ?>">
    <title>Commerce</title>
</head>
    <!--attribution un thème -->
<body class="dark">

<?php require_once '../php/navbar.php'; ?>

    <section class="container">
        <h1>Commerce à Kpalimé</h1>
        <p>Découvrez les produits emblématiques de Kpalimé à travers ces images.</p>

        <div class="images">
            <div class="image-card">
                <img src="../images/cacao.webp" alt="Cacao">
                <h3>Cacao</h3>
                <p>Le cacao est l’un des produits agricoles les plus importants de Kpalimé. Cultivé dans les villages environnants, il est récolté de manière artisanale par de petits producteurs. Une fois séchées, les fèves sont vendues à des coopératives ou à des exportateurs. Le cacao de Kpalimé est reconnu pour sa qualité, et de plus en plus de jeunes s’engagent dans sa transformation locale, en fabriquant du chocolat ou des produits dérivés.</p>
            </div>
            <div class="image-card">
                <img src="../images/coton.jpg" alt="coton">
                <h3>Le coton</h3>
                <p>Le coton est aussi cultivé autour de Kpalimé, même s’il est moins répandu que le cacao. Il est principalement produit par des agriculteurs familiaux et vendu à des sociétés spécialisées. Une partie du coton est utilisée localement pour la fabrication de tissus artisanaux. Avec le développement de petites industries de couture, le coton pourrait devenir une source de revenus plus importante pour la région.</p>
            </div>
            <div class="image-card">
                <img src="../images/artisanat.jpg" alt="Artisanat">
                <h3>Artisanat</h3>
                <p>Kpalimé est célèbre pour son artisanat riche et varié. Les artisans y fabriquent des objets en bois sculpté, des tissus batik, des poteries et des bijoux traditionnels. Ces produits sont vendus dans les marchés locaux et aux touristes. L’artisanat joue un rôle essentiel dans l’économie de la ville et contribue à préserver la culture locale tout en créant des emplois.</p>
            </div>
        </div>
    </section>

<?php require_once '../php/footer.php';?>

    <script src="../js/script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
</body>

</html>