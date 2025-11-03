<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "fiston");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

$successMessage = "";
$errorMessage = "";

// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nomcomplet = $conn->real_escape_string($_POST["nomcomplet"]);
    $telephone = $conn->real_escape_string($_POST["telephone"]);
    $email = $conn->real_escape_string($_POST["email"]);
    $champ_id = (int)$_POST["champ_id"];

    if (!empty($nomcomplet) && !empty($champ_id)) {
        $sql = "INSERT INTO apotres (nomcomplet, telephone, email, champ_id, date_enregistrement)
                VALUES ('$nomcomplet', '$telephone', '$email', '$champ_id', NOW())";

        if ($conn->query($sql) === TRUE) {
            $successMessage = "Apôtre ajouté avec succès.";
        } else {
            $errorMessage = "Erreur : " . $conn->error;
        }
    } else {
        $errorMessage = "Veuillez remplir tous les champs obligatoires.";
    }
}

// Récupération des champs apostoliques
$champs = $conn->query("SELECT id, nom FROM champs_apostoliques ORDER BY nom ASC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Ajouter un Apôtre</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #ecf6fb;
    }
    .content {
      margin: 40px auto;
      max-width: 600px;
    }
  </style>
</head>
<body>

<div class="content">
  <div class="bg-white p-4 rounded shadow-sm">
    <h2 class="text-center text-success mb-4">Ajouter un Apôtre</h2>

    <?php if (!empty($successMessage)): ?>
      <div class="alert alert-success"><?= $successMessage ?></div>
    <?php elseif (!empty($errorMessage)): ?>
      <div class="alert alert-danger"><?= $errorMessage ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="mb-3">
        <label for="nomcomplet" class="form-label">Nom complet <span class="text-danger">*</span></label>
        <input type="text" class="form-control" name="nomcomplet" id="nomcomplet" required>
      </div>

      <div class="mb-3">
        <label for="telephone" class="form-label">Téléphone(whatsapp)</label>
        <input type="text" class="form-control" name="telephone" id="telephone">
      </div>

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" name="email" id="email">
      </div>

      <div class="mb-3">
        <label for="champ_id" class="form-label">Champ Apostolique <span class="text-danger">*</span></label>
        <select name="champ_id" id="champ_id" class="form-select" required>
          <option value="">-- Sélectionnez --</option>
          <?php while ($champ = $champs->fetch_assoc()): ?>
            <option value="<?= $champ['id'] ?>"><?= htmlspecialchars($champ['nom']) ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="d-grid">
        <button type="submit" class="btn btn-primary">Enregistrer</button>
      </div>
    </form>

    <div class="mt-3">
      <a href="apotre.php" class="btn btn-secondary">⬅ Retour à la liste</a>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
