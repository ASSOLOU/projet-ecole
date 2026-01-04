<?php
session_start(); // Démarrer la session

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['email'];
$type_demande = $_POST['type_demande'];
$commentaire = $_POST['commentaire'];

if (empty($_POST['envoyer'])) {
    if (empty($nom) || !preg_match("/^[a-zA-ZÀ-ÿ '-]+$/", $nom)) {// obliger l'utiisateur a ne saisir que ces caractères . 
        //utilisation de pattern pour valider le nom
        $_SESSION['message'] = "<p style='color: red;'>Veuillez remplir ce champ.</p>";
    } else if (empty($prenom) || !preg_match("/^[a-zA-ZÀ-ÿ '-]+$/", $prenom)) {
        $_SESSION['message'] = "<p style='color: red;'>Veuillez remplir ce champ.</p>";
    } else if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['message'] = "<p style='color: red;'>Email invalide.</p>";
    } else if (empty($type_demande)) {
        $_SESSION['message'] = "<p style='color: red;'>Veuillez sélectionner un type de demande valide.</p>";
    } else if (empty($commentaire) || !preg_match("/^[a-zA-ZÀ-ÿ '-]+$/", $commentaire)) {
        $_SESSION['message'] = "<p style='color: red;'>Veuillez remplir ce champ.</p>";
    } else {
        require_once '../database/database.php';//connexion à la base de donnée

        $insertion = $bdd->prepare("INSERT INTO contact (nom, prenom, email, type_demande, commentaire)
        VALUES (:nom, :prenom, :email, :type_demande, :commentaire)");
        $insertion->bindValue(':nom', $nom);
        $insertion->bindValue(':prenom', $prenom);
        $insertion->bindValue(':email', $email);
        $insertion->bindValue(':type_demande', $type_demande);
        $insertion->bindValue(':commentaire', $commentaire);

        $resultat = $insertion->execute();

        if ($resultat) {
            $_SESSION['message'] = "<p style='color: green;'>Votre demande a bien été envoyée avec succès.</p>"; // utilisation de la session pour stocker les messages d'erreurs afin d'y avoir accès partout dans le projet
        } else {
            $_SESSION['message'] = "<p style='color: red;'>Une erreur est survenue. Veuillez réessayer.</p>";
        }
    }

    // Redirection vers la page contact.php
    header('Location: ../html/contact.php');
    exit();
}
?>