<?php
session_start();
require_once "utils/db.php" ;
$connexion=connexion();
if($_SERVER["REQUEST_METHOD"] === "POST"){
    $email=htmlspecialchars($_POST["email"]);
    $motDePasse=htmlspecialchars($_POST["mot_de_passe"]);
    $query="SELECT * FROM usagers WHERE email=? AND mot_de_passe=?" ;
    $stmt= $connexion->prepare($query) ;
    $stmt->execute([$email,$motDePasse]);
    $user=$stmt->fetch(PDO::FETCH_ASSOC);
    if($user){
        $_SESSION['user']=$user;
        if($user['role']=="admin"){
            header("Location: admin/dashboard.php");
        }else{
            header("Location: usagers/dashboard.php");
        }
    }else{
        $erreur="Email ou mot de passe incorrect";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
            font-family: 'Segoe UI', sans-serif;
            background: url('images/bibliotheque.jpeg') no-repeat center center fixed;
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
        .inp2{
            width: 100%;
            padding: 10px;
            background-color: #2193b0;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;

        }
        .inp2:hover{
            background-color: #197a93;
        }
    </style>
</head>
<body>
    <div class="formulaire">
        <h2>Connexion</h2>
        <form action="" method="post">
          <label for="email">email</label>
          <input type="text" name="email" class="inp"><br><br>
          <label for="password">mot de passe</label>
          <input type="password" name="mot_de_passe" class="inp"><br><br>
          <input type="submit" value="Se Connecter" class="inp2">
          </form>
        <?php if(isset($erreur)) echo "<p style='color:red;text-align: center;margin-top: 10px;'>$erreur</p>" ; ?>
        <p style="text-align: center; margin-top: 15px;">
            <a href="autres/inscription.php" class="btn-inscrire">Créer un compte</a>
        </p>
    </div>
</body>
</html>