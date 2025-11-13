<?php
include "../includes/header.php" ;
require_once"../utils/db.php";
$connexion = connexion();
if (isset($_GET["supprimer"])) {
    $id = intval($_GET["supprimer"]);
    $delete = $connexion->prepare("DELETE FROM usagers WHERE id = ? AND role = 'usager'");
    $delete->execute([$id]);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}
$requete = $connexion->query("SELECT * FROM usagers WHERE role='usager' ");
$usagers = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
    <div style=" margin: 50px auto;">
    <table border="1" style="width: 1000px;height: 100px; border-collapse: collapse; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <thead style="background-color: #004080; color: white;">
            <tr>
                <th style="padding: 12px;">Prénom</th>
                <th style="padding: 12px;">Nom</th>
                <th style="padding: 12px;">Email</th>
                <th style="padding: 12px;">Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($usagers as $usager): ?>
            <tr style="text-align: center; background-color: #f9f9f9; ">
                <td style="padding: 10px;"><?php echo htmlspecialchars($usager["prenom"]) ?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($usager["nom"]) ?></td>
                <td style="padding: 10px;"><?php echo htmlspecialchars($usager["email"]) ?></td>
                <td style="padding: 10px;">
                    <a href="?supprimer=<?= $usager["id"] ?>" onclick="return confirm('Confirmer la suppression de cet usager ?')" style="color: red; text-decoration: none; font-weight: bold;">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include "../includes/footer.php" ?>