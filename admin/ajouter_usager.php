<?php
include "../includes/header.php" ;
require_once "../utils/db.php";
$connexion=connexion();
if($_SERVER["REQUEST_METHOD"]=="POST"){
    $prenom=htmlspecialchars($_POST["prenom"]);
    $nom=htmlspecialchars($_POST["nom"]);
    $email=htmlspecialchars($_POST["email"]);
    $motDePasse=htmlspecialchars($_POST["mot_de_passe"]);
    $role=htmlspecialchars($_POST["role"]);
    $check=$connexion->prepare("SELECT * FROM usagers WHERE email=?");
    $check->execute([$email]);
    if($check->rowCount()>0){
    $message="Cet email est deja utilisé" ;
}else{
    $query=$connexion->prepare("INSERT INTO usagers (prenom,nom,email,mot_de_passe,role) VALUES (?,?,?,?,?)");
    $query->execute([$prenom,$nom,$email,$motDePasse,$role]);
    $message="Usager ajouté avec succés!" ;
}
}
?>
<div style="margin: 10px auto; background: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
    <form action="" method="post" style="display: flex; flex-direction: column; gap: 5px;">
        <label for="prenom" style="font-weight: bold;">Prénom</label>
        <input type="text" name="prenom" required style="padding: 10px;width: 400px; border: 1px solid #ccc; border-radius: 5px;">
        <label for="nom" style="font-weight: bold;">Nom</label>
        <input type="text" name="nom" required style="padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
        <label for="email" style="font-weight: bold;">Email</label>
        <input type="email" name="email" required style="padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
        <label for="mot_de_passe" style="font-weight: bold;">Mot de passe</label>
        <input type="password" name="mot_de_passe" required style="padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
        <label for="role" style="font-weight: bold;">Rôle</label>
        <select name="role" required style="padding: 10px; border: 1px solid #ccc; border-radius: 5px;">
            <option value="usager">Usager</option>
            <option value="admin">Admin</option>
        </select>
        <input type="submit" value="Ajouter" style="padding: 12px; background-color: #004080; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">
    </form>
    <?php if(isset($message)) echo "<p style='margin-top: 20px; text-align: center; color: green; font-weight: bold;'>$message</p>"; ?>
</div>
<?php include "../includes/footer.php" ; ?>

