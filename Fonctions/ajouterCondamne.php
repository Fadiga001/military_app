<?php 
     if ($_SERVER['REQUEST_METHOD'] === 'POST' ){

        if(empty($_POST['nom']) || empty($_POST['grade']) || empty($_POST['unite']) || empty($_POST['infraction']) || empty($_POST['jugement']) || empty($_POST['peinePrononcee']) || empty($_POST['peine'])){
            $m_erreur = "<div class=\"error-box\" style='color: red'><span class=\"fas fa-exclamation-circle\"></span> Veuillez renseigner les champs svp</div>";
        }else{
            
            $oip = $_POST['oip'];
            $omlp = $_POST['omlp'];
            $dateMandat = $_POST['dateMandat'];
            $dateMandatDepot = $_POST['dateMandatDepot'];

            if(empty($_POST['oip'])){
                $oip = null;   
            }else{
                $oip = $_POST["oip"];
            }
            
            if(empty($_POST['omlp'])){
                $omlp = null; 
            }else{
                $omlp = $_POST['omlp'];
            }
            
            if(empty($_POST['dateMandat'])){
                $dateMandat = null; 
            }else{
                $dateMandatDepot = $_POST["dateMandat"];
            }
            
            if(empty($_POST['dateMandatDepot'])){
                $dateMandatDepot = null; 
            }else{
                $dateMandatDepot = $_POST["dateMandatDepot"];
            }

            
            $query =  $conn->prepare('INSERT INTO condamnation(nomPrenoms, grade, unite, infraction, dateOIP, dateOMLP, dateJugement, peinePrononcee, lieuDetention, observation,naturePeine, dateMandatDepot, dateLibreMandat) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)');
                $execution =  $query->execute(array($_POST['nom'], $_POST['grade'], $_POST['unite'], $_POST['infraction'], $oip, $omlp, $_POST['jugement'], $_POST['peinePrononcee'], $_POST['lieu'], $_POST['obs'], 
                                        $_POST['peine'], $dateMandat, $dateMandatDepot));
            
          if($execution){
            $m_succes = "<div class=\"error-box\" style='color: green'><span class=\"fas fa-exclamation-circle\"></span> Informations enregistrées avec succès</div>";
          }else{
            $m_erreur = "<div class=\"error-box\" style='color: red'><span class=\"fas fa-exclamation-circle\"></span> Erreur d'envoi</div>";
          }

        }
     }