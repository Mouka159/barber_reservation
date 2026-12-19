<?php
require_once("../admis/db.php");
require_once "../include/auth_security.php";
startAuthSession();

$user_id = $_SESSION['id_user'] ?? null;
if ($user_id === null) {
    header("Location: ../page/connexion.php?error=connexion");
    exit();
}

if (isset($_POST['submit'])) {
    $nom = trim($_POST['nom_user'] ?? '');
    $nom_service = trim($_POST['nom_service'] ?? '');
    $email = trim($_POST['email_user'] ?? '');
    $tel = trim($_POST['telephone'] ?? '');
    $nom_employe = trim($_POST['nom_employe'] ?? '');
    $date_reservation = trim($_POST['date_rdv'] ?? '');
    $heure_reservation = trim($_POST['heure_rdv'] ?? '');
    $photo_style = '';
    $uploadedFilePath = null;

    if ($nom === '' || $nom_service === '' || $email === '' || $tel === '' ||
        $nom_employe === '' || $date_reservation === '' || $heure_reservation === '') {
        header("Location: ../page/reservation.php?error=invalid");
        exit();
    }

    //insertion de l image (nom) et l image dans un dossier
    if (isset($_FILES['photo_style']) && $_FILES['photo_style']['error'] !== UPLOAD_ERR_NO_FILE) {
        $upload = $_FILES['photo_style'];
        if ($upload['error'] !== UPLOAD_ERR_OK) {
            die("L'envoi de l'image a échoué (code " . (int) $upload['error'] . ").");
        }

        if ($upload['size'] > 5 * 1024 * 1024) {
            die("L'image ne doit pas dépasser 5 Mo.");
        }

        $imageInfo = getimagesize($upload['tmp_name']);
        $allowedTypes = [
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
        ];
        if ($imageInfo === false || !isset($allowedTypes[$imageInfo[2]])) {
            die("Format non autorisé. Seules les images JPG et PNG sont acceptées.");
        }

        $targetDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploade';
        if (!is_dir($targetDir) || !is_writable($targetDir)) {
            die("Le dossier uploade est introuvable ou inaccessible en écriture.");
        }

        $photo_style = 'img_' . date('Ymd_His') . '.' . $allowedTypes[$imageInfo[2]];
        $uploadedFilePath = $targetDir . DIRECTORY_SEPARATOR . $photo_style;
        if (!move_uploaded_file($upload['tmp_name'], $uploadedFilePath)) {
            die("Impossible d'enregistrer l'image dans le dossier uploade.");
        }
    }

    try {
        $serviceStmt = $pdo->prepare("SELECT id_service FROM services WHERE nom_service = ?" );
        $serviceStmt->execute([$nom_service]);
        $service = $serviceStmt->fetch(PDO::FETCH_ASSOC);

        $employeeStmt = $pdo->prepare("SELECT id_employe FROM employes WHERE nom_employe = ?");
        $employeeStmt->execute([$nom_employe]);
        $employee = $employeeStmt->fetch(PDO::FETCH_ASSOC);

        if (!$service || !$employee) {
            if ($uploadedFilePath !== null && is_file($uploadedFilePath)) {
                unlink($uploadedFilePath);
            }
            header("Location: ../page/reservation.php?error=invalid");
            exit();
        }

        $sql = "INSERT INTO reservation
                (id_user, nom_service, nom_employe,nom_user, email_user, telephone,
                 date_rdv, heure_rdv, photo_style)
                VALUES
                (:id_user, :nom_service, :nom_employe, :nom_user, :email_user, :telephone,
                 :date_reservation, :heure_reservation, :photo_style)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':id_user' => $user_id,
            ':nom_service' => $nom_service,
            ':nom_employe' => $nom_employe,
            ':nom_user' => $nom,
            ':email_user' => $email,
            ':telephone' => $tel,
            ':date_reservation' => $date_reservation,
            ':heure_reservation' => $heure_reservation,
            ':photo_style' => $photo_style,
        ]);

        $id_reservation = (int) $pdo->lastInsertId();

        require_once '../logique/codeqr.php';
        header("Location: ../page/ticket.php?id=" . $id_reservation);
        exit();
    } catch (PDOException $e) {
        if ($uploadedFilePath !== null && is_file($uploadedFilePath)) {
            unlink($uploadedFilePath);
        }
        throw $e;
    }

   // header("Location: ../page/acceuil.php");
   // exit();
}
