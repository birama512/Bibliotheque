<?php
session_start();
require_once "../utils/db.php";
$connexion=connexion();
$erreur = "";
$success = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $prenom=htmlspecialchars($_POST["prenom"]);
    $nom = htmlspecialchars($_POST["nom"]);
    $email = htmlspecialchars($_POST["email"]);
    $motDePasse = htmlspecialchars($_POST["mot_de_passe"]);

    // Vérifier si email existe déjà
    $check = $connexion->prepare("SELECT * FROM usagers WHERE email=?");
    $check->execute([$email]);

    if ($check->fetch()) {
        $erreur = "Cet email est déjà utilisé.";
    } else {
        // Insertion
        $query = $connexion->prepare(
            "INSERT INTO usagers (prenom,nom, email, mot_de_passe, role) VALUES (?,?, ?, ?, 'usager')"
        );
        $query->execute([$prenom,$nom, $email, $motDePasse]);

        $success = "Compte créé avec succès ! Vous pouvez maintenant vous connecter.";
        header("refresh:2;url=../index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>

    <style>
        body{
            font-family: 'Segoe UI', sans-serif;
            background: url('../images/bibliotheque.jpeg') no-repeat center center fixed;
            background-size: cover;
            justify-content: center;
            align-items: center;
            display: flex;
            height: 100vh;
            margin: 0;
        }
        .formulaire{
            background-color: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
        }
        h2{
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        label{
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
            color: #444;
        }
        .inp{
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            margin-bottom: 15px;
            padding: 10px;
            border: 1px solid #aaa;
        }
        .bouton_inscrire{
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }
        .bouton_inscrire:hover{
            background-color: #3e8e41;
        }
        .lien_connection{
            text-align: center;
            margin-top: 15px;
        }
        .lien_connection a{
            text-decoration: none;
            color: #2193b0;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="formulaire">
        <h2>Créer un compte</h2>

        <form method="POST">
            <label>Prenom</label>
            <input type="text" name="prenom" class="inp" required>

            <label>Nom</label>
            <input type="text" name="nom" class="inp" required>

            <label>Email</label>
            <input type="email" name="email" class="inp" required>

            <label>Mot de passe</label>
            <input type="password" name="mot_de_passe" class="inp" required>

            <button type="submit" class="bouton_inscrire">S'inscrire</button>
        </form>

        <?php
            if ($erreur) echo "<p style='color:red;text-align:center;margin-top:10px;'>$erreur</p>";
            if ($success) echo "<p style='color:green;text-align:center;margin-top:10px;'>$success</p>";
        ?>
        <p class="lien_connection">
            Déjà un compte ? <a href="../index.php">Se connecter</a>
        </p>
    </div>
</body>
</html>