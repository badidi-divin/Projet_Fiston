<?php
    // Connexion à la base de données
$conn = new mysqli("localhost", "root", "", "fiston");

if ($conn->connect_error) {
    die("Connexion échouée : " . $conn->connect_error);
}

// Vérifier que l'ID est bien passé et est un entier
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = intval($_GET['id']);

    // Requête préparée pour éviter les injections SQL
    $stmt = $conn->prepare("SELECT * FROM champs_apostoliques WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // Récupération des résultats
    $result = $stmt->get_result();
    $info = $result->fetch_assoc();

    $stmt->close();
} else {
    die("ID invalide ou manquant.");
}
// Traitement du formulaire
$successMessage = "";
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["ajouter_champ"])) {
    $nom = $conn->real_escape_string($_POST["nom"]);
    $description = $conn->real_escape_string($_POST["description"]);
    $sql = "UPDATE champs_apostoliques SET nom='$nom', description='$description' WHERE id='$id'";
    if ($conn->query($sql) === TRUE) {
        $successMessage = "Champ edité avec succès.";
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
  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", sans-serif;
      background: #ecf6fb;
      color: #333;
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

    .table-container {
      max-width: 1000px;
      margin: 0 auto;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    h2 {
      color: #0a2e49;
      text-align: center;
      margin-bottom: 20px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      font-size: 14px;
    }

    th, td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: left;
    }

    th {
      background-color: #0074d9;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #f4faff;
    }

    tr:hover {
      background-color: #e0f0ff;
    }

    .top-bar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      flex-wrap: wrap;
    }

    .top-bar form {
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
    }

    .top-bar input[type="text"] {
      padding: 8px;
      width: 200px;
    }

    .top-bar button, .top-bar a {
      padding: 8px 16px;
      border: none;
      background-color: #0074d9;
      color: white;
      text-decoration: none;
      cursor: pointer;
      border-radius: 4px;
    }

    .top-bar button:hover, .top-bar a:hover {
      background-color: #005fa3;
    }

  </style>
</head>
<body>
    <?php include 'menu.php'; ?>
    <div class="content">
  <div class="table-container">
    <h2>Champs Apostolique</h2>

    <!-- Message de confirmation -->
    <?php if (!empty($successMessage)): ?>
      <p style="color: green; font-weight: bold;"><?= $successMessage ?></p>
    <?php endif; ?>

    <!-- Boutons -->
    <div style="text-align: right; margin-bottom: 10px;">
      <button onclick="toggleForm()" style="background: #28a745; color: white; padding: 8px 16px; border: none; border-radius: 5px;">+ Editer</button>
    </div>

    <!-- Formulaire caché -->
    <form id="ajoutForm" method="POST" style="display: none; margin-bottom: 20px;">
      <input type="hidden" name="ajouter_champ" value="1">
      <div>
        <label>Nom :</label>
        <input type="text" name="nom" value="<?php echo $info['nom']; ?>" required style="width: 100%; padding: 8px;">
      </div>
      <div style="margin-top: 10px;">
        <label>Description :</label>
        <textarea name="description" style="width: 100%; padding: 8px;" rows="3"><?php echo $info['description']; ?></textarea>
      </div>
      <div style="margin-top: 10px;">
        <button type="submit" style="background: #0a2e49; color: white; padding: 8px 16px; border: none; border-radius: 5px;">Editer</button>
      </div>
    </form>

    <!-- Tableau des champs -->
  </div>
</div>

<script>
  function toggleForm() {
    const form = document.getElementById("ajoutForm");
    form.style.display = (form.style.display === "none") ? "block" : "none";
  }
</script>

</body>
</html>
