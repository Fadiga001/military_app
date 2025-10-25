<?php
    //un mois avant la date de libération 
    $unMoisAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 month')));
    $deuxSemaineAvant = strtotime(date("d-m-Y", strtotime($liberte.'-2 week')));
    $uneSemaineAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 week')));
    $unJourAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 days')));
    
    if($toDay>=$unMoisAvant && $toDay<$deuxSemaineAvant){
        ?>
            <div class="row">
                <div class="col-8"><a href="#" class="text-primary">Detenu(e)</a></div>
                <div class="col-4">
                    <div class="form-group clearfix">
                        <div class="icheck-primary d-inline">
                            <input type="radio" id="radioPrimary1" name="r1" checked>
                            <label for="radioPrimary1">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php 
    }elseif($toDay>=$deuxSemaineAvant && $toDay<$uneSemaineAvant){
        ?>
            <div class="row">
                <div class="col-8"><a href="#" class="text-primary">Detenu(e)</a></div>
                <div class="col-4">
                    <div class="form-group clearfix">
                        <div class="icheck-primary d-inline">
                            <input type="radio" id="radioPrimary1" name="r1" checked>
                            <label for="radioPrimary1">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php 
    }elseif($toDay>=$uneSemaineAvant && $toDay<$unJourAvant){
        ?>
            <div class="row">
                <div class="col-8"><a href="#" class="text-primary">Detenu(e)</a></div>
                <div class="col-4">
                    <div class="form-group clearfix">
                        <div class="icheck-primary d-inline">
                            <input type="radio" id="radioPrimary1" name="r1" checked>
                            <label for="radioPrimary1">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php 
    }elseif($toDay==$unJourAvant){
        ?>
            <div class="row">
                <div class="col-8"><a href="#" class="text-primary">Detenu(e)</a></div>
                <div class="col-4">
                    <div class="form-group clearfix">
                        <div class="icheck-primary d-inline">
                            <input type="radio" id="radioPrimary1" name="r1" checked>
                            <label for="radioPrimary1">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php 
    }else{
        ?>
            <div class="row">
                <div class="col-8"><a href="#" class="text-primary">Detenu(e)</a></div>
                <div class="col-4">
                    <div class="form-group clearfix">
                        <div class="icheck-primary d-inline">
                            <input type="radio" id="radioPrimary1" name="r1" checked>
                            <label for="radioPrimary1">
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            
        <?php 
    }
    

    


   