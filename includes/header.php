<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "admin") {
    header("Location: ../index.php");
    exit();
}
$nomAdmin = $_SESSION["user"]["nom"];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Document</title>
    <style>
        * {
            margin: 0; padding: 0; box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        body {
            background: #f5f8fa;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header {
            background-color: #004080;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        nav ul {
            list-style: none;
            display: flex;
            gap: 55px;
        }
        nav ul li a {
            color: white;
            text-decoration: none;
            font-weight: 600;
            padding: 6px 12px;
            border-radius: 4px;
        }
        nav ul li a:hover,
        nav ul li a.active{
            background-color: #0066cc;
        }
        .bienvenue {
            font-size: 1rem;
            font-weight: 500;
        }
    </style>
</head>
<body>
<header>
    <div class="bienvenue">Bienvenue  <?php echo htmlspecialchars($nomAdmin); ?></div>
    <nav>
        <ul>
            <li><a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">Accueil</a></li>
            <li><a href="ajouter_usager.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'ajouter_usager.php' ? 'active' : ''; ?>">Ajouter un usager</a></li>
            <li><a href="liste_usagers.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'liste_usagers.php' ? 'active' : ''; ?>">Lister les usagers</a></li>
            <li><a href="ajouter_livre.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'ajouter_livre.php' ? 'active' : ''; ?>">Ajouter un livre</a></li>
            <li><a href="liste_livres.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'liste_livres.php' ? 'active' : ''; ?>">Lister les livres</a></li>
            <li><a href="deconnexion.php">Se déconnecter</a></li>
        </ul>
    </nav>
</header>

