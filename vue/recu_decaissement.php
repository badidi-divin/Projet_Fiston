<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "fiston");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Récupérer l'ID du décaissement depuis l'URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$res = $conn->query("SELECT * FROM decaissements WHERE id = $id");

$decaissement = $res->fetch_assoc();
if (!$decaissement) {
    die("Décaissement introuvable.");
}

// Génération du code bon de décaissement
$codeBon = "BD-2025-" . str_pad($decaissement['id'], 5, "0", STR_PAD_LEFT);

// Formatage de la date
$date = date("d / m / Y", strtotime($decaissement['date_operation'] ?? date("Y-m-d")));

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Bon de Décaissement</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    .bon { border: 2px solid #333; padding: 20px; max-width: 700px; margin: auto; }
    .entete { display: flex; align-items: center; justify-content: space-between; }
    .logo { width: 100px; height: auto; }
    .titre { font-size: 22px; font-weight: bold; text-align: center; margin-top: 10px; text-transform: uppercase; }
    .section { margin-top: 20px; }
    .ligne { margin-bottom: 10px; font-size: 16px; }
    .footer { margin-top: 40px; display: flex; justify-content: space-between; }
    .signature { text-align: center; margin-top: 50px; }
    .code { font-size: 14px; color: #555; text-align: right; }
  </style>
</head>
<body>

<div class="bon">
  <div class="entete">
    <img src="../assets/2.jpg" class="logo" alt="Logo">
    <div class="code">Code Bon : <strong><?= $codeBon ?></strong></div>
  </div>

  <div class="titre">BON DE DÉCAISSEMENT</div>

  <div class="section">
    <div class="ligne"><strong>Montant Décaisser en CDF :</strong> <?= number_format($decaissement['montantcdf'], 2, ',', ' ') ?> CDF</div>
    <div class="ligne"><strong>Montant Décaisser en USD :</strong> <?= number_format($decaissement['montantusd'], 2, ',', ' ') ?> USD</div>
    <div class="ligne"><strong>Motif :</strong> <?= htmlspecialchars($decaissement['motif']) ?></div>
    <div class="ligne"><strong>Bénéficiaire :</strong> <?= htmlspecialchars($decaissement['beneficiere'] ?? 'Non spécifié') ?></div>
  </div>

  <div class="section">
    <div class="ligne">Fait à Kinshasa, le <strong><?= $date ?></strong></div>
  </div>

  <div class="footer">
    <div class="signature">
      <div>Signature du Bénéficiaire</div>
      <br><br><br>
      <strong><?= htmlspecialchars($decaissement['beneficiere'] ?? '') ?></strong>
    </div>

    <div class="signature">
      <div>Signature de l'Autorité</div>
      <br><br><br>
      <strong>___________________</strong>
    </div>
  </div>
</div>

</body>
</html>
