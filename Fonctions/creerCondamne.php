<?php 

    include '../Fonctions/bd.php';

    // Fonction pour créer un utilisateur
    function createCondamne($nomPrenoms, $grade, $unite, $infraction, $dateOIP, $dateOMLP, $dateJugement, $peinePrononcee, $lieuDetention, $observation, $naturePeine) {
        global $conn;

        $query =  $conn->prepare('INSERT INTO condamnation(nomPrenoms, grade, unite, infraction, dateOIP, dateOMLP, dateJugement, peinePrononcee, lieuDetention, observation, naturePeine) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
      
        $execution =  $query->execute(array($nomPrenoms, $grade, $unite, $infraction, $dateOIP, $dateOMLP, $dateJugement, $peinePrononcee, $lieuDetention, $observation, $naturePeine));
        if($execution){
            $m_succes = "<div class=\"error-box\" style='color: green'><span class=\"fas fa-exclamation-circle\"></span>Informations enregistrées avec succès</div>";
        }else{
            $m_erreur = "<div class=\"error-box\" style='color: green'><span class=\"fas fa-exclamation-circle\"></span>Erreur d'envoi</div>";
        }
        
    }


    // Fonction pour lire tous les condamnés enregistrés
    function readCondamne() {
        global $conn;
        $sql = "SELECT * FROM condamnation WHERE isLibre=0 and isDelete=0 ORDER BY id_condamne DESC";
        $result = $conn->query($sql);
        $result = $result->fetchAll();
        return $result;
    }
    
    // Fonction pour lire tous les condamnés enregistrés
    function corbeille() {
        global $conn;
        $sql = "SELECT * FROM condamnation WHERE isLibre=0 and isDelete=1 ORDER BY id_condamne DESC";
        $result = $conn->query($sql);
        $result = $result->fetchAll();
        return $result;
    }

    // Fonction pour lire tous les condamnés enregistrés
    function condamneLibre() {
        global $conn;
        $sql = "SELECT * FROM condamnation WHERE isLibre=1 and isDelete=0 ORDER BY id_condamne DESC";
        $result = $conn->query($sql);
        $result = $result->fetchAll();
        return $result;
    }

    // Fonction pour mettre à jour un utilisateur
    function updateCondamne($id, $nomPrenoms, $grade, $unite, $infraction, $dateOIP, $dateOMLP, $dateJugement, $peinePrononcee, $lieuDetention, $observation, $naturePeine, $dateMandatDepot, $dateLibreMandat) {
        global $conn;

        $query =  $conn->prepare('UPDATE condamnation set nomPrenoms=?, grade=?, unite=?, infraction=?, dateOIP=?, dateOMLP=?, dateJugement=?, peinePrononcee=?, lieuDetention=?, observation=?, naturePeine=?, dateMandatDepot=?, dateLibreMandat=?  WHERE id_condamne=?');
        $execution =  $query->execute(array($nomPrenoms, $grade, $unite, $infraction, $dateOIP, $dateOMLP, $dateJugement, $peinePrononcee, $lieuDetention, $observation, $naturePeine, $dateMandatDepot, $dateLibreMandat, $id));
        $m_succes = "<div class=\"error-box\" style='color: green'><span class=\"fas fa-exclamation-circle\"></span>Données modifiées avec succès</div>";

    }

    // Fonction pour supprimer un utilisateur
    function deleteCondamne($id) {
        global $conn;
        $sql= $conn->prepare("DELETE FROM condamnation WHERE id_condamne = $id");
        $sql->execute();

        if ($sql) {
            $msgSuccess = "Information supprimée avec succès";
        } else {
            $msgError = "Erreur lors de la suppression d'information " ;
        }
        
    }

?>