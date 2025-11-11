<?php
session_start();
require 'Data.php'; // Connexion à la base de données

// Vérifiez si l'utilisateur est un stagiaire
if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] !== 'stagiaire') {
    header("Location: erreur.php");
    exit();
}

$stagiaire_nom = $_SESSION['utilisateur']['nom_utilisateur'];

try {
    // Récupérer l'ID du stagiaire
    $stmt = $db->prepare("SELECT idS FROM stagiaires WHERE nom = :nom");
    $stmt->execute([':nom' => $stagiaire_nom]);
    $stagiaire = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($stagiaire) {
        $stagiaire_id = $stagiaire['idS'];

        // Récupérer les justifications du stagiaire
        $stmt = $db->prepare("SELECT * FROM justification WHERE stagiaire_id = :stagiaire_id ORDER BY date_absence DESC");
        $stmt->execute([':stagiaire_id' => $stagiaire_id]);
        $justifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        $justifications = [];
    }
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Justifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f4f9;
            padding-top: 80px;
        }
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: #007bff;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 1.1em;
            padding: 10px 15px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            padding: 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        table {
            width: 100%;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <a href="stagiaire.php">Retour</a>
        <a href="justification.php">Nouvelle Justification</a>
        <a href="deco.php">Déconnexion</a>
    </nav>

    <div class="container">
        <h2 class="text-center">Mes Justifications</h2>
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>Date d'absence</th>
                    <th>Motif</th>
                    <th>Justificatif</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($justifications)): ?>
                    <?php foreach ($justifications as $justif): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($justif['date_absence']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($justif['motif'])); ?></td>
                            <td>
                                <a href="<?php echo htmlspecialchars($justif['fichier']); ?>" target="_blank" class="btn btn-primary btn-sm">Voir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="3" class="text-center">Aucune justification trouvée.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
