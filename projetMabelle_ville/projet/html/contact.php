<?php
include_once '../database/database.php';
session_start();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/contact.css?v=<?php echo time(); ?>">
    <link rel="stylesheet" href="../css/style.css?v=<?php echo time(); ?>">

    <!-- Boxicons css -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>

<body>

    <?php require_once '../php/navbar.php'; ?>

    <div class="body">
        <div class="container">
            <h2>Formulaire de Contact</h2>
            <?php if (isset($_SESSION['message']))
                echo $_SESSION['message'];
            unset($_SESSION['message']) // supprimer le message après
            ?>
            <form action="../php/traitements.php" method="POST">

                <label for="nom">Nom :</label>
                <input type="text" id="nom" name="nom" required>

                <label for="prenom">Prénom :</label>
                <input type="text" id="prenom" name="prenom" required>

                <label for="email">Adresse mail :</label>
                <input type="email" id="email" name="email" required>

                <label for="type_demande">Type de demande :</label>

                <?php
                // Récupération des valeurs ENUM de la colonne 'type_demande' dans la table 'contact'
                $query = "SHOW COLUMNS FROM contact LIKE 'type_demande'";
                $result = $bdd->query($query);

                $enum_values = [];

                if ($result) {
                    $row = $result->fetch(PDO::FETCH_ASSOC);
                    if ($row && isset($row['Type'])) {
                        // Extraction des valeurs ENUM
                        $enum_values = str_getcsv(trim($row['Type'], "enum()"), ",", "'");
                    }
                } else {
                    die("<p style='color: red;'>Erreur lors de la récupération des valeurs ENUM.</p>");
                }
                ?>

                <!-- Sélection des types de demande -->
                <select class="form-control" name="type_demande" id="type_demande" required>
                    <option value="">Sélectionner un type</option>
                    <?php
                    foreach ($enum_values as $value) {
                        echo "<option value=\"$value\">$value</option>";
                    }
                    ?>
                </select>

                <label for="commentaire">Commentaire :</label>
                <textarea id="commentaire" name="commentaire" rows="4"></textarea>

                <button type="submit" name="envoyer">Envoyer</button>
            </form>
        </div>
    </div>

    <?php require_once '../php/footer.php'; ?>
    
    <?php require_once '../js/lien_bootstrap.php'; ?>

    <script src="../js/script.js"></script>

</body>

</html>
