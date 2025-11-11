<?php
include 'data.php';
$grp="test";
// Définir les plages horaires
$timeRanges = [
    ['start' => '08:30', 'end' => '10:30'],
    ['start' => '10:30', 'end' => '13:30'],
    ['start' => '13:30', 'end' => '16:30'],
    ['start' => '16:30', 'end' => '18:30'],
];

// Obtenir l'heure actuelle
$currentHour = date('H:i');
$currentTimeRange = '';
foreach ($timeRanges as $range) {
    if ($currentHour >= $range['start'] && $currentHour < $range['end']) {
        $currentTimeRange = "{$range['start']}-{$range['end']}";
        break;
    }
}
if ($currentTimeRange === '') {
    $currentTimeRange = 'Hors plages horaires';
}

// Récupérer les groupes par année
$form = $_SESSION['utilisateur']['nom_utilisateur'];
$sql = "SELECT DISTINCT Groupe FROM formateur WHERE Formateur_nom='$form'";
$pAnne = $db->query($sql)->fetchAll();

// Initialisation
$stagiaires = [];
$message = "";
$checkedAbsences = $_POST['absences'] ?? []; // Récupération des absences 

// Gestion de la soumission du formulaire principal
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['absences'])) {
    $grp = $_POST['group_id'] ?? '';
    $stagiaires = [];

    foreach ($checkedAbsences as $stagiaire_id => $seances) {
        $stmt = $db->prepare("SELECT idS, id_c, nom FROM stagiaires WHERE idS = ?");
        $stmt->execute([$stagiaire_id]);
        $stagiaires[] = $stmt->fetch();
    }
}

