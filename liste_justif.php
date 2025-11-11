<?php
session_start();
require 'Data.php'; // Fichier de connexion à la base de données

// Vérifiez si l'utilisateur est un administrateur
if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] !== 'administrateur') {
    header("Location: erreur.php");
    exit();
}

$message = '';
$selected_group = isset($_GET['groupe']) ? $_GET['groupe'] : '';

// Mise à jour du statut de justification
if (isset($_POST['action']) && isset($_POST['justification_id'])) {
    $action = $_POST['action'];
    $justification_id = $_POST['justification_id'];

    $nouveau_statut = ($action === 'accepter') ? 'Accepté' : 'Refusé';

    try {
        $stmt = $db->prepare("UPDATE justification SET statut = :statut WHERE id = :id");
        $stmt->execute([
            ':statut' => $nouveau_statut,
            ':id' => $justification_id
        ]);
        $message = "Justification " . strtolower($nouveau_statut) . " avec succès.";
    } catch (PDOException $e) {
        $message = "Erreur lors de la mise à jour : " . $e->getMessage();
    }
}

// Récupération des justifications
try {
    $query = "SELECT j.*, s.nom, s.grp FROM justification j
              JOIN stagiaires s ON j.stagiaire_id = s.idS";

    if (!empty($selected_group)) {
        $query .= " WHERE s.grp = :groupe";
    }

    $query .= " ORDER BY j.date_absence DESC";

    $stmt = $db->prepare($query);

    if (!empty($selected_group)) {
        $stmt->bindParam(':groupe', $selected_group, PDO::PARAM_STR);
    }

    $stmt->execute();
    $justifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Récupérer tous les groupes disponibles
    $stmt_groups = $db->prepare("SELECT DISTINCT grp FROM stagiaires");
    $stmt_groups->execute();
    $groups = $stmt_groups->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $message = "Erreur lors de la récupération des justifications : " . $e->getMessage();
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Justifications</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Style général du tableau */
        .table {
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* En-tête du tableau */
        .table thead {
            background-color: #007bff;
            color: white;
        }

        /* Bordures et padding des cellules */
        .table th, .table td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #dee2e6;
        }

        /* Effet de survol sur les lignes */
        .table tbody tr:hover {
            background-color: rgba(0, 123, 255, 0.1);
            transition: background-color 0.3s ease-in-out;
        }

        /* Style pour les boutons */
        .btn-sm {
            transition: transform 0.2s;
        }

        .btn-sm:hover {
            transform: scale(1.1);
        }

        /* Alertes de message */
        .alert {
            padding: 10px 15px;
            margin-bottom: 20px;
            font-size: 16px;
            border-radius: 5px;
        }

        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
    </style>
</head>
<body>
    <!-- Barre de navigation -->
    <nav class="navbar navbar-dark bg-primary p-3">
        <a class="navbar-brand text-white" href="liststar.php">Retour à l'espace admin</a>
        <a class="navbar-brand text-white" href="deco.php">Déconnexion</a>
    </nav>

    <div class="container mt-5">
        <?php if ($message): ?>
            <div class="alert <?php echo strpos($message, 'Erreur') !== false ? 'alert-danger' : 'alert-success'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form method="GET" action="">
            <h1 class="mb-4">Liste des Justifications</h1>
            <label for="groupe">Filtrer par groupe :</label>
            <select name="groupe" id="groupe" class="form-select w-25 d-inline" onchange="this.form.submit()">
                <option value="">Tous les groupes</option>
                <?php foreach ($groups as $group): ?>
                    <option value="<?php echo htmlspecialchars($group); ?>" <?php echo $selected_group == $group ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($group); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </form>

        <?php if (count($justifications) > 0): ?>
            <table class="table table-bordered mt-4">
                <thead class="table-primary">
                    <tr>
                        <th>Nom du Stagiaire</th>
                        <th>Date de l'absence</th>
                        <th>Motif</th>
                        <th>Groupe</th>
                        <th>Justificatif</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($justifications as $justification): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($justification['nom']); ?></td>
                            <td><?php echo htmlspecialchars($justification['date_absence']); ?></td>
                            <td><?php echo nl2br(htmlspecialchars($justification['motif'])); ?></td>
                            <td><?php echo htmlspecialchars($justification['grp']); ?></td>
                            <td>
                                <a href="<?php echo htmlspecialchars($justification['fichier']); ?>" target="_blank">Voir</a> |
                                <a href="<?php echo htmlspecialchars($justification['fichier']); ?>" download>Télécharger</a>
                            </td>
                            <td><?php echo htmlspecialchars($justification['statut'] ?? 'En attente'); ?></td>
                            <td>
                                <?php if (empty($justification['statut']) || $justification['statut'] === 'En attente'): ?>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="justification_id" value="<?php echo $justification['id']; ?>">
                                        <button type="submit" name="action" value="accepter" class="btn btn-success btn-sm">Accepter</button>
                                        <button type="submit" name="action" value="refuser" class="btn btn-danger btn-sm">Refuser</button>
                                    </form>
                                <?php else: ?>
                                    <span class="badge <?php echo ($justification['statut'] === 'Accepté') ? 'bg-success' : 'bg-danger'; ?>">
                                        <?php echo htmlspecialchars($justification['statut']); ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Aucune justification soumise pour le moment.</p>
        <?php endif; ?>
    </div>
</body>
</html>
