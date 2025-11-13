<?php 
include "../includes/header.php";
require_once "../utils/db.php";
$connexion = connexion();
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = htmlspecialchars($_POST['titre']);
    $auteur = htmlspecialchars($_POST['auteur']);
    $annee = htmlspecialchars($_POST['annee']);
    $stock = intval($_POST["stock"]);

    $stmt = $connexion->prepare("INSERT INTO livres (titre, auteur, annee_publication,stock) VALUES (?, ?, ?,?)");
    $stmt->execute([$titre, $auteur, $annee,$stock]);

    $message = "Livre ajouté avec succès.";
}
?>
<div style=" margin: 25px auto; background: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
    <form action="" method="post" style="display: flex; flex-direction: column;">
        <label style="font-weight: bold;">Titre :</label>
        <input type="text" name="titre" required style="padding: 10px;width: 400px; border: 1px solid #ccc; border-radius: 5px;"><br>
        <label style="font-weight: bold;">Auteur :</label>
        <input type="text" name="auteur" required style="padding: 10px;width: 400px; border: 1px solid #ccc; border-radius: 5px;"><br>
        <label style="font-weight: bold;">Année :</label>
        <input type="text" name="annee" required style="padding: 10px;width: 400px; border: 1px solid #ccc; border-radius: 5px;"><br>
        <label style="font-weight: bold;">Stock :</label>
        <input type="number" name="stock" min="1" required style="padding: 10px;width: 400px; border: 1px solid #ccc; border-radius: 5px;"><br>
        <input type="submit" value="Ajouter" style="padding: 12px; background-color: #004080; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">
    </form>
   <?php if(isset($message)) echo "<p style='margin-top: 20px; text-align: center; color: green; font-weight: bold;'>$message</p>"; ?>
</div>
<?php include "../includes/footer.php" ?>