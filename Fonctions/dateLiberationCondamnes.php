<?php

    $toDay = strtotime(date('Y-m-d'));
    $peine = $result['peinePrononcee'].' '.$result['naturePeine'];
    $dateJugement = $result['dateJugement'];
    $dateDeLiberation="";
    $liberte = ""; 

    if(!empty($result['dateOIP']) && !empty($result['dateOMLP'])){
        
        $periodeOIP = strtotime($result['dateOMLP']) - strtotime($result['dateOIP']);
        
        if(!empty($result['dateMandatDepot']) && !empty($result['dateLibreMandat'])){
            $periodeMandat = strtotime($result['dateLibreMandat']) - strtotime($result['dateMandatDepot']);        
        }

        if(!empty($result['dateMandatDepot']) && empty($result['dateLibreMandat'])){
            $periodeMandat = strtotime($dateJugement) - strtotime($result['dateMandatDepot']);
        }

        if(empty($result['dateMandatDepot'])){
            $periodeMandat = 0;
        }

        $dateDeLiberation = date('Y-m-d', strtotime($dateJugement . "+ $peine" ));
        $dateDeLiberation = strtotime($dateDeLiberation);
        $liberte = $dateDeLiberation - ($periodeOIP+$periodeMandat);
        $liberte = date("d-m-Y", $liberte);
        
    }

    if(empty($result['dateOIP'])){
        
        $periodeOIP = 0;
        
        if(!empty($result['dateMandatDepot']) && !empty($result['dateLibreMandat'])){
            $periodeMandat = strtotime($result['dateLibreMandat']) - strtotime($result['dateMandatDepot']);        
        }

        if(!empty($result['dateMandatDepot']) && empty($result['dateLibreMandat'])){
            $periodeMandat = strtotime($dateJugement) - strtotime($result['dateMandatDepot']);
        }

        if(empty($result['dateMandatDepot'])){
            $periodeMandat = 0;
        }

        $dateDeLiberation = date('Y-m-d', strtotime($dateJugement . "+ $peine" ));
        $dateDeLiberation = strtotime($dateDeLiberation);
        $liberte = $dateDeLiberation - ($periodeOIP+$periodeMandat);
        $liberte = date("d-m-Y", $liberte);
        
    }

    if(!empty($result['dateOIP']) && empty($result['dateOMLP'])){
        
        if(!empty($result['dateMandatDepot']) && !empty($result['dateLibreMandat'])){
            $periodeOIP = strtotime($result['dateMandatDepot']) - strtotime($result['dateOIP']);
            $periodeMandat = strtotime($result['dateLibreMandat']) - strtotime($result['dateMandatDepot']);        
        }

        if(!empty($result['dateMandatDepot']) && empty($result['dateLibreMandat'])){
            $periodeOIP = strtotime($result['dateMandatDepot']) - strtotime($result['dateOIP']);
            $periodeMandat = strtotime($dateJugement) - strtotime($result['dateMandatDepot']);
        }

        if(empty($result['dateMandatDepot'])){
            $periodeOIP = strtotime($dateJugement) - strtotime($result['dateOIP']);
            $periodeMandat = 0;
        }

        $dateDeLiberation = date('Y-m-d', strtotime($dateJugement . "+ $peine" ));
        $dateDeLiberation = strtotime($dateDeLiberation);
        $liberte = $dateDeLiberation - ($periodeOIP+$periodeMandat);
        $liberte = date("d-m-Y", $liberte);
        
    }

    