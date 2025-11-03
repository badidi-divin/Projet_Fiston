<?php
// Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "fiston");
if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Récupération des apôtres avec leur champ apostolique
$result = $conn->query("
    SELECT a.*, c.nom AS champ_nom 
    FROM depositaires a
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
      <h2 class="text-center text-primary mb-4">Liste des Depositaires</h2>

           <!-- ✅ Boutons -->
      <div class="d-flex justify-content-end mb-3 gap-2 flex-wrap">
              <a href="ajouter-depositaire.php" class="btn btn-success" class>+Ajouter</a>
      <a href="imprimer-depositaire.php" class="btn btn-primary">🖨️Imprimer</a>
      </div>


      <!-- ✅ Tableau -->
      <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
          <thead class="table-primary">
            <tr>
              <th>ID</th>
              <th>Nom complet</th>
              <th>Téléphone</th>
              <th>Champ Apostolique</th>
              <th>Date d'enregistrement</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row["id"]; ?></td>
              <td><?= htmlspecialchars($row["nomcomplet"]) ?></td>
              <td><?= htmlspecialchars($row["telephone"]) ?></td>
             
              
              <td><?= htmlspecialchars($row["champ_nom"]) ?></td>
              <td><?= htmlspecialchars($row["date_enregistrement"]) ?></td>
              <td>
                <a href="edit_depositaire.php?id=<?= $row["id"] ?>" class="btn btn-sm btn-warning">Éditer</a>
                <a href="../controllers/supprimer_depositaire.php?id=<?= $row["id"] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce depositaire ?')">Supprimer</a>
              </td>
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
