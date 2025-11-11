<?php 
include '../data.php';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Stagiaires</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Style général */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            background-color: #f8f9fc;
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

        /* Formulaire */
        form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
            width: 400px;
            margin-top: 80px;
        }

        h1 {
            color: #007bff;
            margin-bottom: 15px;
        }

        label {
            font-size: 1.1em;
            margin-bottom: 10px;
            display: inline-block;
            color: #333;
        }

        input[type="file"] {
            display: block;
            margin: 15px auto;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 100%;
        }

        /* Bouton */
        button[type="submit"] {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            font-size: 1em;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
        }

        button[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

    <!-- Barre de navigation -->
    <nav class="navbar">
        <a href="/PROJET/liststar.php">Retour</a>
        <a href="../deco.php">Déconnexion</a>
    </nav>

    <!-- Formulaire d'ajout de fichier -->
    <form action="" method="post" enctype="multipart/form-data">
        <h1>Importer un fichier</h1>
        <label for="name">Ajouter un fichier :</label>
        <input type="file" name="excel" required>
        <button type="submit" name="import">Importer</button>
    </form>

    <?php 
    function escapeChar($ii)
    {
        $v = "";
        $bad = [" " => "."];
        for ($i = 0; $i < strlen($ii); $i++) {
            if (isset($bad[$ii[$i]])) {
                $v .= $bad[$ii[$i]];
                continue;
            }
            $v .= $ii[$i];
        }
        return $v;
    }

    if (isset($_POST["import"])) {
        $fileName = $_FILES["excel"]["name"];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $newFileName = date("Y.m.d") . " - " . date("h.i.sa") . "." . $fileExtension;
        $targetDirectory = "uploads/" . $newFileName;
        
        move_uploaded_file($_FILES["excel"]["tmp_name"], $targetDirectory);
        error_reporting(0);
        ini_set('display_errors', 0);
        
        require "excelReader/excel_reader2.php";
        require "excelReader/SpreadsheetReader.php";

        $reader = new SpreadsheetReader($targetDirectory);
        foreach ($reader as $row) {
            $NOM = escapeChar($row[0]);
            $AN = $row[1];
            $FIL = $row[2];
            $NT = $row[3];
            $GRP = $row[4];
            $IDC = $row[5];

            $sql = "INSERT INTO stagiaires (nom, anne, filieres, note, grp, id_c) 
                    VALUES ('$NOM', '$AN', '$FIL', '$NT', '$GRP', '$IDC')";
            $db->query($sql);
        }
        
        echo "<script>alert('Importation réussie !');document.location.href='';</script>";
    }
    ?>

</body>
</html>
