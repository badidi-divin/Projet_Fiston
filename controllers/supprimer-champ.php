<?php
    include '../model/connexion.php';

    $id=$_GET['id'];

    $requete="DELETE FROM champs_apostoliques WHERE id='$id'";
    $req=$pdo->query($requete);

    header("location:".$_SERVER['HTTP_REFERER']);