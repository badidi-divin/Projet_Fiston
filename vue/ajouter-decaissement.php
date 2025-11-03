<?php
// Connexion à la base de données (à adapter)
$host = "localhost";
$user = "root";
$password = "";
$dbname = "fiston"; // Remplace par le vrai nom de ta BDD

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Échec de connexion à la base de données : " . $conn->connect_error);
}

$successMessage = "";
$errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $montantcdf = floatval($_POST["montantcdf"]);
    $montantusd = floatval($_POST["montantusd"]);
    $motif = trim($_POST["motif"]);
    $beneficiere = trim($_POST["beneficiere"]);

    // Étape 1 : Total encaissements CDF
    $resEnc = $conn->query("SELECT SUM(montantcdf) as totalEncaisse FROM encaissements");
    $rowEnc = $resEnc->fetch_assoc();
    $totalEncaisse = $rowEnc['totalEncaisse'] ?? 0;

    // Étape 2 : Total décaissements CDF
    $resDec = $conn->query("SELECT SUM(montantcdf) as totalDecaisse FROM decaissements");
    $rowDec = $resDec->fetch_assoc();
    $totalDecaisse = $rowDec['totalDecaisse'] ?? 0;

    // Étape 3 : Trésorerie disponible
    $disponible = $totalEncaisse - $totalDecaisse;

    // Étape 4 : Vérification
    if ($montantcdf > $disponible) {
        $errorMessage = "❌ Décaissement impossible : le montant demandé ($montantcdf CDF) dépasse le montant disponible ($disponible CDF).";
    } else {
        // Insertion autorisée
        $stmt = $conn->prepare("INSERT INTO decaissements (montantcdf, montantusd, motif, beneficiere) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ddss", $montantcdf, $montantusd, $motif, $beneficiere);
        if ($stmt->execute()) {
            $successMessage = "✅ Décaissement enregistré avec succès.";
        } else {
            $errorMessage = "Erreur SQL : " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ajouter un Décaissement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card p-4 shadow-sm">
    <h3 class="text-center text-primary mb-4">Ajouter un Décaissement</h3>

    <?php if (!empty($successMessage)) : ?>
        <div class="alert alert-success"><?= $successMessage ?></div>
    <?php endif; ?>

    <?php if (!empty($errorMessage)) : ?>
        <div class="alert alert-danger"><?= $errorMessage ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Montant CDF:</label>
            <input type="number" name="montantcdf" step="0.01" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Montant USD:</label>
            <input type="number" name="montantusd" step="0.01" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Motif:</label>
            <input type="text" name="motif" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Bénéficiaire:</label>
            <input type="text" name="beneficiere" class="form-control">
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-primary">Enregistrer le décaissement</button>
            <a href="decaissement.php" class="btn btn-success">Retour</a>
        </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
