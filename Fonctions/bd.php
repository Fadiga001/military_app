<?php 
    header("Content-Type: text/html; default-character-set=utf8"); 
        $dsn='mysql:host=localhost;dbname=detenusMilitaires';
        $user='root';
        $password='';
    
    try {

        // Vérifier la connexion
        $conn= new PDO($dsn,$user,$password);
        $conn->exec('SET NAMES utf8');
    } catch (\Throwable $th) {
        throw $th;
    }


?>