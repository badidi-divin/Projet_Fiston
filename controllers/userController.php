<?php

    // Inclure la base des données
    include '../model/connexion.php';

    if (isset($_POST['envoie'])) {
        $username=htmlspecialchars($_POST['username']);
        $mdp=md5(htmlspecialchars($_POST['mdp']));

        $requete="SELECT * FROM user WHERE username='$username' AND mdp='$mdp'";
        $req=$pdo->query($requete);

        // Vérification si l'utilisateur existe
        $verif=$req->rowcount();

        if ($verif==1) {
           $identifiants=$req->fetch();
           $_SESSION['usernma']=$identifiants['username'];
           $_SESSION['mdp']=$identifiants['mdp'];
           $_SESSION['role']=$identifiants['role'];
           header("location:tableau_de_bord.php");
        }else{
            $erreur="Nom d'utilisateur ou Mot de passe incorrects!!!!";
        }

    }