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

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $montantcdf = floatval($_POST["montantcdf"]);
    $montantusd = floatval($_POST["montantusd"]);
    $effectif = intval($_POST["effectif"]);
    $percepteur_id = intval($_POST["percepteur_id"]);
    $depositaire_id = intval($_POST["depositaire_id"]);
    $champs_apostoliques_id = intval($_POST["champs_apostoliques_id"]);

    // Vérification des champs obligatoires
    if ($montantcdf >= 0 && $montantusd >= 0 && $effectif >= 0 && $percepteur_id && $depositaire_id && $champs_apostoliques_id) {

        // Récupérer les infos de l'apôtre lié au champ
        $sqlA = "SELECT * FROM apotres WHERE champ_id = ?";
        $stmtA = $conn->prepare($sqlA);
        $stmtA->bind_param("i", $champs_apostoliques_id);
        $stmtA->execute();
        $resultA = $stmtA->get_result();
        $data = $resultA->fetch_assoc();
        $stmtA->close();

        $whatsapp = $data ? $data['telephone'] : null;

        // Insertion de l'encaissement
        $sql = "INSERT INTO encaissements (montantcdf, montantusd, effectif, percepteur_id, depositaire_id, champs_apostoliques_id)
                VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ddiiss", $montantcdf, $montantusd, $effectif, $percepteur_id, $depositaire_id, $champs_apostoliques_id);

        if ($stmt->execute()) {
            $successMessage = "Encaissement enregistré avec succès.";

            // Générer le lien WhatsApp si numéro trouvé
            if ($whatsapp) {
                $number = ltrim($whatsapp, '+'); // wa.me sans le +
                $dateOperation = date("d/m/Y");

                // Message formaté pour WhatsApp (avec %0A pour retour à la ligne)
                $message = "Bonjour,%0A";
                $message .= "Nous accusons réception de votre paiement.%0A";
                $message .= "Montants encaissés :%0A";
                $message .= "- CDF : " . number_format($montantcdf, 2, ',', ' ') . " CDF%0A";
                $message .= "- USD : " . number_format($montantusd, 2, ',', ' ') . " USD%0A";
                $message .= "Date : $dateOperation";

                // Lien wa.me
                $wa_link = "https://wa.me/$number?text=$message";

                // Ajouter le lien au message de succès
                $successMessage .= "<br><a href='$wa_link' target='_blank' style='color:green;'>Envoyer notification WhatsApp à l'apôtre</a>";
            } else {
                $errorMessage = "Numéro WhatsApp de l'apôtre non trouvé.";
            }
        } else {
            $errorMessage = "Erreur lors de l'enregistrement : " . $stmt->error;
        }

        $stmt->close();
    } else {
        $errorMessage = "Veuillez remplir tous les champs obligatoires.";
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ajouter un Encaissement</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
  <div class="card p-4 shadow">
    <h3 class="text-center text-primary mb-4">Ajouter un Encaissement</h3>

    <?php if (!empty($successMessage)): ?>
      <div class="alert alert-success"><?= $successMessage ?></div>
    <?php elseif (!empty($errorMessage)): ?>
      <div class="alert alert-danger"><?= $errorMessage ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label class="form-label">Montant en CDF</label>
        <input type="number" step="0.01" name="montantcdf" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Montant en USD</label>
        <input type="number" step="0.01" name="montantusd" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Effectif</label>
        <input type="number" name="effectif" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Percepteur</label>
        <select name="percepteur_id" class="form-select" required>
          <option value="">-- Sélectionnez --</option>
          <?php while ($p = $percepteurs->fetch_assoc()): ?>
            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['username']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Dépositaire</label>
        <select name="depositaire_id" class="form-select" required>
          <option value="">-- Sélectionnez --</option>
          <?php while ($d = $depositaires->fetch_assoc()): ?>
            <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['nomcomplet']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">Champ Apostolique</label>
        <select name="champs_apostoliques_id" class="form-select" required>
          <option value="">-- Sélectionnez --</option>
          <?php while ($c = $champs->fetch_assoc()): ?>
            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nom']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <button type="submit" class="btn btn-success w-100">Enregistrer</button> <br>
      <a href="encaissement.php" class="btn btn-primary w-100">Retour</a>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
