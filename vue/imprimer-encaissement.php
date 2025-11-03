<?php
$conn = new mysqli("localhost", "root", "", "fiston");
if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// Filtres
$where = "1=1";
if (!empty($_GET['percepteur_id'])) {
    $where .= " AND e.percepteur_id = " . intval($_GET['percepteur_id']);
}
if (!empty($_GET['depositaire_id'])) {
    $where .= " AND e.depositaire_id = " . intval($_GET['depositaire_id']);
}
if (!empty($_GET['champs_apostoliques_id'])) {
    $where .= " AND e.champs_apostoliques_id = " . intval($_GET['champs_apostoliques_id']);
}
if (!empty($_GET['date_debut']) && !empty($_GET['date_fin'])) {
    $debut = $conn->real_escape_string($_GET['date_debut']);
    $fin = $conn->real_escape_string($_GET['date_fin']);
    $where .= " AND e.date_operation BETWEEN '$debut' AND '$fin'";
}

// Données
$sql = "
    SELECT e.*, u.username AS percepteur_nom, d.nomcomplet AS depositaire_nom, c.nom AS champ_nom
    FROM encaissements e
    JOIN user u ON e.percepteur_id = u.id
    JOIN depositaires d ON e.depositaire_id = d.id
    JOIN champs_apostoliques c ON e.champs_apostoliques_id = c.id
    WHERE $where
    ORDER BY e.date_operation DESC
";
$result = $conn->query($sql);

// Totaux
$totalCDF = $totalUSD = 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>État d'Encaissements</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 40px; }
    h2 { text-align: center; margin-bottom: 30px; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td {
      border: 1px solid #444;
      padding: 8px;
      text-align: center;
      font-size: 13px;
    }
    th {
      background-color: #e0e0e0;
    }
    .totaux {
      font-weight: bold;
      background-color: #f9f9f9;
    }
    .btn-print {
      text-align: right;
      margin-bottom: 20px;
    }
    .btn-print button {
      padding: 10px 20px;
      background: #0a2e49;
      color: white;
      border: none;
      cursor: pointer;
      font-size: 14px;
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

<h2>État des Encaissements</h2>

<table>
  <thead>
    <tr>
      <th>#</th>
      <th>Date</th>
      <th>Montant CDF</th>
      <th>Montant USD</th>
      <th>Effectif</th>
      <th>Percepteur</th>
      <th>Dépositaire</th>
      <th>Champ</th>
    </tr>
  </thead>
  <tbody>
    <?php if ($result->num_rows > 0): $i = 1; ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <?php
          $totalCDF += $row['montantcdf'];
          $totalUSD += $row['montantusd'];
        ?>
        <tr>
          <td><?= $i++ ?></td>
          <td><?= htmlspecialchars($row['date_operation']) ?></td>
          <td><?= number_format($row['montantcdf'], 2, ',', ' ') ?></td>
          <td><?= number_format($row['montantusd'], 2, ',', ' ') ?></td>
          <td><?= $row['effectif'] ?></td>
          <td><?= htmlspecialchars($row['percepteur_nom']) ?></td>
          <td><?= htmlspecialchars($row['depositaire_nom']) ?></td>
          <td><?= htmlspecialchars($row['champ_nom']) ?></td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="8" class="text-danger">Aucun encaissement trouvé.</td></tr>
    <?php endif; ?>
  </tbody>
  <tfoot>
    <tr class="totaux">
      <td colspan="2">Totaux</td>
      <td><?= number_format($totalCDF, 2, ',', ' ') ?> CDF</td>
      <td><?= number_format($totalUSD, 2, ',', ' ') ?> USD</td>
      <td colspan="4"></td>
    </tr>
  </tfoot>
</table>

</body>
</html>
