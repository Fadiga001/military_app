<?php

  include '../Fonctions/session.php';

    // Si l'utilisateur est authentifié, afficher la page protégée

    // Connexion à la base de données
    include '../Fonctions/bd.php';

    // Connexion aux fonctions de création d'un condamné
    include '../Fonctions/creerCondamne.php';
    // Connexion aux fonctions de création d'un detenu
    include '../Fonctions/creerDetention.php';


    $corbeille = corbeille();
    $corbeilleDetention = corbeilleDetention(); 

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Corbeille</title>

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
                    <li class="nav-item ">
                        <a href="../condamnation/listeCondamnes.php" class="nav-link">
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
                    <li class="nav-item menu-open">
                        <a href="../Fonctions/corbeille.php" class="nav-link active">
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
                            <h1>Les éléments supprimés</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="../condamnation/listeCondamnesLibres.php">
                                    </a></li>
                            </ol>
                        </div>
                    </div>
                </div><!-- /.container-fluid -->
            </section>

            <!-- Main content -->
            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">

                            <div class="card">
                                <div class="card-header p-2">
                                    <ul class="nav nav-pills">
                                        <li class="nav-item"><a class="nav-link active" href="#activity"
                                                data-toggle="tab">Condamnations</a></li>
                                        <li class="nav-item"><a class="nav-link" href="#timeline"
                                                data-toggle="tab">Detentions</a></li>

                                    </ul>
                                </div><!-- /.card-header -->
                                <div class="card-body">
                                    <div class="tab-content">
                                        <div class="active tab-pane" id="activity">
                                            <table id="example1" class="table table-bordered table-striped text-center">
                                                <thead>
                                                    <tr>
                                                        <th>Nom et Prénom</th>
                                                        <th>Grade</th>
                                                        <th>Corps</th>
                                                        <th>Infraction</th>
                                                        <th>Peine Prononcée</th>
                                                        <th>Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php foreach($corbeille as $result){?>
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

                                                            <a href="../condamnation/supprimerCondamnes.php?id=<?= $result['id_condamne'] ?>"
                                                                class="btn btn-danger">Supprimer définitivement</a>
                                                            <a href="../Fonctions/activite.php?id=<?= $result['id_condamne'] ?>"
                                                                class="btn btn-primary">Restaurer</a>

                                                        </td>
                                                    </tr>
                                                    <?php } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- /.tab-pane -->
                                        <div class="tab-pane" id="timeline">
                                            <!-- The timeline -->
                                            <div class="timeline timeline-inverse">
                                                <table id="example1"
                                                    class="table table-bordered table-striped text-center">
                                                    <thead>
                                                        <tr>
                                                            <th>Nom et Prénom</th>
                                                            <th>Grade</th>
                                                            <th>Corps</th>
                                                            <th>Infraction</th>
                                                            <th>categorie d'infraction</th>
                                                            <th>Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach($corbeilleDetention as $readCondamne){?>
                                                        <tr>
                                                            <td><?= $readCondamne['nomPrenoms'] ?></td>
                                                            <td><?= $readCondamne['grade'] ?>
                                                            </td>
                                                            <td><?= $readCondamne['unite'] ?></td>
                                                            <td><?= $readCondamne['infraction'] ?></td>
                                                            <td><?= $readCondamne['categorieInfraction'] ?></td>


                                                            <td>
                                                                <a href="../detentionPreventives/supprimerDetention.php?id=<?= $readCondamne['id_detention'] ?>"
                                                                    class="btn btn-danger">Supprimer définitivement</a>
                                                                <a href="../Fonctions/activiteDetention.php?id=<?= $readCondamne['id_detention'] ?>"
                                                                    class="btn btn-primary">Restaurer</a>
                                                            </td>
                                                        </tr>
                                                        <?php } ?>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                        <!-- /.tab-pane -->

                                    </div>
                                    <!-- /.tab-content -->
                                </div><!-- /.card-body -->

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