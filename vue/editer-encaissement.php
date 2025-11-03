<?php
$conn = new mysqli("localhost", "root", "", "fiston");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

$successMessage = "";
$errorMessage = "";

// Récupération des listes déroulantes
$percepteurs = $conn->query("SELECT id, username FROM user ORDER BY username ASC");
$depositaires = $conn->query("SELECT id, nomcomplet FROM depositaires ORDER BY nomcomplet ASC");
$champs = $conn->query("SELECT id, nom FROM champs_apostoliques ORDER BY nom ASC");

// Vérification si ID fourni pour modification
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$dataToEdit = null;

if ($id > 0) {
    $res = $conn->query("SELECT * FROM encaissements WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $dataToEdit = $res->fetch_assoc();
    } else {
        $errorMessage = "Encaissement introuvable.";
    }
} else {
    $errorMessage = "ID non spécifié.";
}

// Traitement de la modification
if ($_SERVER["REQUEST_METHOD"] === "POST" && $dataToEdit) {
    $montantcdf = floatval($_POST["montantcdf"]);
    $montantusd = floatval($_POST["montantusd"]);
    $effectif = intval($_POST["effectif"]);
    $percepteur_id = intval($_POST["percepteur_id"]);
    $depositaire_id = intval($_POST["depositaire_id"]);
    $champs_apostoliques_id = intval($_POST["champs_apostoliques_id"]);

    if ($montantcdf >= 0 && $montantusd >= 0 && $effectif >= 0 && $percepteur_id && $depositaire_id && $champs_apostoliques_id) {
        $stmt = $conn->prepare("UPDATE encaissements SET montantcdf=?, montantusd=?, effectif=?, percepteur_id=?, depositaire_id=?, champs_apostoliques_id=? WHERE id=?");
        $stmt->bind_param("ddiiiii", $montantcdf, $montantusd, $effectif, $percepteur_id, $depositaire_id, $champs_apostoliques_id, $id);
        if ($stmt->execute()) {
            $successMessage = "Encaissement modifié avec succès.";
            // Optionnel : recharger les données mises à jour
            $res = $conn->query("SELECT * FROM encaissements WHERE id = $id");
            $dataToEdit = $res->fetch_assoc();
        } else {
            $errorMessage = "Erreur lors de la modification.";
        }
        $stmt->close();
    } else {
        $errorMessage = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Modifier Encaissement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card p-4 shadow">

    <h3 class="text-center text-primary mb-4">Modifier un Encaissement</h3>

    <?php if ($successMessage): ?>
      <div class="alert alert-success"><?= $successMessage ?></div>
    <?php elseif ($errorMessage): ?>
      <div class="alert alert-danger"><?= $errorMessage ?></div>
    <?php endif; ?>

    <?php if ($dataToEdit): ?>
      <form method="POST">
        <div class="mb-3">
          <label>Montant en CDF</label>
          <input type="number" name="montantcdf" step="0.01" class="form-control" required value="<?= $dataToEdit['montantcdf'] ?>">
        </div>

        <div class="mb-3">
          <label>Montant en USD</label>
          <input type="number" name="montantusd" step="0.01" class="form-control" required value="<?= $dataToEdit['montantusd'] ?>">
        </div>

        <div class="mb-3">
          <label>Effectif</label>
          <input type="number" name="effectif" class="form-control" required value="<?= $dataToEdit['effectif'] ?>">
        </div>

        <div class="mb-3">
          <label>Percepteur</label>
          <select name="percepteur_id" class="form-select" required>
            <?php foreach ($percepteurs as $p): ?>
              <option value="<?= $p['id'] ?>" <?= $dataToEdit['percepteur_id'] == $p['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($p['username']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label>Dépositaire</label>
          <select name="depositaire_id" class="form-select" required>
            <?php foreach ($depositaires as $d): ?>
              <option value="<?= $d['id'] ?>" <?= $dataToEdit['depositaire_id'] == $d['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($d['nomcomplet']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="mb-3">
          <label>Champ Apostolique</label>
          <select name="champs_apostoliques_id" class="form-select" required>
            <?php foreach ($champs as $c): ?>
              <option value="<?= $c['id'] ?>" <?= $dataToEdit['champs_apostoliques_id'] == $c['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['nom']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <button type="submit" class="btn btn-primary w-100">Enregistrer les modifications</button>
        <a href="encaissement.php" class="btn btn-secondary w-100 mt-2">Retour</a>
      </form>
    <?php endif; ?>

  </div>
</div>
</body>
</html>
