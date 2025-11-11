<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        nav {
            background-color: #007bff;
            padding: 10px;
            text-align: center;
        }

        nav button {
            color: white;
            margin: 0 15px;
            font-weight: bold;
            background-color: #007bff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        nav button:hover {
            background-color: #0056b3;
        }

        main {
            padding: 20px;
            max-width: 400px;
            margin: 50px auto;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        label, input, select {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
            font-size: 16px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            cursor: pointer;
            font-weight: bold;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <?php
    session_start();

    // Vérifier si l'utilisateur est connecté, sinon rediriger vers la page de connexion
    if (!isset($_SESSION['utilisateur'])) {
        header('Location: login.php');
        exit();
    }

    // Déconnexion
    if (isset($_POST['deconnexion'])) {
        session_destroy();
        header('Location: login.php');
        exit();
    }
    ?>

    <nav>
        <form method="post" style="display:inline;">
            <button type="submit" name="deconnexion">Déconnexion</button>
        </form>
        <button onclick="window.history.back();">Retour</button>
    </nav>

    <main>
        <form action="#" method="post">
            <label for="uti">Utilisateur</label>
            <input type="text" name="Utilisateur" id="uti" required><br>
            
            <label for="email">Email</label>
            <input type="email" name="email" id="email" required><br>
            
            <label for="mdp">Mot de passe</label>
            <input type="password" name="mdp" id="mdp" required><br>
            
            <label for="cmdp">Confirmer mot de passe</label>
            <input type="password" name="cmdp" id="cmdp" required><br>
            
            <label>Role</label>
            <select name="role">
                <option value="administrateur">Administrateur</option>
                <option value="formateur">Formateur</option>
                <option value="stagiaire">stagiaire</option>
            </select><br>
            
            <input type="submit" value="Enregistrer">
        </form>
    </main>

    <?php 
    include('Data.php');
    
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        if (!empty($_POST['mdp']) && !empty($_POST['email']) && $_POST['mdp'] == $_POST['cmdp']) {
            $user = $_POST['Utilisateur'];
            $email = $_POST['email'];
            $mot_de_passe = hash('sha256', $_POST['mdp']);
            $role = $_POST['role'];

            $sql = "INSERT INTO utilisateurs (nom_utilisateur, email, mot_de_passe, role) VALUES ('$user', '$email', '$mot_de_passe', '$role')";
            $db->query($sql);

            echo "<script>alert('Inscription réussie');</script>";
            header("location:Login.php?connexion=done");
        } else {
            echo "<script>alert('Les mots de passe ne correspondent pas ou des champs sont vides');</script>";
        }
    }
    ?>
</body>
</html>
