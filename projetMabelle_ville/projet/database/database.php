<?php
//connexion à la base de donnée
try {
    $bdd = new PDO("mysql:host=localhost;dbname=kpalime_contact", "root", "");
    $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    echo 'Erreur de connexion à la base de donnée :' . $e->getMessage();
}

?>