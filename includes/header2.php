<?php
session_start();
if (!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "usager") {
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
            <li><a href="liste_livres.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'liste_livres.php' ? 'active' : ''; ?>">Lister les livres</a></li>
            <li><a href="emprunter.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'emprunter.php' ? 'active' : ''; ?>">Emprunter un livre</a></li>
            <li><a href="emprunts.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'emprunts.php' ? 'active' : ''; ?>">Voir mes emprunts</a></li>
            <li><a href="retourner.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'retourner.php' ? 'active' : ''; ?>">Rendre un livre</a></li>
            <li><a href="../admin/deconnexion.php">Se déconnecter</a></li>
        </ul>
    </nav>
</header>

