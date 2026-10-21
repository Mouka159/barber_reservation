
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>codeqr - barber & coiffure</title>
    <link rel="stylesheet" href="../css/codeqr.css">
</head>
<body>
    <div class="codeqr"  action="../logique/codeqr.php" method="post">
        <img src="../img/qrcode_<?= date('Ymd') ?>.svg" alt="QR Code">
    </div>
     
     
</body>
</html>