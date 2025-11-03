<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "fiston");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Traitement du formulaire
$successMessage = "";
if (isset($_POST['envoie']) && isset($_POST["ajouter_champ"])) {
    $nom = $conn->real_escape_string($_POST["nom"]);
    $description = $conn->real_escape_string($_POST["description"]);
    $sql = "INSERT INTO champs_apostoliques (nom, description) VALUES ('$nom', '$description')";
    if ($conn->query($sql) === TRUE) {
        $successMessage = "Champ ajouté avec succès.";
    } else {
        $successMessage = "Erreur : " . $conn->error;
    }
}

// Récupération des champs
$result = $conn->query("SELECT * FROM champs_apostoliques ORDER BY date_creation DESC");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Champs Apostoliques</title>
  <!-- ✅ Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #ecf6fb;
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
      margin-left: 270px;
      padding: 20px;
    }
  </style>
</head>
<body>
<?php include 'menu.php'; ?>

<div class="content">
  <div class="container">
    <div class="bg-white p-4 rounded shadow-sm">
      <h2 class="text-center text-primary mb-4">Champs Apostoliques</h2>

      <!-- ✅ Message de succès -->
      <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success"><?= $successMessage ?></div>
      <?php endif; ?>

      <!-- ✅ Boutons -->
      <div class="d-flex justify-content-end mb-3 gap-2 flex-wrap">
        <button onclick="toggleForm()" class="btn btn-success">+ Ajouter</button>
        <a href="imprimer-champ.php" class="btn btn-primary">🖨️ Imprimer</a>
      </div>

      <!-- ✅ Formulaire -->
      <form id="ajoutForm" method="POST" style="display: none;" class="mb-4">
        <input type="hidden" name="ajouter_champ" value="1">
        <div class="mb-3">
          <label class="form-label">Nom :</label>
          <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Description :</label>
          <textarea name="description" rows="3" class="form-control"></textarea>
        </div>
        <button type="submit" name="envoie" class="btn btn-dark">Enregistrer</button>
      </form>

      <!-- ✅ Tableau -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th>ID</th>
              <th>Nom</th>
              <th>Description</th>
              <th>Date de création</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row["id"] ?></td>
              <td><?= htmlspecialchars($row["nom"]) ?></td>
              <td><?= htmlspecialchars($row["description"]) ?></td>
              <td><?= $row["date_creation"] ?></td>
              <td>
                <a href="edit_champ.php?id=<?= $row["id"] ?>" class="btn btn-sm btn-warning">Éditer</a>
                <a href="../controllers/supprimer-champ.php?id=<?= $row["id"] ?>" class="btn btn-sm btn-danger">Supprimer</a>
              </td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- ✅ Script Bootstrap + toggle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function toggleForm() {
    const form = document.getElementById("ajoutForm");
    form.style.display = form.style.display === "none" ? "block" : "none";
  }
</script>
</body>
</html>
