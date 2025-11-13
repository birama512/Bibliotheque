<?php 
include "../includes/header2.php";
require_once "../utils/db.php";
$connexion=connexion();
$stmt=$connexion->prepare("SELECT * FROM livres");
$stmt->execute();
$livres=$stmt->fetchAll(PDO::FETCH_ASSOC);
?>
    <div style=" margin: 50px auto;">
      <h3 style="text-align: center; color: #004080; margin-bottom: 20px;">Livres disponibles</h3>
      <table border="1" style="width: 1000px;height: 100px; border-collapse: collapse; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
         <thead style="background-color: #004080; color: white;">
            <tr>
              <th style="padding: 12px;">Titre</th>
              <th style="padding: 12px;">Auteur</th>
              <th style="padding: 12px;">Année</th>
              <th style="padding: 12px;">Stock</th>
              <th></th>
            </tr>
         </thead>
         <?php foreach ($livres as $livre): ?>
            <tr style="text-align: center; background-color: #f9f9f9; ">
                <td style="padding: 10px;"><?= htmlspecialchars($livre['titre']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($livre['auteur']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($livre['annee_publication']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($livre['stock']) ?></td>
            </tr>
         <?php endforeach; ?>
      </table>
    </div>
<?php include "../includes/footer.php"; ?>