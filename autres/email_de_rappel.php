<?php
require_once "../utils/db.php";
require '../lib/PHPMailer/src/Exception.php';
require '../lib/PHPMailer/src/PHPMailer.php';
require '../lib/PHPMailer/src/SMTP.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
$connexion = connexion();
$stmt = $connexion->prepare("
    SELECT usagers.email, usagers.prenom, usagers.nom, l.titre, e.date_retour
    FROM emprunts e
    INNER JOIN usagers ON usagers.id = e.usager_id
    INNER JOIN livres l ON l.id = e.livre_id
    WHERE e.rendu = 0
    AND CURDATE() <= e.date_retour
");
$stmt->execute();
$emprunts = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($emprunts as $emprunt) {
    $mail = new PHPMailer(true);
    $mail->SMTPOptions = [
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true,
        ]
    ];
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'biramalaminesow@gmail.com';
        $mail->Password = 'pqwl izjn voze csld';
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;
        $mail->setFrom('biramalaminesow@gmail.com', 'Bibliotheque UIDT');
        $mail->addAddress($emprunt["email"]);
        $objet = "Rappel de retour de livre emprunte";
        $message = "Bonjour " . $emprunt["prenom"] . " " . $emprunt["nom"] . ",\r\n";
        $message .= "Ceci est un message de rappel concernant le livre '" . $emprunt["titre"] . "' que vous avez emprunte.\r\n";
        $message .= "La date de retour prevue est le : " . $emprunt["date_retour"] . "\r\n";
        $message .= "Merci de rendre le livre a temps afin d'eviter toute sanction.\r\n";
        $message .= "Cordialement responsable de la Bibliotheque";
        $mail->Subject = $objet;
        $mail->Body= $message;
        $mail->isHTML(false);
        $mail->send();
        echo "Email envoyé à : ".$emprunt["email"]."<br>";
    } catch (Exception $e) {
        echo "Échec de l'envoi à ".$emprunt["email"]."<br>";
    }
}
?>