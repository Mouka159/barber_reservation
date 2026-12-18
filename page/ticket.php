
<?php
require_once("../admis/db.php");

$id = $_GET['id'] ?? $_GET['id_reservation'] ?? 0;
$id = filter_var($id, FILTER_VALIDATE_INT);

$reservation = false;
if ($id) {
    $sql = "SELECT r.*, s.nom_service, e.nom_employe
            FROM reservation r
            JOIN services s ON s.id_service = r.id_service
            JOIN employes e ON e.id_employe = r.id_employe
            WHERE r.id_reservation = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $reservation = $stmt->fetch(PDO::FETCH_ASSOC);
}

if (!$reservation) {
    http_response_code(404);
    ?>
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Ticket introuvable</title>
        <link rel="stylesheet" href="../css/ticket.css">
    </head>
    <body>
        <div class="ticket">
            <div class="top">
                <h1>Barber & Coiffeuse</h1>
                <span>Ticket de réservation</span>
            </div>
            <div class="content">
                <p>Réservation introuvable. Vérifiez le lien du ticket (paramètre <code>id</code>).</p>
            </div>
        </div>
    </body>
    </html>
    <?php
    exit;
}

$photo = $reservation['photo_style'] ?? $reservation['image_service'] ?? '';
$photoSrc = $photo !== ''
    ? (preg_match('#^(https?:)?//#', $photo) ? $photo : '../uploade/' . ltrim($photo, '/'))
    : '';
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
        RES-<?= htmlspecialchars((string) $reservation['id_reservation']); ?>
    </div>
 
    <div class="content">
 
        <div class="item">
            <span>Nom du client</span>
            <strong><?= htmlspecialchars((string) ($reservation['nom_user'] ?? '')); ?></strong>
        </div>
 
        <div class="item">
            <span>Service</span>
            <strong><?= htmlspecialchars((string) ($reservation['nom_service'] ?? '')); ?></strong>
        </div>
 
        <div class="item">
            <span>Email</span>
            <strong><?= htmlspecialchars((string) ($reservation['email_user'] ?? '')); ?></strong>
        </div>
 
        <div class="item">
            <span>Téléphone</span>
            <strong><?= htmlspecialchars((string) ($reservation['telephone'] ?? '')); ?></strong>
        </div>
 
        <div class="item">
            <span>Barber</span>
            <strong><?= htmlspecialchars((string) ($reservation['nom_employe'] ?? '')); ?></strong>
        </div>
 
        <div class="item">
            <span>Date</span>
            <strong><?= htmlspecialchars((string) ($reservation['date_rdv'] ?? '')); ?></strong>
        </div>
 
        <div class="item">
            <span>Heure</span>
            <strong><?= htmlspecialchars((string) ($reservation['heure_rdv'] ?? '')); ?></strong>
        </div>
 
    </div>
 
    <div class="style">
        <h3>Style choisi</h3>
        <?php if ($photoSrc !== ''): ?>
         <img src="<?= htmlspecialchars($photoSrc); ?>" alt="Coupe choisie">
        <?php else: ?>
         <p>Aucune image de style.</p>
        <?php endif; ?>
    </div>

 
</div>
 
</body>
</html>