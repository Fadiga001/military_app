<?php

    include '../Fonctions/session.php';
    // Si l'utilisateur est authentifié, afficher la page protégée

    // Connexion à la base de données
    include '../Fonctions/bd.php';

    // Connexion aux fonctions de création d'un condamné
    include '../Fonctions/creerDetention.php';


    $readCondamne = readDetention(); 

    foreach($readCondamne as $result){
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

    }


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Listes détentions</title>

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="../plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
    <link rel="stylesheet" href="../plugins/datatables-buttons/css/buttons.bootstrap4.min.css">
    <!-- Theme style -->
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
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
                    <li class="nav-item">
                        <a href="../condamnation/listeCondamnes.php" class="nav-link">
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
                        <h1>Liste des detentions preventives</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a
                                    href="../detentionPreventives/listeDetentionLibre.php">Détenus Libres</a></li>
                        </ol>
                    </div>
                </div>
            </div><!-- /.container-fluid -->
        </section>

        <?php 
      if(isset($m_lib)){
        ?>
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-md-12">
                        <div class="card card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Notifications</h3>

                                <div class="card-tools">
                                    <button type="button" class="btn btn-tool" data-card-widget="remove"><i
                                            class="fas fa-times"></i>
                                    </button>
                                </div>
                                <!-- /.card-tools -->
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">
                                <h4 class="text-warning"><?= $m_lib ?></h4>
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
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <a href="../detentionPreventives/ajoutDetention.php"
                                    class="btn btn-success card-title"><i class="nav-icon fas fa-plus"></i>Ajouter</a>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body">

                                <table id="example1" class="table table-bordered table-striped text-center">
                                    <thead>
                                        <tr>
                                            <th>Nom et Prénom</th>
                                            <th>Grade</th>
                                            <th>Corps</th>
                                            <th>Infraction</th>
                                            <th>categorie d'infraction</th>
                                            <th>Status</th>
                                            <th>Détails</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($readCondamne as $readCondamne){?>
                                        <tr>
                                            <td><?= $readCondamne['nomPrenoms'] ?></td>
                                            <td><?= $readCondamne['grade'] ?>
                                            </td>
                                            <td><?= $readCondamne['unite'] ?></td>
                                            <td><?= $readCondamne['infraction'] ?></td>
                                            <td><?= $readCondamne['categorieInfraction'] ?></td>

                                            <td>

                                                <?php 
                                                $toDay = strtotime(date("d-m-Y"));
                                                if($readCondamne['categorieInfraction'] == "Delit"){
                                            
                                                    $dateMD = $readCondamne['dateMD'];
                                                    $dateString = date("d-m-Y", strtotime('+18 month',strtotime($dateMD)));
                                                    $dateLiberation = strtotime($dateString);

                                                    $unMoisAvant = strtotime(date("d-m-Y", strtotime($dateString.'-1 month')));
                                                    $troisSemaineAvant = strtotime(date("d-m-Y", strtotime($dateString.'-3 week')));
                                                    $deuxSemaineAvant = strtotime(date("d-m-Y", strtotime($dateString.'-2 week')));
                                                    $uneSemaineAvant = strtotime(date("d-m-Y", strtotime($dateString.'-1 week')));
                                                    $unJourAvant = strtotime(date("d-m-Y", strtotime($dateString.'-1 days')));

                                                    if($toDay >= $dateLiberation){
                                                    ?>
                                                <a href="../detentionPreventives/detailDetentions.php?id=<?= $readCondamne['id_detention'] ?>"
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
                                            
                                                }else if($readCondamne['categorieInfraction'] == "Crime"){

                                                    $dateMD = $readCondamne['dateMD'];
                                                    $dateString = date("d-m-Y", strtotime('+24 month',strtotime($dateMD)));
                                                    $dateLiberation = strtotime($dateString);

                                                    $unMoisAvant = strtotime(date("d-m-Y", strtotime($dateString.'-1 month')));
                                                    $troisSemaineAvant = strtotime(date("d-m-Y", strtotime($dateString.'-3 week')));
                                                    $deuxSemaineAvant = strtotime(date("d-m-Y", strtotime($dateString.'-2 week')));
                                                    $uneSemaineAvant = strtotime(date("d-m-Y", strtotime($dateString.'-1 week')));
                                                    $unJourAvant = strtotime(date("d-m-Y", strtotime($dateString.'-1 days')));

                                                    if($toDay >= $dateLiberation){
                                                    ?>
                                                <a href="../detentionPreventives/detailDetentions.php?id=<?= $readCondamne['id_detention'] ?>"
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
                                                    
                                                }
                                                
                                                ?>

                                            </td>
                                            <td>
                                                <a href="../detentionPreventives/detailDetentions.php?id=<?= $readCondamne['id_detention'] ?>"
                                                    class="btn btn-primary">Détails</a>
                                            </td>
                                            <td>
                                                <a href="../Fonctions/deleteDetention.php?id=<?= $readCondamne['id_detention'] ?>"
                                                    class="btn btn-danger">Supprimer</a>
                                            </td>
                                        </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- /.col -->
                </div>
                <!-- /.row -->
            </div>
            <!-- /.container-fluid -->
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
    <!-- DataTables  & Plugins -->
    <script src="../plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="../plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="../plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="../plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="../plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="../plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="../plugins/jszip/jszip.min.js"></script>
    <script src="../plugins/pdfmake/pdfmake.min.js"></script>
    <script src="../plugins/pdfmake/vfs_fonts.js"></script>
    <script src="../plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="../plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="../plugins/datatables-buttons/js/buttons.colVis.min.js"></script>
    <!-- AdminLTE App -->
    <script src="../dist/js/adminlte.min.js"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="../dist/js/demo.js"></script>
    <!-- Page specific script -->
    <script>
    $(function() {
        $("#example1").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,
            "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
        $('#example2').DataTable({
            "paging": true,
            "lengthChange": false,
            "searching": false,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
        });
    });
    </script>
</body>

</html>