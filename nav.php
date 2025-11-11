<head>
  <title>Document</title>
  <style>
    /* Style pour la barre de navigation */
    nav {
      background-color: #007bff; /* Bleu */
      padding: 10px 0;
      position: relative;
    }
    
    .nav-links {
      list-style: none;
      display: flex;
      justify-content:space-between;
      margin: 0;
      padding: 0;
    }
    
    .nav-links li {
      margin: 0 15px;
    }

    .nav-links a {
      color: white;
      text-decoration: none;
      font-size: 16px;
    }
    .nav-links span {
      color: white;
      text-decoration: none;
      font-size: 16px;
      
    }

    .nav-links img {
      height: 40px; /* Ajustez la taille du logo si nécessaire */
      width: 40px;
      border-radius: 50%; /* Rend le logo rond */
      margin-right: 20px;
    }

    /* Style pour le message de bienvenue et la déconnexion */
    .session-info {
      position: absolute;
      right: 20px;
      top: 15px;
      color: white;
      margin-left: 40px; /* Ajoute un espace entre la session et les liens */
    }

    .welcome-msg {
      margin-right: 10px;
      font-weight: bold;
    }

    .center {
      display: flex;
      justify-content: center;
      align-items: center;
    }
  </style>
</head>

<nav>
  <div>
    <div>
      <ul class="nav-links">
        <li class="center">
          <img src="src/download.png" alt="Logo">
        </li>
        <?php
        include 'Data.php';
        session_start();

        if (isset($_SESSION['utilisateur'])) {
          if ($_SESSION['utilisateur']['role'] == 'administrateur') {
            ?>
            <li class="center"><a href="Inscription.php">Inscrir</a></li>
            <li class="center"><a href="excel/index.php">Importer Stagiaires</a></li>
            <li class="center"><a href="excel/index2.php">Importer Formateur</a></li>
            <li class="center"><a href="absences.php">Les absences</a></li>
            <li class="center"><a href="liste_justif.php">Les justifications</a></li>
            <?php
          }
          ?>
          <li class="center">
            <a href="deco.php">Deconnexion</a>
          </li>
            <li  class="center" ><span> Welcome <?php echo $_SESSION['utilisateur']['nom_utilisateur']; ?>!</span></li>

        <?php
        } else {
          echo "";
        }
        ?>
      </ul>
    </div>
  </div>
</nav>
