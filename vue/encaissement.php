<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "fiston");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Traitement des filtres
$where = "1=1";

if (!empty($_GET['percepteur_id'])) {
    $percepteur_id = intval($_GET['percepteur_id']);
    $where .= " AND e.percepteur_id = $percepteur_id";
}
if (!empty($_GET['depositaire_id'])) {
    $depositaire_id = intval($_GET['depositaire_id']);
    $where .= " AND e.depositaire_id = $depositaire_id";
}
if (!empty($_GET['champs_apostoliques_id'])) {
    $champ_id = intval($_GET['champs_apostoliques_id']);
    $where .= " AND e.champs_apostoliques_id = $champ_id";
}
if (!empty($_GET['date_debut']) && !empty($_GET['date_fin'])) {
    $debut = $conn->real_escape_string($_GET['date_debut']);
    $fin = $conn->real_escape_string($_GET['date_fin']);
    $where .= " AND e.date_operation BETWEEN '$debut' AND '$fin'";
}

// Récupération des encaissements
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

// Pour les listes déroulantes
$percepteurs = $conn->query("SELECT id, username  FROM user");
$depositaires = $conn->query("SELECT id, nomcomplet FROM depositaires");
$champs = $conn->query("SELECT id, nom FROM champs_apostoliques");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Encaissements</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: #f0f8ff;
    }
    
    .sidebar {
      position: fixed;
      top: 0; left: 0;
      height: 100vh;
      width: 250px;
      background: #0a2e49; /* Bleu foncé, charte bleu/noir */
      color: white;
      padding: 15px 20px;
      box-sizing: border-box;
      overflow-y: auto;
    }
    .sidebar h2 {
      font-weight: 700;
      font-size: 1.8rem;
      margin-bottom: 1rem;
      color: #7fdbff; /* bleu clair logo/texte */
      user-select: none;
    }
    .sidebar ul {
      padding-left: 0;
      list-style: none;
      margin: 0;
    }
    .sidebar ul li {
      margin-bottom: 10px;
    }
    .sidebar a {
      color: white;
      text-decoration: none;
      font-weight: 600;
      display: block;
      padding: 8px 12px;
      border-radius: 4px;
      transition: background-color 0.3s ease;
    }
    .sidebar a:hover, .sidebar a.active {
      background-color: #007bff; /* bleu vif sur hover */
      color: white;
    }
    .content {
      margin-left: 260px;
      padding: 20px;
    }
  </style>
</head>
<body>

<!-- ✅ Sidebar avec menu -->
<div class="sidebar">
  <?php include 'menu.php'; ?>
</div>

<!-- ✅ Contenu principal -->
<div class="content">
  <div class="container">
    <div class="bg-white p-4 rounded shadow-sm">

    <!-- ✅ Formulaire de filtre -->
    <form method="get" class="row g-3 mb-4">
      <div class="col-md-3">
        <label>Percepteur</label>
        <select name="percepteur_id" class="form-select">
          <option value="">Tous</option>
          <?php while ($p = $percepteurs->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>" <?= isset($_GET['percepteur_id']) && $_GET['percepteur_id'] == $p['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($p['username']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label>Depositaire</label>
        <select name="depositaire_id" class="form-select">
          <option value="">Tous</option>
          <?php while ($d = $depositaires->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>" <?= isset($_GET['depositaire_id']) && $_GET['depositaire_id'] == $d['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($d['nomcomplet']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label>Champ Apostolique</label>
        <select name="champs_apostoliques_id" class="form-select">
          <option value="">Tous</option>
          <?php while ($c = $champs->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>" <?= isset($_GET['champs_apostoliques_id']) && $_GET['champs_apostoliques_id'] == $c['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($c['nom']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="col-md-3">
        <label>Entre les dates</label>
        <div class="input-group">
          <input type="date" name="date_debut" class="form-control" value="<?= $_GET['date_debut'] ?? '' ?>" />
          <span class="input-group-text">et</span>
          <input type="date" name="date_fin" class="form-control" value="<?= $_GET['date_fin'] ?? '' ?>" />
        </div>
      </div>
      <div class="col-12 text-end">
        <a href="ajouter-encaissement.php" class="btn btn-primary">Ajouter</a>
       <a href="imprimer-encaissement.php?<?= http_build_query($_GET) ?>" class="btn btn-success" target="_blank">Imprimer</a>

        
        <button class="btn btn-primary">Rechercher</button>
        
        <a href="encaissement.php" class="btn btn-secondary">Réinitialiser</a>
      </div>
    </form>

    <!-- ✅ Tableau des encaissements -->
          <div class="table-responsive">
  <table class="table table-bordered table-hover align-middle">
    <thead class="table-primary text-center">
      <tr>
        <th>#</th>
        <th>Date</th>
        <th>Montant CDF</th>
        <th>Montant USD</th>
        <th>Effectif</th>
        <th>Percepteur</th>
        <th>Dépositaire</th>
        <th>Champ</th>
        <th colspan="2">Actions</th> <!-- ✅ Colspan = 2 car deux boutons -->
      </tr>
    </thead>
    <tbody>
    <?php
    $totalCDF = $totalUSD = 0;
    if ($result->num_rows > 0):
      while ($row = $result->fetch_assoc()):
        $totalCDF += $row['montantcdf'];
        $totalUSD += $row['montantusd'];
    ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['date_operation']) ?></td>
        <td class="text-end"><?= number_format($row['montantcdf'], 2, ',', ' ') ?></td>
        <td class="text-end"><?= number_format($row['montantusd'], 2, ',', ' ') ?></td>
        <td class="text-center"><?= $row['effectif'] ?></td>
        <td><?= htmlspecialchars($row['percepteur_nom']) ?></td>
        <td><?= htmlspecialchars($row['depositaire_nom']) ?></td>
        <td><?= htmlspecialchars($row['champ_nom']) ?></td>
        <td>
          <a href="editer-encaissement.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Éditer</a>
        </td>
        <td>
          <a href="recu_versement.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-primary">Reçu</a>
        </td>
      </tr>
    <?php endwhile; else: ?>
      <tr>
        <td colspan="10" class="text-center text-danger">Aucun encaissement trouvé.</td>
      </tr>
    <?php endif; ?>
    </tbody>
    <tfoot class="table-light">
      <tr>
        <th colspan="2" class="text-end">Total :</th>
        <th class="text-end"><?= number_format($totalCDF, 2, ',', ' ') ?> CDF</th>
        <th class="text-end"><?= number_format($totalUSD, 2, ',', ' ') ?> USD</th>
        <th colspan="6"></th>
      </tr>
    </tfoot>
  </table>
</div>


    </div>
  </div>
</div>

</body>
</html>
