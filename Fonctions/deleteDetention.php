<?php   
    session_start();

    // Vérification de l'authentification
    if (!isset($_SESSION['user'])) {
        header('Location: index.php');
        exit();
    }

    // Connexion à la base de données
    include '../Fonctions/bd.php';

    $query =  $conn->prepare('UPDATE detention set isDelete=? WHERE id_detention=?');
    $execution =  $query->execute(array(1,$_GET['id']));
    header("location: ../detentionPreventives/listeDetentions.php");
    