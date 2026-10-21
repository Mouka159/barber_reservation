

<?php
require_once("../admis/db.php");
 
$id = $_GET['id'] ?? 0;
 
$sql = "SELECT * FROM reservation WHERE id_reservation = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
 
$reservation = $stmt->fetch(PDO::FETCH_ASSOC);
 
//if (!$reservation) {
  //  die("Réservation introuvable.");
//}
?>
 
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ticket de réservation</title>
<link rel="stylesheet" href="../css/ticket.css">
</head>
<body>
 
<div class="ticket">
 
    <div class="top">
        <h1> Barber & Coiffeuse</h1>
        <span>Ticket de réservation</span>
    </div>
 
    <div class="success">
         Réservation confirmée
    </div>
 
    <div class="code">
        RES-<?= $reservation['id_reservation']; ?>
    </div>
 
    <div class="content">
 
        <div class="item">
            <span>Nom du client</span>
            <strong><?= htmlspecialchars($reservation['nom_user']); ?></strong>
        </div>
 
        <div class="item">
            <span>Service</span>
            <strong><?= htmlspecialchars($reservation['nom_service']); ?></strong>
        </div>
 
        <div class="item">
            <span>Email</span>
            <strong><?= htmlspecialchars($reservation['email_user']); ?></strong>
        </div>
 
        <div class="item">
            <span>Téléphone</span>
            <strong><?= htmlspecialchars($reservation['telephone']); ?></strong>
        </div>
 
        <div class="item">
            <span>Barber</span>
            <strong><?= htmlspecialchars($reservation['nom_employe']); ?></strong>
        </div>
 
        <div class="item">
            <span>Date</span>
            <strong><?= htmlspecialchars($reservation['date_rdv']); ?></strong>
        </div>
 
        <div class="item">
            <span>Heure</span>
            <strong><?= htmlspecialchars($reservation['heure_rdv']); ?></strong>
        </div>
 
    </div>
 
    <div class="style">
        <h3>Style choisi</h3>
 
         <img src="<?= htmlspecialchars($reservation['image_service']); ?>" alt="Coupe choisie">
    </div>

 
</div>
 
</body>
</html>