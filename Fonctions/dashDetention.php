<?php
    $sql = "SELECT * FROM detention ORDER BY id_detention DESC ";
    $result = $conn->query($sql);
    $detentionTotal = $result->fetchAll();

    $sql = "SELECT * FROM detention ORDER BY id_detention DESC LIMIT 5";
    $result = $conn->query($sql);
    $detention = $result->fetchAll();

    $sql = "SELECT * FROM detention WHERE isLibre=1 ORDER BY id_detention DESC";
    $result = $conn->query($sql);
    $detentionLibre = $result->fetchAll();

    $sql = "SELECT * FROM detention WHERE isLibre=0 ORDER BY id_detention DESC";
    $result = $conn->query($sql);
    $detentionEnfermes = $result->fetchAll();

    foreach($detentionEnfermes as $result){
        $toDay = strtotime(date("d-m-Y"));
        if($result['categorieInfraction'] == "Delit"){
  
          $dateMD = $result['dateMD'];
          $dateString = date("d-m-Y", strtotime('+18 month',strtotime($dateMD)));
          $dateLiberation = strtotime($dateString);
          if($toDay < $dateLiberation){
                $m_succes = "Date de mise en liberté : ".$dateString;
          }else{
                $m_lib_success = "Etat de libération : EN LIBERTE !!";
          }
  
        }else if($result['categorieInfraction'] == "Crime"){
          $dateMD = $result['dateMD'];
          $dateString = date("d-m-Y", strtotime('+24 month',strtotime($dateMD)));
          $dateLiberation = strtotime($dateString);
          if($toDay < $dateLiberation){
              $m_succes = "Date de mise en liberté : ".$dateString;
          }else{
              $m_lib_success = "Etat de libération : EN LIBERTE !!";
          }
        }
  
      }
  