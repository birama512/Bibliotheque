<?php 
include "../includes/header2.php";
require_once "../utils/db.php";
$connexion = connexion();
$usager_id = $_SESSION['user']['id'];
$stmt= $connexion->prepare("SELECT e.id,l.titre,e.date_emprunt,e.date_retour,e.rendu
FROM emprunts e
INNER JOIN livres l ON e.livre_id=l.id
WHERE e.usager_id=?
ORDER BY e.date_emprunt DESC");
$stmt->execute([$usager_id]);
$emprunts= $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
    <?php if(empty($emprunts)): ?>
    <p>Vous n'avez emprunté aucun livre</p>
    <?php else: ?>
    <div style=" margin: 50px auto;">
    <table border="1" style="width: 1000px;height: 100px; border-collapse: collapse; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <tr style="background-color: #004080; color: white;">
            <th style="padding: 12px;">Livre</th>
            <th style="padding: 12px;">Date emprunt</th>
            <th style="padding: 12px;">Date retour</th>
            <th style="padding: 12px;">Statut</th>
        </tr>
        <?php foreach ($emprunts as $emprunt): ?>
            <tr style="text-align: center; background-color: #f9f9f9; ">
                <td style="padding: 10px;"><?php echo htmlspecialchars($emprunt["titre"])?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($emprunt["date_emprunt"])?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($emprunt["date_retour"])?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($emprunt["rendu"])? "✅ rendu" : "❌ En cours"  ?></td>
            </tr>
            <?php endforeach;?>
    </table>
    </div>
    <?php endif;
    include "../includes/footer.php" ; ?>
