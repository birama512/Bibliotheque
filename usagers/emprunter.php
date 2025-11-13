<?php 
include "../includes/header2.php";
require_once "../utils/db.php";
$connexion=connexion();
$message="";
if($_SERVER['REQUEST_METHOD']=="POST"){
    $livre_id=intval($_POST["livre_id"]);
    $usager_id=$_SESSION["user"]["id"];
    $date_emprunt=date('Y-m-d');
    $duree_jours=7;
    $date_retour=date('Y-m-d',strtotime("+$duree_jours days"));
    $verification = $connexion->prepare("SELECT stock FROM livres WHERE id = ?");
    $verification->execute([$livre_id]);
    $livre = $verification->fetch();
    if($livre && $livre['stock']>0){
        $inserer=$connexion->prepare("INSERT INTO emprunts (livre_id,usager_id,date_emprunt,date_retour) VALUES (?,?,?,?)");
        $inserer->execute([$livre_id,$usager_id,$date_emprunt,$date_retour]);
        $update=$connexion->prepare("UPDATE livres SET stock=stock-1 WHERE id=?");
        $update->execute([$livre_id]);
        $message="Livre emprunté avec succes" ;
    }else{
        $message= "Livre indisponible!";
    }
}

$livres=$connexion->prepare("SELECT * FROM livres WHERE stock>0");
$livres->execute();
$livres=$livres->fetchAll(PDO::FETCH_ASSOC);
?>
    <form action="" method="post" style="max-width: 500px; margin: 70px auto; padding: 20px; background: #fff; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); font-family: 'Segoe UI', sans-serif;">
        <select name="livre_id" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; margin-bottom: 15px;">
            <?php foreach ($livres as $livre): ?>
                <option value="<?php echo $livre['id']; ?>"><?php echo htmlspecialchars($livre["titre"]) ?> (stock:<?php echo $livre["stock"] ?>)</option>
            <?php endforeach; ?>
        </select>
        <input type="submit" value="Emprunter" style="background-color: #004080; color: white; padding: 12px 20px; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer;">
    </form><br>
    <?php if ($message): ?>
    <p style="text-align: center; font-weight: bold; margin-top: 20px; color:green;">
        <?= $message ?>
    </p>
<?php endif;
include "../includes/footer.php"?>
