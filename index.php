<?php
  session_start();

  include 'Fonctions/bd.php';
  //connexion script

  // Vérification de la soumission du formulaire
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // Récupération des données du formulaire
      $utilisateur = $_POST['utilisateur'];
      $motDePasse = $_POST['motDePasse'];

      $user = $conn->query(" SELECT username, password FROM user WHERE username ='".$utilisateur."'"); 
      $user=$user->fetch();
      //Vérification des champs vides
      if(!$user){
        $messageErreur = 'Nom d\'utilisateur incorrect.';
      }else{
        // Vérification des informations d'authentification
          if ($motDePasse == $user['password']) {
            // Authentification réussie, rediriger vers la page protégée
            $_SESSION['user'] = $utilisateur;
            header('Location: index3.php');
            exit();
          } else {
              $messageErreur = 'Mot de passe incorrect.';
          }
      }
  }
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard | Accueil</title>

    <!-- Google Font: Source Sans Pro -->
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback"
    />
    <!-- Font Awesome -->
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css" />
    <!-- icheck bootstrap -->
    <link
      rel="stylesheet"
      href="plugins/icheck-bootstrap/icheck-bootstrap.min.css"
    />
    <!-- Theme style -->
    <link rel="stylesheet" href="dist/css/adminlte.min.css" />
  </head>
  <body class="hold-transition login-page">
    <div class="login-box">
      <!-- /.login-logo -->
      <div class="card card-outline card-primary">
        <div class="card-header text-center">
          <a href="index2.html" class="h1">Administration</a>
        </div>
        <div class="card-body">
          <p class="login-box-msg">
            Connectez-vous pour démarrer votre session
          </p>

          <?php
            if (isset($messageErreur)) {
                echo '<p style="color: red;">' . $messageErreur . '</p>';
            }
          ?>

          <form action="#" method="post">
            <div class="input-group mb-3">
              <input
                type="text"
                class="form-control"
                name="utilisateur"
                placeholder="Nom d'utilisateur"
                required
              />
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-user"></span>
                </div>
              </div>
            </div>
            <div class="input-group mb-3">
              <input
                type="password"
                class="form-control"
                name="motDePasse"
                placeholder="Password"
                required
              />
              <div class="input-group-append">
                <div class="input-group-text">
                  <span class="fas fa-lock"></span>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-12">
                <button type="submit" name="valider" class="btn btn-primary btn-block">
                  Se connecter
                </button>
              </div>
            </div>
          </form>
        </div>
        <!-- /.card-body -->
      </div>
      <!-- /.card -->
    </div>
    <!-- /.login-box -->

    <!-- jQuery -->
    <script src="plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- AdminLTE App -->
    <script src="dist/js/adminlte.min.js"></script>
  </body>
</html>