// Gestion de la confirmation des absences
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_absences'])) {
    $absences = $_POST['confirm_absences'] ?? [];
    $grp = $_POST['group_id'] ?? '';
    $selectedDay = $_POST['date'] ?? date('Y-m-d');

    // Vérification que le groupe est valide
    if (empty($grp)) {
        $message = '<div class="alert alert-danger">Veuillez sélectionner un groupe valide avant de confirmer les absences.</div>';
    } else {
        foreach ($absences as $stagiaire_id => $seances) {
            foreach ($seances as $seance) {
                $checkStmt = $db->prepare("SELECT COUNT(*) FROM absences WHERE stagiaire_id = ? AND day = ? AND time_range = ?");
                $checkStmt->execute([$stagiaire_id, $selectedDay, $seance]);

                if ($checkStmt->fetchColumn() == 0) {
                    $test= $_POST['group_id'];
                    $insertStmt = $db->prepare("INSERT INTO absences (stagiaire_id,grp, day, time_range, is_absent) VALUES (?, ?, ?, ?, 1)");
                    $insertStmt->execute([$stagiaire_id, $test, $selectedDay, $seance]);
                }
            }
        }
        $message = '<div class="alert alert-success">Absences confirmées et enregistrées avec succès.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des absences</title>
    <style>
        /* Style général du corps */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        /* Conteneur principal */
        .container {
            width: 80%;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Style des messages de succès et d'erreur */
        .alert {
            padding: 15px;
            margin: 10px 0;
            border-radius: 5px;
            font-weight: bold;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Style du formulaire */
        form {
            margin-bottom: 30px;
        }

        form select, form input[type="date"] {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-right: 10px;
        }

        form button {
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        form button:hover {
            background-color: #0056b3;
        }

        /* Tableaux */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            padding: 12px;
            text-align: center;
            border: 1px solid #ccc;
        }

        table th {
            background-color: #007bff;
            color: white;
        }

        table td input[type="checkbox"] {
            width: 20px;
            height: 20px;
        }

        /* Style des lignes de table */
        table tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        table tr:hover {
            background-color: #e9ecef;
        }

        /* Style de l'entête du tableau */
        th {
            font-size: 16px;
        }

        /* Style des champs de formulaire dans le tableau */
        input[type="checkbox"] {
            cursor: pointer;
        }

        /* Ajout d'une marge aux boutons pour espacement */
        button[type="submit"] {
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <?= $message ?>

        <!-- Étape 1 : Sélection du groupe -->
        <form method="post">
            <div>
                <select name="group_id" id="" required>
                    <option value="" hidden>Sélectionnez un groupe</option>
                    <?php foreach ($pAnne as $grp): ?>
                        <option value="<?= $grp['Groupe'] ?>" <?= isset($_POST['group_id']) && $_POST['group_id'] === $grp['Groupe'] ? 'selected' : '' ?>><?= $grp['Groupe'] ?></option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Rechercher</button>
            </div>
        </form>

        <!-- Étape 2 : Liste des stagiaires et marquage des absences -->
        <form method="post">
            <div>
                <label for="date">Date :</label>
                <input type="date" name="date" value="<?= date('Y-m-d') ?>">
            </div>
            <input type="hidden" name="group_id" value="<?= isset($_POST['group_id']) ? htmlspecialchars($_POST['group_id']) : '' ?>">
            <table border="1">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom & Prénom</th>
                        <?php foreach ($timeRanges as $range): ?>
                            <th><?= $range['start'] ?> - <?= $range['end'] ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($_POST['group_id'])): ?>
                        <?php
                        $grp = $_POST['group_id'];
                        if (!empty($grp)) {
                            $stmt = $db->prepare("SELECT * FROM stagiaires WHERE grp = ?");
                            $stmt->execute([$grp]);
                            $stagiairesList = $stmt->fetchAll();

                            foreach ($stagiairesList as $stagiaire): ?>
                                <tr>
                                    <td><?= $stagiaire['id_c'] ?></td>
                                    <td><?= $stagiaire['nom'] ?></td>
                                    <?php foreach ($timeRanges as $range): ?>
                                        <td><input type="checkbox" name="absences[<?= $stagiaire['idS'] ?>][]" value="<?= $range['start'] . '-' . $range['end'] ?>" <?= isset($checkedAbsences[$stagiaire['idS']]) && in_array($range['start'] . '-' . $range['end'], $checkedAbsences[$stagiaire['idS']]) ? 'checked' : '' ?>></td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; 
                        } else {
                            $stagiairesList = [];
                        }
                        ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="<?= 2 + count($timeRanges) ?>">Veuillez sélectionner un groupe pour afficher les stagiaires.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <button type="submit">Afficher la confirmation</button>
        </form>

        <!-- Étape 3 : Tableau de confirmation -->
        <?php if (!empty($stagiaires)): ?>
            <form method="post">
                <input type="hidden" name="group_id" value="<?= isset($_POST['group_id']) ? htmlspecialchars($_POST['group_id']) : '' ?>">
                <input type="hidden" name="date" value="<?= $_POST['date'] ?? date('Y-m-d') ?>">
                <table border="1">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom & Prénom</th>
                            <?php foreach ($timeRanges as $range): ?>
                                <th><?= $range['start'] ?> - <?= $range['end'] ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stagiaires as $stagiaire): ?>
                            <tr>
                                <td><?= $stagiaire['id_c'] ?></td>
                                <td><?= $stagiaire['nom'] ?></td>
                                <?php foreach ($timeRanges as $range): ?>
                                    <td><input type="checkbox" name="confirm_absences[<?= $stagiaire['idS'] ?>][]" value="<?= $range['start'] . '-' . $range['end'] ?>" <?= isset($checkedAbsences[$stagiaire['idS']]) && in_array($range['start'] . '-' . $range['end'], $checkedAbsences[$stagiaire['idS']]) ? 'checked' : '' ?>></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <button type="submit" onclick="return confirm('Voulez-vous confirmer ces absences ?')">Confirmer les absences</button>
            </form>
        <?php endif; ?>
    </div>
</body>

</html>
