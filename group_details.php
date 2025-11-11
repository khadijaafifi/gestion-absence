<?php
require 'Data.php'; 

// Vérification du paramètre `grp`
if (isset($_GET['grp']) && !empty($_GET['grp'])) {
    $grp = htmlspecialchars($_GET['grp']);

    // Traitement de la suppression
    if (isset($_POST['delete'])) {
        $delete_id = intval($_POST['delete_id']);
        $delete_sql = "DELETE FROM stagiaires WHERE idS = ?";
        $delete_stmt = $db->prepare($delete_sql);
        if ($delete_stmt->execute([$delete_id])) {
            // Recharger la page pour actualiser la liste
            header("Location: ".$_SERVER['PHP_SELF']."?grp=".$grp);
            exit();
        } else {
            echo "<div class='alert alert-danger'>Erreur lors de la suppression.</div>";
        }
    }

    // Traitement de la modification
    if (isset($_POST['update'])) {
        $update_id = intval($_POST['update_id']);
        $new_nom = htmlspecialchars($_POST['nom']);
        $new_note = htmlspecialchars($_POST['note']);

        $update_sql = "UPDATE stagiaires SET nom = ?, note = ? WHERE idS = ?";
        $update_stmt = $db->prepare($update_sql);
        if ($update_stmt->execute([$new_nom, $new_note, $update_id])) {
            // Recharger la page pour actualiser la liste
            header("Location: ".$_SERVER['PHP_SELF']."?grp=".$grp);
            exit();
        } else {
            echo "<div class='alert alert-danger'>Erreur lors de la mise à jour.</div>";
        }
    }

    // Traitement de l'annulation
    if (isset($_POST['cancel'])) {
        header("Location: ".$_SERVER['PHP_SELF']."?grp=".$grp);
        exit();
    }

    // Récupération des stagiaires du groupe
    $sql = "SELECT * FROM stagiaires WHERE grp = ?";
    $stmt = $db->prepare($sql);
    $stmt->execute([$grp]);
    $stagiaires = $stmt->fetchAll();

    if ($stagiaires) {
        echo "<h1>Liste des stagiaires - Groupe $grp</h1>";
        echo "<table>";
        echo "<thead>
                <tr>
                    <th>ID</th>
                    <th>Nom & Prénom</th>
                    <th>Note</th>
                    <th>Actions</th>
                </tr>
              </thead>";
        echo "<tbody>";
        foreach ($stagiaires as $stagiaire) {
            echo "<tr>";
            echo "<td>{$stagiaire['id_c']}</td>";

            // Si le bouton "Modifier" a été cliqué pour cet ID, afficher le formulaire
            if (isset($_POST['edit']) && $_POST['edit_id'] == $stagiaire['idS']) {
                echo "<form method='post'>
                        <input type='hidden' name='update_id' value='{$stagiaire['idS']}'>
                        <td><input type='text' name='nom' value='{$stagiaire['nom']}' required></td>
                        <td><input type='text' name='note' value='{$stagiaire['note']}' required></td>
                        <td>
                            <button type='submit' name='update'>Enregistrer</button>
                            <button type='submit' name='cancel'>Annuler</button>
                        </td>
                      </form>";
            } else {
                // Afficher les données normales avec les boutons
                echo "<td>{$stagiaire['nom']}</td>";
                echo "<td>{$stagiaire['note']}</td>";
                echo "<td>
                        <form style='display:inline;' method='post'>
                            <input type='hidden' name='edit_id' value='{$stagiaire['idS']}'>
                            <button type='submit' name='edit'>Modifier</button>
                        </form>
                        <form style='display:inline;' method='post'>
                            <input type='hidden' name='delete_id' value='{$stagiaire['idS']}'>
                            <button type='submit' name='delete'>Supprimer</button>
                        </form>
                      </td>";
            }
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
    } else {
        echo "<div class='alert alert-danger'>Aucun stagiaire trouvé pour le groupe $grp.</div>";
    }
} else {
    echo "<div class='alert alert-danger'>Paramètre de groupe manquant.</div>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/showall.css">
    <title>Détails du Groupe</title>
    <style>
        /* Style de la barre de navigation */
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
            padding: 80px 20px; /* Ajustement pour la navigation fixe */
            max-width: 1000px;
            margin: auto;
        }

        /* Style du tableau */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 90px;
            border-radius: 8px;
            overflow: hidden;
            
        }

        thead {
            background-color: #007bff;
            color: white;
        }

        th, td {
            padding: 12px 15px;
            text-align: center;
        }

        tbody tr:nth-child(odd) {
            background-color: #f9f9f9;
        }

        tbody tr:nth-child(even) {
            background-color: #f1f1f1;
        }

        tbody tr:hover {
            background-color: #e0e0e0;
        }

        td input[type="text"] {
            padding: 5px;
            width: 100%;
            box-sizing: border-box;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        button {
            padding: 8px 12px;
            margin: 5px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        .alert {
            padding: 15px;
            margin-top: 20px;
            border-radius: 5px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
        }

        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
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
        <!-- Le contenu PHP se trouve au-dessus -->
    </main>
</body>
</html>
