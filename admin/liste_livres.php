<?php
include "../includes/header.php" ;
require_once "../utils/db.php" ;
$connexion = connexion();
$query=("SELECT * FROM livres");
$stmt= $connexion->prepare(($query));
$stmt->execute();
$livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
$emprunts=$connexion->query("SELECT
    livres.id,
    livres.titre,
    livres.auteur,
    livres.annee_publication,
    CONCAT(usagers.prenom, ' ', usagers.nom) AS nom_usager,
    emprunts.date_emprunt,
    emprunts.date_retour,
    emprunts.rendu
FROM emprunts
INNER JOIN livres ON emprunts.livre_id = livres.id
INNER JOIN usagers ON emprunts.usager_id = usagers.id
WHERE emprunts.rendu = 0
ORDER BY emprunts.date_emprunt DESC;");
if(isset($_GET['supprimer'])){
    $id = intval($_GET['supprimer']);
    $connexion->prepare("DELETE FROM livres WHERE id = ?")->execute([$id]);
    header("Location: liste_livres.php");
    exit;
}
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
                <td style="padding: 10px;"><a href="modifier_livre.php?id=<?= $livre['id'] ?>">Modifier</a>
                <a href="?supprimer=<?= $livre['id'] ?>" onclick="return confirm('Confirmer la suppression ?')">Supprimer</a>
            </td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>


<div style=" margin: 5px auto;">
    <h3 style="text-align: center; color: #004080; margin-bottom: 5px;">Livres empruntés</h3>
    <table border="1" style="width: 1000px;height: 50px; border-collapse: collapse; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <thead style="background-color: #004080; color: white;">
            <tr>
            <th style="padding: 12px;">Titre</th>
            <th style="padding: 12px;">Auteur</th>
            <th style="padding: 12px;">Année</th>
            <th style="padding: 12px;">Emprunté par</th>
            <th style="padding: 12px;">Date d'emprunt</th>
            <th style="padding: 12px;">Á rendre avant le</th>
            <th></th>
        </tr>
        </thead>
        <?php foreach ($emprunts as $livre): ?>
            <tr style="text-align: center; background-color: #f9f9f9; ">
                <td style="padding: 10px;"><?= htmlspecialchars($livre['titre']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($livre['auteur']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($livre['annee_publication']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($livre['nom_usager']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($livre['date_emprunt']) ?></td>
                <td style="padding: 10px;"><?= htmlspecialchars($livre['date_retour']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</div>
    <?php include "../includes/footer.php" ; ?>