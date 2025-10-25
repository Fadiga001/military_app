<?php foreach($readCondamne as $result){?>
<tr>
    <td><?= $result['nomPrenoms'] ?></td>
    <td><?= $result['grade'] ?>
    </td>
    <td><?= $result['unite'] ?></td>
    <td><?= $result['infraction'] ?></td>
    <td>
        <?php
            if( $result['naturePeine'] == "year" ){
                if($result['peinePrononcee'] == 1){
                    echo $result['peinePrononcee']. " an";
                }else{
                    echo $result['peinePrononcee']. " ans";
                }
            }elseif($result['naturePeine'] == "month"){
                echo $result['peinePrononcee']. " mois";
            }elseif($result['naturePeine'] == "week"){
                if($result['peinePrononcee'] == 1){
                    echo $result['peinePrononcee']. " semaine";
                }else{
                    echo $result['peinePrononcee']. " semaines";
                }
            }else{
                if($result['peinePrononcee'] == 1){
                    echo $result['peinePrononcee']. " jour";
                }else{
                    echo $result['peinePrononcee']. " jours";
                }
            }
        ?>
    </td>
    <td>

        <?php  

            include '../Fonctions/dateLiberationCondamnes.php';

            //un mois avant la date de libération 
            $unMoisAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 month')));
            $troisSemaineAvant = strtotime(date("d-m-Y", strtotime($liberte.'-3 week')));
            $deuxSemaineAvant = strtotime(date("d-m-Y", strtotime($liberte.'-2 week')));
            $uneSemaineAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 week')));
            $unJourAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 days')));

            if($toDay >= $dateDeLiberation){
                ?>
        <a href="../condamnation/detailsCondamnes.php?id=<?= $result['id_condamne'] ?>"
            class="btn btn-success">Valider</a>
        <?php
                    
            }else{

                if($toDay>=$unMoisAvant && $toDay<$deuxSemaineAvant){
                  ?>
        <a class="text-warning">1 Mois</a>
        <?php

                            }elseif($toDay>=$troisSemaineAvant && $toDay<$deuxSemaineAvant){
                              ?>
        <a class="text-danger">3 Semaines</a>
        <?php
                            }elseif($toDay>=$deuxSemaineAvant && $toDay<$uneSemaineAvant){
                              ?>
        <a class="text-warning">2 Semaines</a>
        <?php
                            }elseif($toDay>=$uneSemaineAvant && $toDay<$unJourAvant){
                              ?>
        <a class="text-primary">1 Semaine</a>
        <?php
                            }elseif($toDay==$unJourAvant){
                              ?>
        <a class="text-primary">1 Jour</a>
        <?php
                            }else{
                              ?>
        <a class=" text-danger">Detenu(e)</a>
        <?php
                            }
                          }

                        ?>

    </td>

    <td>
        <a href="../condamnation/detailsCondamnes.php?id=<?= $result['id_condamne'] ?>" class="btn btn-primary">Voir</a>
    </td>
    <td>
        <a href="../Fonctions/delete.php?id=<?= $result['id_condamne'] ?>" class="btn btn-danger">Supprimer</a>
    </td>
</tr>
<?php } ?>