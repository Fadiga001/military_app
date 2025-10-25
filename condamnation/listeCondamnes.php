<?php

  include '../Fonctions/session.php';

    // Si l'utilisateur est authentifié, afficher la page protégée

    // Connexion à la base de données
    include '../Fonctions/bd.php';

    // Connexion aux fonctions de création d'un condamné
    include '../Fonctions/creerCondamne.php';


    $readCondamne = readCondamne(); 


    foreach($readCondamne as $result){

      include '../Fonctions/dateLiberationCondamnes.php';

      //un mois avant la date de libération 
      $unMoisAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 month')));
      $troisSemaineAvant = strtotime(date("d-m-Y", strtotime($liberte.'-3 week')));
      $deuxSemaineAvant = strtotime(date("d-m-Y", strtotime($liberte.'-2 week')));
      $uneSemaineAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 week')));
      $unJourAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 days')));

      if($toDay < $dateDeLiberation){

        if($toDay>=$unMoisAvant && $toDay<$troisSemaineAvant){
          $msgDecompte = "Un mois avant la date de mise en liberté prévue pour le : ".$liberte;
        }elseif($toDay>=$troisSemaineAvant && $toDay<$deuxSemaineAvant){
          $msgDecompte = "Trois semaines avant la date de mise en liberté prévue pour le : ".$liberte;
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


?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Listes</title>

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
                    <li class="nav-item menu-open">
                        <a href="../condamnation/listeCondamnes.php" class="nav-link active">
                            <i class="nav-icon fas fa-copy"></i>
                            <p>
                                Condamnations
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../detentionPreventives/listeDetentions.php" class="nav-link">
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
            <!-- /.sidebar -->
        </aside>

        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            <!-- Content Header (Page header) -->
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Liste des détenus</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="../condamnation/listeCondamnesLibres.php">Détenus
                                        Libres</a></li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <?php 
              if(isset($msgLib)){
                ?>
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <div class="card card-success">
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
                                    <h4 class="text-warning"><?= $msgLib?></h4>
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
                                    <a href="../condamnation/ajouterCondamnes.php" class="btn btn-success card-title"><i
                                            class="nav-icon fas fa-plus"></i>Ajouter</a>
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
                                                <th>Peine Prononcée</th>
                                                <th>Status</th>
                                                <th>Détails</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                include '../Fonctions/table.php';
                                            ?>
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