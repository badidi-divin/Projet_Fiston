<?php
// Connexion MySQL (ajuste avec tes infos)
$pdo = new PDO('mysql:host=127.0.0.1;dbname=fiston;charset=utf8mb4', 'root', '');

// Récupérer les dates de la requête GET, sinon null
$dateDebut = $_GET['date_debut'] ?? null;
$dateFin = $_GET['date_fin'] ?? null;

// Fonction pour valider la date au format YYYY-MM-DD
function validerDate($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

// Validation des dates (pour éviter injection ou erreurs)
if ($dateDebut && !validerDate($dateDebut)) {
    $dateDebut = null;
}
if ($dateFin && !validerDate($dateFin)) {
    $dateFin = null;
}

// Requêtes de comptage simples
$totalApotres = $pdo->query("SELECT COUNT(*) FROM apotres")->fetchColumn();
$totalChamps = $pdo->query("SELECT COUNT(*) FROM champs_apostoliques")->fetchColumn();
$totalDepositaires = $pdo->query("SELECT COUNT(*) FROM depositaires")->fetchColumn();

// Construire condition WHERE pour encaissements/decaissements selon dates
$whereEncaissements = '';
$whereDecaissements = '';
$params = [];

if ($dateDebut && $dateFin) {
    $whereEncaissements = " WHERE date_op >= :date_debut AND date_op <= :date_fin ";
    $whereDecaissements = " WHERE date_op >= :date_debut AND date_op <= :date_fin ";
    $params = ['date_debut' => $dateDebut, 'date_fin' => $dateFin];
} elseif ($dateDebut) {
    $whereEncaissements = " WHERE date_op >= :date_debut ";
    $whereDecaissements = " WHERE date_op >= :date_debut ";
    $params = ['date_debut' => $dateDebut];
} elseif ($dateFin) {
    $whereEncaissements = " WHERE date_op <= :date_fin ";
    $whereDecaissements = " WHERE date_op <= :date_fin ";
    $params = ['date_fin' => $dateFin];
}

// Préparer et exécuter la requête des totaux encaissements
$stmtEnc = $pdo->prepare("SELECT 
    COALESCE(SUM(montantcdf),0) AS cdf, 
    COALESCE(SUM(montantusd),0) AS usd 
    FROM encaissements $whereEncaissements");
$stmtEnc->execute($params);
$encaissements = $stmtEnc->fetch(PDO::FETCH_ASSOC);

// Préparer et exécuter la requête des totaux décaissements
$stmtDec = $pdo->prepare("SELECT 
    COALESCE(SUM(montantcdf),0) AS cdf, 
    COALESCE(SUM(montantusd),0) AS usd 
    FROM decaissements $whereDecaissements");
$stmtDec->execute($params);
$decaissements = $stmtDec->fetch(PDO::FETCH_ASSOC);

// Requête des encaissements par champ apostolique (avec filtrage date)
$sqlEncaissementsParChamp = "
    SELECT c.nom, 
    COALESCE(SUM(e.montantcdf),0) AS total_cdf, 
    COALESCE(SUM(e.montantusd),0) AS total_usd
    FROM encaissements e
    JOIN champs_apostoliques c ON e.champs_apostoliques_id = c.id
    ";
if ($whereEncaissements) {
    $sqlEncaissementsParChamp .= $whereEncaissements;
}
$sqlEncaissementsParChamp .= " GROUP BY c.nom";

$stmtChamp = $pdo->prepare($sqlEncaissementsParChamp);
$stmtChamp->execute($params);
$encaissementsParChamp = $stmtChamp->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Tableau de bord Apostolique</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background: #ecf6fb;
      margin: 0;
      font-family: "Segoe UI", sans-serif;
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

    main.content {
      margin-left: 250px;
      padding: 20px 30px 40px 30px;
      min-height: 100vh;
      box-sizing: border-box;
      background: #ecf6fb;
    }

    .card {
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border: none;
      border-radius: 6px;
    }
  </style>
</head>
<body>
  <?php
    include 'menu.php';
  ?>
  <main class="content">

  <div class="d-flex justify-content-between align-items-start mb-3">
    <h1 class="mb-0">Tableau de bord de Statistiques des Ofrandes</h1>
    <img src="../assets/2.jpg" width="80px" height="80px" alt="Logo" style="object-fit: contain;">
  </div>
    <!-- Formulaire de filtre de date -->
    <form method="GET" class="row g-3 align-items-end mb-4">
      <div class="col-auto">
        <label for="date_debut" class="form-label">Date début</label>
        <input type="date" id="date_debut" name="date_debut" class="form-control" value="<?= htmlspecialchars($dateDebut ?? '') ?>" />
      </div>
      <div class="col-auto">
        <label for="date_fin" class="form-label">Date fin</label>
        <input type="date" id="date_fin" name="date_fin" class="form-control" value="<?= htmlspecialchars($dateFin ?? '') ?>" />
      </div>
      <div class="col-auto">
        <button type="submit" class="btn btn-primary">Filtrer</button>
      </div>
      <div class="col-auto">
        <a href="?" class="btn btn-secondary">Réinitialiser</a>
      </div>
    </form>
    
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card p-3 bg-primary text-white">
          <h5>Apôtres</h5>
          <h3><?= $totalApotres ?></h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3 bg-success text-white">
          <h5>Champs Apostoliques</h5>
          <h3><?= $totalChamps ?></h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3 bg-warning text-dark">
          <h5>Dépositaires</h5>
          <h3><?= $totalDepositaires ?></h3>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card p-3 bg-info text-white">
          <h5>Encaissements (CDF)</h5>
          <h3><?= number_format($encaissements['cdf'], 0, ',', ' ') ?></h3>
          <small>USD: <?= number_format($encaissements['usd'], 2, ',', ' ') ?></small>
        </div>
      </div>
      <div class="col-md-3 mt-3">
        <div class="card p-3 bg-danger text-white">
          <h5>Décaissements (CDF)</h5>
          <h3><?= number_format($decaissements['cdf'], 0, ',', ' ') ?></h3>
          <small>USD: <?= number_format($decaissements['usd'], 2, ',', ' ') ?></small>
        </div>
      </div>
    </div>

    <h2 class="mt-5 mb-3">Encaissements par champ apostolique</h2>
    <table class="table table-striped table-bordered">
      <thead class="table-dark">
        <tr>
          <th>Champ apostolique</th>
          <th>Montant (CDF)</th>
          <th>Montant (USD)</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($encaissementsParChamp as $row): ?>
        <tr>
          <td><?= htmlspecialchars($row['nom']) ?></td>
          <td><?= number_format($row['total_cdf'], 0, ',', ' ') ?></td>
          <td><?= number_format($row['total_usd'], 2, ',', ' ') ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>

</body>
</html>
