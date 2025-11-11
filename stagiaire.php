<?php
session_start();
include('Data.php');

// Vérifiez si l'utilisateur est un stagiaire
if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] !== 'stagiaire') {
    header("Location: erreur.php");
    exit();
}

// Récupérer les absences du stagiaire connecté
$absences = [];
try {
    $stmt = $db->prepare('SELECT absences.day, absences.time_range 
                          FROM absences 
                          JOIN stagiaires ON absences.stagiaire_id = stagiaires.idS
                          WHERE stagiaires.nom = :nom');
    $stmt->execute(['nom' => $_SESSION['utilisateur']['nom_utilisateur']]);
    $absences = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur lors de la récupération des données : " . $e->getMessage();
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Espace Stagiaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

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

        main {
            padding: 80px 20px;
            max-width: 800px;
            margin: auto;
            text-align: center;
        }

        h1 {
            font-size: 2em;
            margin-bottom: 20px;
            color: #333;
        }

        h2 {
            color: #007bff;
            margin-bottom: 15px;
        }

        /* Style de la table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            background-color: white;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        tr:hover td {
            background-color: #e0f7fa;
        }

        .message {
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 5px;
            background-color: #e0ffe0;
            color: #2c662d;
        }

        .message.error {
            background-color: #ffe0e0;
            color: #662c2c;
        }
    </style>
</head>
<body>
    <!-- Barre de navigation -->
    <nav class="navbar">
        <a href="justification.php">Ajouter Justification</a>
        <a href="affiche_justif.php">Voir justifications</a>
        <a href="deco.php">Déconnexion</a>
    </nav>

    <main>
        <h1>Bienvenue, <?php echo htmlspecialchars($_SESSION['utilisateur']['nom_utilisateur']); ?> !</h1>

        <!-- Section des absences -->
        <section>
            <h2>Vos absences</h2>
            <table>
                <thead>
                    <tr>
                        <th>Jour</th>
                        <th>Plage horaire</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($absences)) : ?>
                        <?php foreach ($absences as $absence) : ?>
                            <tr>
                                <td><?php echo htmlspecialchars($absence['day']); ?></td>
                                <td><?php echo htmlspecialchars($absence['time_range']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="2">Aucune absence enregistrée</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </main>
</body>
</html>
