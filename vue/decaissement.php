<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "fiston");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Traitement du filtre par date
$where = "1=1";
if (!empty($_GET['date_debut']) && !empty($_GET['date_fin'])) {
    $debut = $conn->real_escape_string($_GET['date_debut']);
    $fin = $conn->real_escape_string($_GET['date_fin']);
    $where .= " AND date_operation BETWEEN '$debut' AND '$fin'";
}

// Récupération des décaissements
$sql = "SELECT * FROM decaissements WHERE $where ORDER BY date_operation DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>Décaissements</title>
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
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <?php include 'menu.php'; ?>
</div>

<!-- Contenu principal -->
<div class="content">
  <div class="container py-4">
    <div class="bg-white p-4 rounded shadow">

      <!-- Titre -->
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Liste des Décaissements</h4>
        <a href="ajouter-decaissement.php" class="btn btn-success">
          <i class="bi bi-plus-circle"></i> Ajouter
        </a>
      </div>

      <!-- Formulaire de filtre -->
      <form method="get" class="row gy-2 gx-3 align-items-end mb-4">
        <div class="col-md-4">
          <label for="date_debut" class="form-label">Date de début</label>
          <input type="date" name="date_debut" id="date_debut" class="form-control" value="<?= $_GET['date_debut'] ?? '' ?>">
        </div>
        <div class="col-md-4">
          <label for="date_fin" class="form-label">Date de fin</label>
          <input type="date" name="date_fin" id="date_fin" class="form-control" value="<?= $_GET['date_fin'] ?? '' ?>">
        </div>
        <div class="col-md-4 d-flex gap-2">
          <button type="submit" class="btn btn-primary w-100">
            <i class="bi bi-search"></i> Rechercher
          </button>
          <a href="decaissement.php" class="btn btn-outline-secondary w-100">
            <i class="bi bi-arrow-repeat"></i> Réinitialiser
          </a>
          <a href="imprimer-decaissement.php" class="btn btn-outline-dark w-100" target="_blank">
            <i class="bi bi-printer"></i> Imprimer
          </a>
        </div>
      </form>

      <!-- Tableau des décaissements -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle text-center">
          <thead class="table-danger">
            <tr>
              <th>#</th>
              <th>Date</th>
              <th>Montant CDF</th>
              <th>Montant USD</th>
              <th>Motif</th>
              <th>Bénéficiaire</th>
              <th>Actions</th>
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
              <td><?= htmlspecialchars($row['motif']) ?></td>
              <td><?= htmlspecialchars($row['beneficiere']) ?></td>
              <td>
                <a href="editer-decaissement.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-success me-1">
                  <i class="bi bi-pencil-square"></i>Editer
                </a>
                <a href="recu_decaissement.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary">
                  <i class="bi bi-receipt-cutoff"></i>Reçu
                </a>
              </td>
            </tr>
            <?php endwhile; else: ?>
            <tr>
              <td colspan="7" class="text-danger">Aucun décaissement trouvé.</td>
            </tr>
            <?php endif; ?>
          </tbody>
          <tfoot class="table-light fw-bold">
            <tr>
              <td colspan="2" class="text-end">Total :</td>
              <td class="text-end"><?= number_format($totalCDF, 2, ',', ' ') ?> CDF</td>
              <td class="text-end"><?= number_format($totalUSD, 2, ',', ' ') ?> USD</td>
              <td colspan="3"></td>
            </tr>
          </tfoot>
        </table>
      </div>

    </div>
  </div>
</div>


</body>
</html>
