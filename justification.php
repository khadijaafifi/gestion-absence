<?php
session_start();
require 'Data.php'; // Fichier de connexion à la base de données

// Vérifiez si l'utilisateur est un stagiaire
if (!isset($_SESSION['utilisateur']) || $_SESSION['utilisateur']['role'] !== 'stagiaire') {
    header("Location: erreur.php");
    exit();
}

$message = '';

if ($_POST['motif'] !== '') {
    $date = $_POST['date'] ?? null;
    $motif = $_POST['motif'] ?? null;
    $fichier = $_FILES['justificatif'] ?? null;
    $stagiaire_nom = $_SESSION['utilisateur']['nom_utilisateur'];

    if ($date && $motif && $fichier && $fichier['error'] === 0) {
        $allowed_extensions = ['pdf', 'jpg', 'jpeg', 'png'];
        $max_size = 5 * 1024 * 1024;
        $file_extension = strtolower(pathinfo($fichier['name'], PATHINFO_EXTENSION));

        if (!in_array($file_extension, $allowed_extensions)) {
            $message = "Format de fichier non autorisé.";
        } elseif ($fichier['size'] > $max_size) {
            $message = "Le fichier est trop volumineux.";
        } else {
            $uploads_dir = 'uploads/';
            if (!is_dir($uploads_dir)) {
                mkdir($uploads_dir, 0777, true);
            }

            $fichier_nom = uniqid() . '-' . basename($fichier['name']);
            $chemin_fichier = $uploads_dir . $fichier_nom;

            if (move_uploaded_file($fichier['tmp_name'], $chemin_fichier)) {
                try {
                    $stmt = $db->prepare("SELECT * FROM utilisateurs u 
                                          JOIN stagiaires s ON u.nom_utilisateur = s.nom
                                          WHERE u.nom_utilisateur = :nom");
                    $stmt->execute([':nom' => $stagiaire_nom]);
                    $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);

                    if ($utilisateur) {
                        $stagiaire_id = $utilisateur['idS'];

                        $stmt = $db->prepare("INSERT INTO justification (date_absence, motif, fichier, stagiaire_id) 
                                              VALUES (:date_absence, :motif, :fichier, :stagiaire_id)");
                        $stmt->execute([
                            ':date_absence' => $date,
                            ':motif' => $motif,
                            ':fichier' => $chemin_fichier,
                            ':stagiaire_id' => $stagiaire_id
                        ]);
                        $message = "Votre justification a été soumise avec succès.";
                    } else {
                        $message = "Utilisateur non trouvé.";
                    }
                } catch (PDOException $e) {
                    $message = "Erreur lors de l'enregistrement : " . $e->getMessage();
                }
            } else {
                $message = "Erreur lors du téléversement du fichier.";
            }
        }
    } else {
        $message = "Veuillez remplir tous les champs et sélectionner un fichier valide.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Soumettre une justification</title>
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
            padding: 100px 20px;
            max-width: 600px;
            margin: auto;
            text-align: center;
        }

        h1 {
            font-size: 2em;
            margin-bottom: 20px;
            color: #333;
        }

        form {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            text-align: left;
        }

        label {
            font-weight: bold;
            margin-top: 10px;
        }

        input, textarea, button {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ddd;
        }

        button {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 15px;
        }

        button:hover {
            background-color: #0056b3;
        }

        .message {
            margin-bottom: 20px;
            padding: 10px;
            border-radius: 5px;
            text-align: center;
        }

        .message.success {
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
        <a href="stagiaire.php">Retour</a>
        <a href="affiche_justif.php">Mes justifications</a>
        <a href="deco.php">Déconnexion</a>
    </nav>

    <main>
        <h1>Soumettre une justification</h1>

        <?php if ($message): ?>
            <div class="message <?php echo strpos($message, 'succès') !== false ? 'success' : 'error'; ?>">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <form action="justification.php" method="POST" enctype="multipart/form-data">
            <label for="date">Date de l'absence</label>
            <input type="date" id="date" name="date" required>
            
            <label for="motif">Motif de l'absence</label>
            <textarea id="motif" name="motif" rows="4" required></textarea>

            <label for="justificatif">Téléverser un justificatif (PDF, JPG, JPEG ou PNG)</label>
            <input type="file" id="justificatif" name="justificatif" accept=".pdf, .jpg, .jpeg, .png" required>

            <button type="submit">Soumettre</button>
        </form>
    </main>
</body>
</html>
