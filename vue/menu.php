<?php
$currentPage = basename($_SERVER['PHP_SELF']); // ex: "tableau_de_bord.php"
?>
<style>
nav.sidebar a.active {
    background-color: #007bff; /* couleur bleue */
    color: white;
    font-weight: bold;
    border-radius: 4px;
}
.sidebar a i {
  margin-right: 8px;
}

</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<nav class="sidebar" role="navigation" aria-label="Menu principal">
  <div align="center">
    <img src="../assets/2.jpg" width="80px" height="80px" alt="">
  </div><br/>

  <a href="tableau_de_bord.php" class="<?= ($currentPage == 'tableau_de_bord.php') ? 'active' : '' ?>">
    <i class="fas fa-tachometer-alt"></i> Tableau de Bord
  </a>

  <a href="champapostolique.php" class="<?= ($currentPage == 'champapostolique.php') ? 'active' : '' ?>">
    <i class="fas fa-church"></i> Champ apostolique
  </a>

  <a href="apotre.php" class="<?= ($currentPage == 'apotre.php') ? 'active' : '' ?>">
    <i class="fas fa-user-tie"></i> Apôtre
  </a>

  <a href="depositaire.php" class="<?= ($currentPage == 'depositaire.php') ? 'active' : '' ?>">
    <i class="fas fa-people-carry"></i> Dépositaire
  </a>

  <a href="percepteur.php" class="<?= ($currentPage == 'percepteur.php') ? 'active' : '' ?>">
    <i class="fas fa-user-check"></i> Percepteur
  </a>

  <a href="encaissement.php" class="<?= ($currentPage == 'encaissement.php') ? 'active' : '' ?>">
    <i class="fas fa-cash-register"></i> Encaissement
  </a>

  <a href="decaissement.php" class="<?= ($currentPage == 'decaissement.php') ? 'active' : '' ?>">
    <i class="fas fa-hand-holding-usd"></i> Décaissement
  </a>

  <a href="logout.php">
    <i class="fas fa-sign-out-alt"></i> Déconnexion
  </a>
</nav>
