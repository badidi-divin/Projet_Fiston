<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "fiston");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Requête pour récupérer tous les décaissements triés par date décroissante
$res = $conn->query("SELECT * FROM decaissements ORDER BY date_operation DESC");
if (!$res) {
    die("Erreur dans la requête : " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Liste des Décaissements</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #333; padding: 8px; text-align: left; font-size: 14px; }
    th { background-color: #f2f2f2; }
    h2 { text-align: center; margin-bottom: 20px; }
    .btn-print { margin: 20px 0; text-align: right; }
    .btn-print button {
      background-color: #4CAF50; color: white;
      padding: 10px 20px; border: none; cursor: pointer;
    }
    @media print {
      .btn-print { display: none; }
    }
  </style>
</head>
<body>

<div class="btn-print">
  <button onclick="window.print()">🖨️ Imprimer</button>
</div>

<h2>Liste des Décaissements</h2>

<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Code Décaissement</th>
      <th>Motif</th>
      <th>Bénéficiaire</th>
      <th>Montant (CDF)</th>
      <th>Montant (USD)</th>
      <th>Date</th>
    </tr>
  </thead>
  <tbody>
    <?php $i = 1; while ($row = $res->fetch_assoc()): ?>
    <tr>
      <td><?= $i++ ?></td>
      <td>DC-2025-<?= str_pad($row['id'], 5, "0", STR_PAD_LEFT) ?></td>
      <td><?= htmlspecialchars($row['motif']) ?></td>
      <td><?= htmlspecialchars($row['beneficiere'] ?? '-') ?></td>
      <td><?= number_format($row['montantcdf'], 2, ',', ' ') ?> CDF</td>
      <td><?= number_format($row['montantusd'], 2, ',', ' ') ?> USD</td>
      <td><?= date("d/m/Y", strtotime($row['date_operation'])) ?></td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

</body>
</html>
