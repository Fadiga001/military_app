<?php 
include '../Fonctions/session.php';
// Connexion à la base de données
include '../Fonctions/bd.php';

// Connexion aux fonctions de création d'un condamné
include '../Fonctions/creerCondamne.php';

//Recuperation des informations d'un condamné
$result = $conn->query("SELECT * FROM condamnation WHERE id_condamne = '".$_GET['id']."'")->fetch();

include '../Fonctions/dateLiberationCondamnes.php';

// Calcul des dates de notification
$unMoisAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 month')));
$deuxSemaineAvant = strtotime(date("d-m-Y", strtotime($liberte.'-2 week')));
$uneSemaineAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 week')));
$unJourAvant = strtotime(date("d-m-Y", strtotime($liberte.'-1 days')));

if ($toDay < $dateDeLiberation) {
    if ($toDay >= $unMoisAvant && $toDay < $deuxSemaineAvant) {
        $msgDecompte = "Un mois avant la date de mise en liberté prévue pour le : ".$liberte;
    } elseif ($toDay >= $deuxSemaineAvant && $toDay < $uneSemaineAvant) {
        $msgDecompte = "Deux semaines avant la date de mise en liberté prévue pour le : ".$liberte;
    } elseif ($toDay >= $uneSemaineAvant && $toDay < $unJourAvant) {
        $msgDecompte = "Une semaine avant la date de mise en liberté prévue pour le : ".$liberte;
    } elseif ($toDay == $unJourAvant) {
        $msgDecompte = "Un jour avant la date de mise en liberté prévue pour le : ".$liberte;
    } else {
        $msgDecompte = "Date de mise en liberté prévue pour le : ".$liberte;
    }
} else {
    $msgLib = "Etat de libération : EN LIBERTE !!";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $query = $conn->prepare('UPDATE condamnation SET isLibre=? WHERE id_condamne=?');
    $query->execute([1, $_GET['id']]);
    $m_succes = "<div class=\"error-box\" style='color: green'><span class=\"fas fa-exclamation-circle\"></span>Informations validées avec succès</div>";
    header("location: ../condamnation/listeCondamnesLibres.php");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard | Détails</title>
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../dist/css/adminlte.min.css">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        <?php include '../Fonctions/sideBar.php'; ?>
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <?php include '../Fonctions/avatar.php'; ?>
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
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                    data-accordion="false">
                    <li class="nav-item">
                        <a href="../index3.php" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item menu-open">
                        <a href="../condamnation/listeCondamnes.php" class="nav-link active">
                            <i class="nav-icon fas fa-copy"></i>
                            <p>Condamnations</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../detentionPreventives/listeDetentions.php" class="nav-link">
                            <i class="nav-icon fas fa-tree"></i>
                            <p>Détentions</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="../Fonctions/corbeille.php" class="nav-link">
                            <i class="nav-icon fas fa-trash"></i>
                            <p>Corbeille</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </aside>

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Informations Personnelles</h1>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-right">
                                <li class="breadcrumb-item"><a href="../condamnation/listeCondamnes.php">Retour</a></li>
                            </ol>
                        </div>
                    </div>
                </div>
            </section>

            <?php if (isset($msgDecompte)) { ?>
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <div class="card card-danger">
                                <div class="card-header">
                                    <h3 class="card-title">Notification</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-card-widget="remove"><i
                                                class="fas fa-times"></i></button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h4 class="text-danger"><?= $msgDecompte ?></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <?php } ?>

            <?php if (isset($msgLib) && $result['isLibre'] == 0) { ?>
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-md-12">
                            <div class="card card-success">
                                <div class="card-header">
                                    <h3 class="card-title">Notification</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-card-widget="remove"><i
                                                class="fas fa-times"></i></button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h4 class="text-success"><?= $msgLib ?></h4>
                                    <form action="#" method="POST">
                                        <button type="submit" class="btn btn-primary">Valider la libération</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <?php } ?>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card card-primary card-outline">
                                <div class="card-body box-profile">
                                    <div class="text-center">
                                        <img class="profile-user-img img-fluid img-circle" src="../dist/img/avatar.png"
                                            alt="User profile picture">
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
                                        <li class="list-group-item">
                                            <b>Lieu de Détention</b> <a
                                                class="float-right"><?= $result['lieuDetention'] ?></a>
                                        </li>
                                        <li class="list-group-item">
                                            <b>Date d'ordonnance en mise en liberté</b> <a
                                                class="float-right"><?= $result['dateLibreMandat'] ?></a>
                                        </li>
                                    </ul>
                                    <a href="../condamnation/modifierCondamnes.php?id=<?= $result['id_condamne'] ?>"
                                        class="btn btn-primary btn-block"><b>Modifier</b></a>
                                    <a href="../condamnation/supprimerCondamnes.php?id=<?= $result['id_condamne'] ?>"
                                        class="btn btn-danger btn-block"><b>Supprimer</b></a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="card card-primary">
                                <div class="card-header">
                                    <h3 class="card-title">A propos du detenu</h3>
                                </div>
                                <div class="card-body">
                                    <strong><i class="fas fa-book mr-1"></i> Peine prononcée</strong>
                                    <p class="text-muted"><?= $result['peinePrononcee'] ?> <?= $result['naturePeine'] ?>
                                    </p>
                                    <hr>
                                    <strong><i class="fas fa-map-marker-alt mr-1"></i> Observation</strong>
                                    <p class="text-muted"><?= $result['observation'] ?></p>
                                    <hr>
                                    <strong><i class="fas fa-pencil-alt mr-1"></i> Date de jugement</strong>
                                    <p class="text-muted"><?= $result['dateJugement'] ?></p>
                                    <hr>
                                    <strong><i class="far fa-file-alt mr-1"></i> Date OIP</strong>
                                    <p class="text-muted"><?= $result['dateOIP'] ?></p>
                                    <hr>
                                    <strong><i class="far fa-file-alt mr-1"></i> Date OMLP</strong>
                                    <p class="text-muted"><?= $result['dateOMLP'] ?></p>
                                    <hr>
                                    <strong><i class="far fa-file-alt mr-1"></i> Date de mandat de dépôt</strong>
                                    <p class="text-muted"><?= $result['dateMandatDepot'] ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <aside class="control-sidebar control-sidebar-dark"></aside>
    </div>

    <script src="../plugins/jquery/jquery.min.js"></script>
    <script src="../plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../dist/js/adminlte.min.js"></script>
    <script src="../dist/js/demo.js"></script>
</body>

</html>