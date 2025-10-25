<?php 
    session_start();

    // Vérification de l'authentification
    if (!isset($_SESSION['user'])) {
        header('Location: index.php');
        exit();
    }

    // Connexion à la base de données
    include '../Fonctions/bd.php';
    $sql= $conn->prepare("DELETE FROM detention WHERE id_detention ='". $_GET['id']."'");
    $sql->execute();
    if ($sql) {
        echo "Information supprimée avec succès";
        header("location: ../detentionPreventives/listeDetentions.php");
    } else {
        echo "Erreur lors de la suppression d'information " ;
        header("location: ../Fonctions/corbeille.php");
    }

?>