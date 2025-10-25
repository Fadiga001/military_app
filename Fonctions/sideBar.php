<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="../index3.php" class="nav-link">Accueil</a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">

        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-toggle="dropdown" href="#" id="compteDropdownLink">
                <img src="../dist/img/avatar3.png" class="img-circle mr-1" height="25" width="25">
                <span class="brand-text text-black"><?= $_SESSION['user'] ?></span>
            </a>
            <div class="dropdown-menu  dropdown-menu-right">
                <a href="../Fonctions/logout.php" class="dropdown-item">
                    <i class="fa fa-low-vision mr-2" aria-hidden="true"></i> Deconnexion
                </a>

            </div>
        </li>
    </ul>
</nav>
<!-- /.navbar -->