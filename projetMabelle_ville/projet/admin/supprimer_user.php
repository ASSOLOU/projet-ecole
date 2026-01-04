<?php

session_start(); // Démarrer la session
require_once "../database/database.php"; // Inclure le fichier de connexion à la base de données

$id_client_supp = $_GET['supprimer']; // Récupération de l'ID de l'utilisateur à supprimer
$deleteClient = "DELETE FROM kpalime_contact.contact WHERE id_contact = '$id_client_supp'";
$resultatDeleteClient = $bdd->exec($deleteClient);

if (!$resultatDeleteClient) {
    $_SESSION['messageError'] = "Erreur: Un problème est survenu lors de la suppression de l'utilisateur";
} else {
    $_SESSION['messageError'] = "Utilisateur supprimé avec succès";
}

header('Location: utilisateurs.php'); // Redirection vers la page utilisateurs.php
exit();
?>
