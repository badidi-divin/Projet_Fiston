<?php   
    include '../controllers/userController.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(to right, #ffffff, #d0eaff);
      font-family: 'Segoe UI', sans-serif;
    }

    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-box {
      background-color: #d0eaff; /* fond bleu ciel */
      border-radius: 16px;
      padding: 40px;
      box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
      width: 100%;
      max-width: 400px;
    }

    .form-label {
      color: #000;
      font-weight: 600;
    }

    .form-control {
      border-radius: 8px;
    }

    .btn-login {
      background-color: #000; /* bouton noir */
      color: #fff;
      font-weight: bold;
      border-radius: 8px;
      transition: 0.3s ease-in-out;
    }

    .btn-login:hover {
      background-color: #333;
    }

    .login-title {
      text-align: center;
      color: #000;
      font-size: 24px;
      margin-bottom: 20px;
    }
  </style>
</head>
<body>

  <div class="login-container">
    <div class="login-box">
      <div align="center">
      <img src="../assets/2.jpg" width="80px" height="80px" alt="">
      </div>
      <h2 class="login-title">Connexion</h2>
      <?php

            if (isset($erreur)) {?>
                <div class="alert alert-danger">
                    <?php echo $erreur; ?>
                </div>
            <?php }
        ?>
      <form method="post" action="">
        <div class="mb-3">
          <label for="username" class="form-label">Nom d'utilisateur</label>
          <input type="text" name="username" class="form-control" id="username" placeholder="Entrez votre nom d'utilisateur" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <input type="password" name="mdp" class="form-control" id="password" placeholder="Entrez votre mot de passe" required>
        </div>
        <div class="d-grid">
          <button type="submit" class="btn btn-login" name="envoie">Se connecter</button>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
