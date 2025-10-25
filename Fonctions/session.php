<?php
  session_start();

  // Vérification de l'authentification
  if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
      header('Location: index.php');
      exit();
  }
?>