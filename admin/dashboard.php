<?php
include "../includes/header.php" ;
require_once "../utils/db.php";
$connexion = connexion();
$totalLecteurs = $connexion->query("SELECT COUNT(*) FROM usagers WHERE role='usager'")->fetchColumn();
$totalLivres = $connexion->query("SELECT COUNT(*) FROM livres")->fetchColumn();
$totalEmprunts = $connexion->query("SELECT COUNT(*) FROM emprunts WHERE rendu=0")->fetchColumn();
?>
<div style="padding: 30px;">
    <h1 style="margin-bottom: 20px;">Tableau de bord</h1>
    <div style="display: flex; gap: 20px; flex-wrap: wrap;">
        <div style="flex: 1; min-width: 200px; background: #e6f2ff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
            <h3>📚 📚Total Livres</h3>
            <p style="font-size: 2rem;"><?= $totalLivres ?></p>
        </div>
        <div style="flex: 1; min-width: 200px; background: #f9f0ff; padding: 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
            <h3>👥👥 Total Lecteurs</h3>
            <p style="font-size: 2rem;"><?= $totalLecteurs ?></p>
        </div>
        <div style="flex: 1; min-width: 200px; background: #fff7e6; padding: 20px; border-radius: 10px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
            <h3>📖📖 Emprunts</h3>
            <p style="font-size: 2rem;"><?= $totalEmprunts ?></p>
        </div>
    </div>
    <div style="text-align: center; margin-top: 50px;">
       <h1 style="font-size: 5rem; color: #004080; font-weight: bold;">📘 Bibliothèque UIDT</h1>
    </div>
</div>
<?php include "../includes/footer.php"; ?>
