<?php 

    include '../Fonctions/bd.php';

    // Fonction pour créer un utilisateur
    function createDetention($nomPrenoms, $grade, $unite, $infraction, $categorieInfraction, $dateMD, $observation) {
        global $conn;

        $query =  $conn->prepare('INSERT INTO detention(nomPrenoms, grade, unite, infraction, categorieInfraction, dateMD, observation) VALUES (?,?,?,?,?,?,?)');
      
        $execution =  $query->execute(array($nomPrenoms, $grade, $unite, $infraction, $categorieInfraction, $dateMD, $observation));
        if($execution){
            $m_succes = "<div class=\"error-box\" style='color: green'><span class=\"fas fa-exclamation-circle\"></span>Informations enregistrées avec succès</div>";
        }else{
            $m_erreur = "<div class=\"error-box\" style='color: green'><span class=\"fas fa-exclamation-circle\"></span>Erreur d'envoi</div>";
        }
        
    }


    // Fonction pour lire tous les condamnés enregistrés
    function readDetention() {
        global $conn;
        $sql = "SELECT * FROM detention WHERE isLibre=0 and isDelete=0 ORDER BY id_detention DESC";
        $result = $conn->query($sql);
        $result = $result->fetchAll();
        return $result;
    }

    // Fonction pour lire tous les condamnés enregistrés
    function DetentionLibre() {
        global $conn;
        $sql = "SELECT * FROM detention WHERE isLibre=1 and isDelete=0  ORDER BY id_detention DESC";
        $result = $conn->query($sql);
        $result = $result->fetchAll();
        return $result;
    }

    // Fonction pour lire tous les condamnés enregistrés
    function corbeilleDetention() {
        global $conn;
        $sql = "SELECT * FROM detention WHERE isLibre=0 and isDelete=1 ORDER BY id_detention DESC";
        $result = $conn->query($sql);
        $result = $result->fetchAll();
        return $result;
    }

    // Fonction pour mettre à jour un utilisateur
    function updateDetention($id, $nomPrenoms, $grade, $unite, $infraction, $categorieInfraction, $dateMD, $observation) {
        global $conn;

        $query =  $conn->prepare('UPDATE detention set nomPrenoms=?, grade=?, unite=?, infraction=?, categorieInfraction=?, dateMD=?, observation=? WHERE id_detention=?');
        $execution =  $query->execute(array($nomPrenoms, $grade, $unite, $infraction, $categorieInfraction, $dateMD, $observation,$id));
        $m_succes = "<div class=\"error-box\" style='color: green'><span class=\"fas fa-exclamation-circle\"></span>Données modifiées avec succès</div>";

    }

    // Fonction pour supprimer un utilisateur
    function deleteDetention($id) {
        global $conn;
        $sql= $conn->prepare("DELETE FROM detention WHERE id_detention = $id");
        $sql->execute();

        if ($sql) {
            $msgSuccess = "Information supprimée avec succès";
        } else {
            $msgError = "Erreur lors de la suppression d'information " ;
        }
        
    }

?>