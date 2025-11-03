<?php
// Connexion et récupération de l'encaissement
$conn = new mysqli("localhost", "root", "", "fiston");
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$res = $conn->query("
    SELECT e.*, u.username AS percepteur_nom, d.nomcomplet AS depositaire_nom, c.nom AS champ_nom
    FROM encaissements e
    JOIN user u ON e.percepteur_id = u.id
    JOIN depositaires d ON e.depositaire_id = d.id
    JOIN champs_apostoliques c ON e.champs_apostoliques_id = c.id
    WHERE e.id = $id
");

$recu = $res->fetch_assoc();
$codeRecu = "RC-2025-" . str_pad($recu['id'], 5, "0", STR_PAD_LEFT);
$date = date("d / m / Y", strtotime($recu['created_at'] ?? date("Y-m-d")));
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Reçu de Versement</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    .recu { border: 2px solid #333; padding: 20px; max-width: 700px; margin: auto; }
    .entete { display: flex; align-items: center; justify-content: space-between; }
    .logo { width: 100px; height: auto; }
    .titre { font-size: 20px; font-weight: bold; text-align: center; margin-top: 10px; }
    .section { margin-top: 20px; }
    .ligne { margin-bottom: 10px; }
    .footer { margin-top: 40px; display: flex; justify-content: space-between; }
    .signature { text-align: center; margin-top: 50px; }
    .code { font-size: 14px; color: #555; text-align: right; }
  </style>
</head>
<body>

<div class="recu">
  <div class="entete">
    <img src="../assets/2.jpg" class="logo" alt="Logo">
    <div class="code">Code Reçu : <strong><?= $codeRecu ?></strong></div>
  </div>

  <div class="titre">REÇU DE VERSEMENT</div>

  <div class="section">
    <div class="ligne">Nom du Dépositaire : <strong><?= htmlspecialchars($recu['depositaire_nom']) ?></strong></div>
    <div class="ligne">Champ Apostolique : <strong><?= htmlspecialchars($recu['champ_nom']) ?></strong></div>
    <div class="ligne">Montant Versé en CDF : <strong><?= number_format($recu['montantcdf'], 2, ',', ' ') ?> CDF</strong></div>
    <div class="ligne">Montant Versé en USD : <strong><?= number_format($recu['montantusd'], 2, ',', ' ') ?> USD</strong></div>
    <div class="ligne">Effectif : <strong><?= $recu['effectif'] ?></strong></div>
  </div>

  <div class="section">
    <div class="ligne">Fait à Kinshasa, le <strong><?= $date ?></strong></div>
  </div>

  <div class="footer">
    <div class="signature">
      <div>Signature du Percepteur</div>
      <br><br><br>
      <strong><?= htmlspecialchars($recu['percepteur_nom']) ?></strong>
    </div>
  </div>
</div>

</body>
</html>
