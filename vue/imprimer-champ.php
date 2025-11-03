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
      height: 100vh;
      width: 250px;
      position: fixed;
      left: 0;
      top: 0;
      background-color: #0a2e49;
      color: white;
      padding-top: 20px;
    }
    .sidebar h2 {
      text-align: center;
      color: #7fdbff;
      margin-bottom: 30px;
    }
    .sidebar a {
      display: block;
      color: white;
      padding: 12px 20px;
      text-decoration: none;
    }
    .sidebar a:hover, .sidebar .active {
      background-color: #0074d9;
    }
    .content {
      margin-left: 270px;
      padding: 20px;
    }
  </style>
</head>
<body>
<div class="contetainer-fluid">
    <h2 align="center">LISTE DES CHAMPS APOSTIQUES</h2>
      
      <!-- ✅ Tableau -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th>ID</th>
              <th>Nom</th>
              <th>Description</th>
              <th>Date de création</th>
            </tr>
          </thead>
          <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row["id"] ?></td>
              <td><?= htmlspecialchars($row["nom"]) ?></td>
              <td><?= htmlspecialchars($row["description"]) ?></td>
              <td><?= $row["date_creation"] ?></td>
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
