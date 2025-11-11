<?php
session_start();
require 'Data.php'; // Fichier de connexion à la base de données

// Vérifiez si l'utilisateur est un administrateur
if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] !== 'administrateur') {
    header("Location: erreur.php");
    exit();
}

// Initialisation des variables
$message = '';
$absences = [];
$selected_group = isset($_GET['groupe']) ? $_GET['groupe'] : '';

// Tentative de récupération des absences des stagiaires
try {
    $query = "SELECT *
              FROM absences 
              JOIN stagiaires ON absences.stagiaire_id = stagiaires.idS";
   
    if (!empty($selected_group)) {
        $query .= " WHERE stagiaires.grp = :groupe";
    }
    
    $query .= " ORDER BY absences.id DESC";
    
    $stmt = $db->prepare($query);
    
    if (!empty($selected_group)) {
        $stmt->bindParam(':groupe', $selected_group, PDO::PARAM_STR);
    }
    
    $stmt->execute();
    $absences = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Récupérer tous les groupes disponibles
    $stmt_groups = $db->prepare("SELECT DISTINCT grp FROM stagiaires");
    $stmt_groups->execute();
    $groups = $stmt_groups->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $message = "Erreur lors de la récupération des absences : " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Absences</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f9; margin: 0; padding: 0; }

        /* Barre de navigation */
        .navbar {
            width: 100%;
            background: #007bff;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        }

        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 1.1em;
            padding: 10px 15px;
            transition: 0.3s;
        }

        .navbar a:hover {
            background: #0056b3;
            border-radius: 5px;
        }

        main { padding: 80px 20px; max-width: 1000px; margin: auto; } /* Ajustement pour la navigation fixe */
        
        /* Message d'alerte */
        .message {
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 5px;
            background-color: #e0ffe0;
            color: #2c662d;
            font-weight: bold;
        }
        .message.error {
            background-color: #ffe0e0;
            color: #662c2c;
        }

        /* Formulaire de filtre */
        form {
            margin-bottom: 20px;
        }
        
        form select {
            padding: 8px;
            margin-top: 5px;
            font-size: 1rem;
            border-radius: 5px;
            border: 1px solid #ccc;
            cursor: pointer;
        }
        
        h1 {
            font-size: 2em;
            margin-bottom: 20px;
            color: #333;
        }

        /* Style du tableau */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }

        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        td {
            background-color: #f9f9f9;
        }

        tr:nth-child(even) td {
            background-color: #f1f1f1;
        }

        tr:hover td {
            background-color: #e0e0e0;
        }

        /* Réaction au survol des lignes */
        tr:hover {
            cursor: pointer;
            background-color: #f2f2f2;
        }

        /* Style des éléments vides */
        p {
            font-size: 1.2em;
            color: #666;
        }

    </style>
</head>
<body>
    <!-- Barre de navigation -->
    <nav class="navbar">
        <a href="liststar.php">Retour à l'espace admin</a>
        <a href="deco.php">Déconnexion</a>
    </nav>

    <main>
        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'Erreur') !== false ? 'error' : ''; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="GET" action="">
            <h1>Liste des absences</h1>
            <label for="groupe">Filtrer par groupe :</label>
            <select name="groupe" id="groupe" onchange="this.form.submit()">
                <option value="">Tous les groupes</option>
                <?php foreach ($groups as $group): ?>
                    <option value="<?php echo htmlspecialchars($group); ?>" <?php echo $selected_group == $group ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($group); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <?php if (count($absences) > 0): ?>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID Stagiaire</th>
                        <th>Nom du Stagiaire</th>
                        <th>Groupe</th>
                        <th>Seance</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($absences as $absence): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($absence['idS']); ?></td>
                            <td><?php echo htmlspecialchars($absence['nom']); ?></td>
                            <td><?php echo htmlspecialchars($absence['grp']); ?></td>
                            <td><?php echo htmlspecialchars($absence['time_range']); ?></td>
                            <td><?php echo htmlspecialchars($absence['day']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aucune absence enregistrée pour le moment.</p>
        <?php endif; ?>
    </main>
</body>
</html>
