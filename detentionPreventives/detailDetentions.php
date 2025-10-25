<?php 
  
    include '../Fonctions/session.php';
      // Connexion à la base de données
      include '../Fonctions/bd.php';

      // Connexion aux fonctions de création d'un condamné
      include '../Fonctions/creerCondamne.php';

      //Recuperation des informations d'un condamné
 
      $result = $conn->query(" SELECT * FROM detention where id_detention ='".$_GET['id']."'"); 
      $result=$result->fetch();

      $toDay = strtotime(date("d-m-Y"));
      if($result['categorieInfraction'] == "Delit"){

        $dateMD = $result['dateMD'];
        $dateString = date("d-m-Y", strtotime('+18 month',strtotime($dateMD)));
        $dateLiberation = strtotime($dateString);

        //un mois avant la date de libération 
        $unMoisAvant = strtotime(date("d-m-Y", strtotime($dateString.'-1 month')));
        $deuxSemaineAvant = strtotime(date("d-m-Y", strtotime($dateString.'-2 week')));
        $uneSemaineAvant = strtotime(date("d-m-Y", strtotime($dateString.'-1 week')));
        $unJourAvant = strtotime(date("d-m-Y", strtotime($dateString.'-1 days')));
        


        if($toDay < $dateLiberation){
            if($toDay>=$unMoisAvant && $toDay<$deuxSemaineAvant){
              $m_succes = "Un mois avant la date de mise en liberté prévue pour le : ".$dateString;
            }elseif($toDay>=$deuxSemaineAvant && $toDay<$uneSemaineAvant){
              $m_succes = "Deux semaines avant la date de mise en liberté prévue pour le : ".$dateString;
            }elseif($toDay>=$uneSemaineAvant && $toDay<$unJourAvant){
              $m_succes = "Un jour avant la date de mise en liberté prévue pour le : ".$dateString;
            }else{
              $m_succes = "Date de mise en liberté : ".$dateString;
            }
            
        }else{
            $m_lib = "Etat de libération : EN LIBERTE !!";
        }


      }else if($result['categorieInfraction'] == "Crime"){
        
        $dateMD = $result['dateMD'];
        $dateString = date("d-m-Y", strtotime('+24 month',strtotime($dateMD)));
        $dateLiberation = strtotime($dateString);

         //un mois avant la date de libération 
         $unMoisAvant = strtotime(date("d-m-Y", strtotime($dateString.'-1 month')));
         $deuxSemaineAvant = strtotime(date("d-m-Y", strtotime($dateString.'-2 week')));
         $uneSemaineAvant = strtotime(date("d-m-Y", strtotime($dateString.'-1 week')));
         $unJourAvant = strtotime(date("d-m-Y", strtotime($dateString.'-1 days')));

         if($toDay < $dateLiberation){
            if($toDay>=$unMoisAvant && $toDay<$deuxSemaineAvant){
              $m_succes = "Un mois avant la date de mise en liberté prévue pour le : ".$dateString;
            }elseif($toDay>=$deuxSemaineAvant && $toDay<$uneSemaineAvant){
              $m_succes = "Deux semaines avant la date de mise en liberté prévue pour le : ".$dateString;
            }elseif($toDay>=$uneSemaineAvant && $toDay<$unJourAvant){
              $m_succes = "Un jour avant la date de mise en liberté prévue pour le : ".$dateString;
            }else{
              $m_succes = "Date de mise en liberté : ".$dateString;
            }
          
          }else{
              $m_lib = "Etat de libération : EN LIBERTE !!";
          }

      }

      
      
      if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        $query =  $conn->prepare('UPDATE detention set isLibre=? WHERE id_detention=?');
        $execution =  $query->execute(array(1,$_GET['id']));
        $m_succes = "<div class=\"error-box\" style='color: green'><span class=\"fas fa-exclamation-circle\"></span>Informations validées avec succès</div>";
        header("location: ../detentionPreventives/listeDetentionLibre.php");
        
      }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Détails</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
    <!-- Site wrapper -->
    <div class="wrapper">
        <!-- Navbar -->
        <?php 
    include '../Fonctions/sideBar.php';
  ?>
        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <!-- Brand Logo -->
            <?php 
            include '../Fonctions/avatar.php';
          ?>

            <!-- SidebarSearch Form -->
            <div class="form-inline">
                <div class="input-group" data-widget="sidebar-search">
                    <input class="form-control form-control-sidebar" type="search" placeholder="Search"
                        aria-label="Search">
                    <div class="input-group-append">
                        <button class="btn btn-sidebar">
                            <i class="fas fa-search fa-fw"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Sidebar Menu -->
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                    data-accordion="false">
                    <!-- Add icons to the links using the .nav-icon class
                  with font-awesome or any other icon font library -->
                    <li class="nav-item">
                        <a href="../index3.php" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>
                                Dashboard
                            </p>
                        </a>
                    </li>
                    <li class="nav-item ">
                        <a href="../condamnation/listeCondamnes.php" class="nav-link ">
                            <i class="nav-icon fas fa-copy"></i>
                            <p>
                                Condamnations
                            </p>
                        </a>
                    </li>
                    <li class="nav-item menu-open">
                        <a href="../detentionPreventives/listeDetentions.php" class="nav-link active">
                            <i class="nav-icon fas fa-tree"></i>
                            <p>
                                Détentions
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../Fonctions/corbeille.php" class="nav-link">
                            <i class="nav-icon fas fa-trash"></i>
                            <p>
                                Corbeille
                            </p>
                        </a>
                    </li>
                </ul>
            </nav>
            <!-- /.sidebar-menu -->

    </div>
    <!-- /.sidebar -->
    </aside>

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1>Informations Personnelles</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="../detentionPreventives/listeDetentions.php">Retour</a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <!-- Content Header (Page header) -->
        <?php
      if(isset($m_succes)){
        ?>

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-md-12">
                        <div class="card card-danger">
                            <div class="card-header">
                                <h3 class="card-title">Notification</h3>

                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i
                                            class="fas fa-times"></i>
                                    </button>
                                </div>
                                <!-- /.card-tools -->
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <h4 class="text-danger"><?= $m_succes?></h4>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <?php
      }
    ?>

        <?php
      if(isset($m_lib) && $result['isLibre']==0){
        ?>

        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-md-12">
                        <div class="card card-success">
                            <div class="card-header">
                                <h3 class="card-title">Notification</h3>

                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i
                                            class="fas fa-times"></i>
                                    </button>
                                </div>
                                <!-- /.card-tools -->
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <h4 class="text-success"><?= $m_lib?></h4>
                                <form action="#" method="POST">
                                    <button type="submit" class="btn btn-primary">
                                        Valider la libération
                                    </button>
                                </form>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <?php
      }
    ?>

        <!-- Main content -->
        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-4">

                        <!-- Profile Image -->
                        <div class="card card-primary card-outline">
                            <div class="card-body box-profile">
                                <div class="text-center">
                                    <img class="profile-user-img img-fluid img-circle" src="../dist/img/avatar.png"
                                        alt="/User profile picture">
                                </div>

                                <h3 class="profile-username text-center"><?= $result['nomPrenoms'] ?></h3>

                                <p class="text-muted text-center"><?= $result['grade'] ?></p>

                                <ul class="list-group list-group-unbordered mb-3">
                                    <li class="list-group-item">
                                        <b>Corps</b> <a class="float-right"><?= $result['unite'] ?></a>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Infraction</b> <a class="float-right"><?= $result['infraction'] ?></a>
                                    </li>

                                </ul>

                                <a href="../detentionPreventives/modifierDetention.php?id=<?= $result['id_detention'] ?>"
                                    class="btn btn-primary btn-block"><b>Modifier</b></a>
                                <a href="../detentionPreventives/supprimerDetention.php?id=<?= $result['id_detention'] ?>"
                                    class="btn btn-danger btn-block"><b>Supprimer</b></a>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <div class="col-md-8">
                        <!-- About Me Box -->
                        <div class="card card-primary">
                            <div class="card-header">
                                <h3 class="card-title">A propos du detenu</h3>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <strong><i class="fas fa-book mr-1"></i> Catégorie de la peine</strong>

                                <p class="text-muted">
                                    <?= $result['categorieInfraction'] ?>
                                </p>

                                <hr>

                                <strong><i class="fas fa-map-marker-alt mr-1"></i> Observation</strong>

                                <p class="text-muted"><?= $result['observation'] ?></p>

                                <hr>

                                <strong><i class="fas fa-pencil-alt mr-1"></i> Date MD</strong>

                                <p class="text-muted">
                                    <?= $result['dateMD'] ?>
                                </p>

                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                </div>
            </div>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->


    <!-- Control Sidebar -->
    <aside class="control-sidebar control-sidebar-dark">
        <!-- Control sidebar content goes here -->
    </aside>
    <!-- /.control-sidebar -->
    </div>
    <!-- ./wrapper -->

    <!-- jQuery -->
    <script src="../plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../dist/js/adminlte.min.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="../dist/js/demo.js"></script>
</body>

</html>