<?php 
include "../includes/header2.php";
require_once "../utils/db.php";
$conn = connexion();
$usager_id = $_SESSION['user']['id'];
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $emprunt_id = intval($_POST['emprunt_id']);
    $verif = $conn->prepare("SELECT livre_id FROM emprunts WHERE id = ? AND usager_id = ? AND rendu = 0");
    $verif->execute([$emprunt_id, $usager_id]);
    $resultat = $verif->fetch();

    if ($resultat) {
        $livre_id = $resultat['livre_id'];
        $update = $conn->prepare("UPDATE emprunts SET rendu = 1 WHERE id = ?");
        $update->execute([$emprunt_id]);
        $updateLivre = $conn->prepare("UPDATE livres SET stock = stock + 1 WHERE id = ?");
        $updateLivre->execute([$livre_id]);

        $message = "Livre retourné avec succès.";
    } else {
        $message = "Emprunt invalide.";
    }
}
$stmt = $conn->prepare("
    SELECT e.id, l.titre
    FROM emprunts e
    JOIN livres l ON e.livre_id = l.id
    WHERE e.usager_id = ? AND e.rendu = 0");
$stmt->execute([$usager_id]);
$emprunts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<form method="post" style="max-width: 500px; margin: 20px auto; padding: 20px; background: #fff; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); font-family: 'Segoe UI', sans-serif;">
    <label for="emprunt_id">Sélectionner un livre à retourner :</label>
    <select name="emprunt_id" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 6px; font-size: 16px; margin-bottom: 15px;">
        <?php foreach ($emprunts as $emprunt): ?>
            <option value="<?php echo $emprunt['id'] ?>"> <?= htmlspecialchars($emprunt['titre']) ?></option>
        <?php endforeach; ?>
    </select>
    <input type="submit" value="Retourner" style="background-color: #004080; color: white; padding: 12px 20px; border: none; border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer;">
</form><br><br>
<?php if ($message): ?>
<p><?= $message ?></p>
<?php endif;
include "../includes/footer.php" ;?>

