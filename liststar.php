<?php 

require 'Data.php';

// Récupérer tous les groupes par année
$sql = "SELECT anne, grp FROM stagiaires GROUP BY anne, grp ORDER BY anne, grp";
$groups = $db->query($sql)->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Groupes</title>
    <style>
        /* Style général */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        /* Conteneur principal */
        .container {
            max-width: 900px;
            margin: 40px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
            color: #007bff;
        }

        /* Tableau */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* Bouton Voir Groupe */
        button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <?php include 'nav.php'; ?>

    <div class="container">
        <h1>Liste des Groupes</h1>
        <table border="1">
            <thead>
                <tr>
                    <th>Année</th>
                    <th>Groupe</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($groups) {
                    foreach ($groups as $group) {
                        echo "<tr>";
                        echo "<td>{$group['anne']}</td>";
                        echo "<td>{$group['grp']}</td>";
                        echo "<td>
                                <form action='group_details.php' method='get'>
                                    <input type='hidden' name='grp' value='{$group['grp']}'>
                                    <button type='submit'>Voir Groupe</button>
                                </form>
                              </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='text-align: center;'>Aucun groupe trouvé.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

</body>
</html>
