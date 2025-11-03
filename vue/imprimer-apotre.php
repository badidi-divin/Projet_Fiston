<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "fiston");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Récupération des apôtres avec leur champ apostolique
$result = $conn->query("
    SELECT a.*, c.nom AS champ_nom 
    FROM apotres a
    LEFT JOIN champs_apostoliques c ON a.champ_id = c.id
    ORDER BY a.date_enregistrement DESC
");
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Liste des Apôtres</title>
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



<div class="container-fluid">
      <h2 class="text-center text-primary mb-4">Liste des Apôtres</h2>
   
      <!-- ✅ Tableau -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th>ID</th>
              <th>Nom complet</th>
              <th>Téléphone</th>
              <th>Email</th>
              <th>Date d'enregistrement</th>
              <th>Champ Apostolique</th>
            </tr>
          </thead>
          <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row["id"]; ?></td>
              <td><?= htmlspecialchars($row["nomcomplet"]) ?></td>
              <td><?= htmlspecialchars($row["telephone"]) ?></td>
              <td><?= htmlspecialchars($row["email"]) ?></td>
              <td><?= htmlspecialchars($row["date_enregistrement"]) ?></td>
              <td><?= htmlspecialchars($row["champ_nom"]) ?></td>
            </tr>
          <?php endwhile; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
