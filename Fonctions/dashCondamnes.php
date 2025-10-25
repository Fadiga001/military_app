<?php 
    $sql = "SELECT * FROM condamnation ORDER BY id_condamne DESC ";
    $result = $conn->query($sql);
    $condamneTotal = $result->fetchAll();

    $sql = "SELECT * FROM condamnation ORDER BY id_condamne DESC LIMIT 5";
    $result = $conn->query($sql);
    $condamne = $result->fetchAll();

    $sql = "SELECT * FROM condamnation WHERE isLibre=1 ORDER BY id_condamne DESC";
    $result = $conn->query($sql);
    $condamneLibre = $result->fetchAll();

    $sql = "SELECT * FROM condamnation WHERE isLibre=0 ORDER BY id_condamne DESC";
    $result = $conn->query($sql);
    $condamneEnfermes = $result->fetchAll();

    foreach($condamneEnfermes as $result){

        include 'Fonctions/dateLiberationCondamnes.php';

        //un mois avant la date de libération 
        $unMoisAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 month')));
        $deuxSemaineAvant = strtotime(date("d-m-Y", strtotime($liberte.'-2 week')));
        $uneSemaineAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 week')));
        $unJourAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 days')));
    
        if($toDay < $dateDeLiberation){
  
          if($toDay>=$unMoisAvant && $toDay<$deuxSemaineAvant){
            $msgDecompte = "Un mois avant la date de mise en liberté prévue pour le : ".$liberte;
          }elseif($toDay>=$deuxSemaineAvant && $toDay<$uneSemaineAvant){
            $msgDecompte = "Deux semaines avant la date de mise en liberté prévue pour le : ".$liberte;
          }elseif($toDay>=$uneSemaineAvant && $toDay<$unJourAvant){
            $msgDecompte = "une semaine avant la date de mise en liberté prévue pour le : ".$liberte;
          }elseif($toDay==$unJourAvant){
            $msgDecompte = "Un jour avant la date de mise en liberté prévue pour le : ".$liberte;
          }
  
        }else{
    
          $msgLib = "Vérifiez votre liste de condamnés, il semble avoir des detenus en attente de libération";
    
        }
  
      }