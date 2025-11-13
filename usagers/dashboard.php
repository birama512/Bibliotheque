<?php
include "../includes/header2.php" ;
require_once "../utils/db.php";
$connexion = connexion();
$usager_id = $_SESSION["user"]["id"];
$livresRendus = $connexion->query("SELECT COUNT(*) FROM emprunts WHERE rendu=1 AND usager_id=$usager_id")->fetchColumn();
$livresDisponibles = $connexion->query("SELECT COUNT(*) FROM livres WHERE stock>0")->fetchColumn();
$livresEmpruntes = $connexion->query("SELECT COUNT(*) FROM emprunts WHERE rendu=0 AND usager_id=$usager_id")->fetchColumn();
?>
<div style="padding: 30px;">
    <h1 style="margin-bottom: 20px;">Tableau de bord</h1>
    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px; background: #e6f2ff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
            <h3>📚 Livres disponibles</h3>
            <p style="font-size: 2rem;"><?= $livresDisponibles ?></p>
        </div>
        <div style="flex: 1; min-width: 200px; background: #f9f0ff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
            <h3>📖 Livres empruntés</h3>
            <p style="font-size: 2rem;"><?= $livresEmpruntes ?></p>
        </div>
        <div style="flex: 1; min-width: 200px; background: #fff7e6; padding: 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
            <h3>📖 Livres rendus</h3>
            <p style="font-size: 2rem;"><?= $livresRendus ?></p>
        </div>
    </div>
    <div style="text-align: center; margin-top: 50px;">
       <h1 style="font-size: 5rem; color: #004080; font-weight: bold;">📘 Bibliothèque UIDT</h1>
    </div>
</div>
<?php include "../includes/footer.php";?>


