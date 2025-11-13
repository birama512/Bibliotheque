<?php 
include "../includes/header.php" ;
require_once "../utils/db.php" ;
$connexion = connexion();
if(isset($_GET["id"])){
    $id = $_GET["id"];
    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $titre = $_POST['titre'];
        $auteur = $_POST['auteur'];
        $annee = $_POST['annee'];
        $stock = intval($_POST["stock"]);
        $stmt = $connexion->prepare("UPDATE livres SET titre=?, auteur=?, annee_publication=?, stock=? WHERE id=?");
        $stmt->execute([$titre, $auteur, $annee,$stock, $id]);
        header("Location: liste_livres.php");
        exit();
    }
    $stmt = $connexion->prepare("SELECT * FROM livres WHERE id = ?");
    $stmt->execute([$id]);
    $livre = $stmt->fetch(PDO::FETCH_ASSOC);
}else{
    echo "id du livre manquant" ;
    exit();
}

?>
<div style="margin: 20px auto; background: #ffffff; padding: 30px; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
    <form method="post" style="display: flex; flex-direction: column; gap: 10px;">
    <label style="font-weight: bold;">Titre :</label>
    <input type="text" name="titre" value="<?= htmlspecialchars($livre['titre']) ?>" required style="padding: 10px;width: 400px; border: 1px solid #ccc; border-radius: 5px;">
    <label style="font-weight: bold;">Auteur :</label>
    <input type="text" name="auteur" value="<?= htmlspecialchars($livre['auteur']) ?>" required style="padding: 10px;width: 400px; border: 1px solid #ccc; border-radius: 5px;">
    <label style="font-weight: bold;">Année :</label>
    <input type="number" name="annee" value="<?= htmlspecialchars($livre['annee_publication']) ?>" required style="padding: 10px;width: 400px; border: 1px solid #ccc; border-radius: 5px;">
    <label style="font-weight: bold;">Stock :</label>
    <input type="number" name="stock" value="<?= htmlspecialchars($livre['stock']) ?>" required style="padding: 10px;width: 400px; border: 1px solid #ccc; border-radius: 5px;">
    <input type="submit" value="Enregistrer" style="padding: 12px; background-color: #004080; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">
    </form>
</div>
<?php include "../includes/footer.php" ; ?>