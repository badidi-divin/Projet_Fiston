<?php
$host = "localhost";
$user = "root";
$password = "";
$dbname = "fiston";
$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Échec de connexion : " . $conn->connect_error);
}

$successMessage = "";
$errorMessage = "";

// Récupération des données existantes
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM decaissements WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $decaissement = $result->fetch_assoc();
    if (!$decaissement) {
        die("Décaissement non trouvé.");
    }
} else {
    die("ID non fourni.");
}

// Traitement de la mise à jour
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $montantcdf = floatval($_POST["montantcdf"]);
    $montantusd = floatval($_POST["montantusd"]);
    $motif = trim($_POST["motif"]);
    $beneficiere = trim($_POST["beneficiere"]);

    $sqlUpdate = "UPDATE decaissements SET montantcdf = ?, montantusd = ?, motif = ?, beneficiere = ? WHERE id = ?";
    $stmtUpdate = $conn->prepare($sqlUpdate);
    $stmtUpdate->bind_param("ddssi", $montantcdf, $montantusd, $motif, $beneficiere, $id);

    if ($stmtUpdate->execute()) {
        $successMessage = "✅ Modification réussie.";
    } else {
        $errorMessage = "Erreur lors de la mise à jour : " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Décaissement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card p-4 shadow-sm">
        <h3 class="text-center text-warning mb-4">Modifier un Décaissement</h3>

        <?php if ($successMessage): ?>
            <div class="alert alert-success"><?= $successMessage ?></div>
        <?php endif; ?>

        <?php if ($errorMessage): ?>
            <div class="alert alert-danger"><?= $errorMessage ?></div>
        <?php endif; ?>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Montant CDF :</label>
                <input type="number" name="montantcdf" step="0.01" class="form-control" value="<?= $decaissement['montantcdf'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Montant USD :</label>
                <input type="number" name="montantusd" step="0.01" class="form-control" value="<?= $decaissement['montantusd'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Motif :</label>
                <input type="text" name="motif" class="form-control" value="<?= $decaissement['motif'] ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Bénéficiaire :</label>
                <input type="text" name="beneficiere" class="form-control" value="<?= $decaissement['beneficiere'] ?>">
            </div>

            <div class="text-center">
                <button type="submit" class="btn btn-warning">Modifier</button>
                <a href="decaissement.php" class="btn btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</body>
</html>
