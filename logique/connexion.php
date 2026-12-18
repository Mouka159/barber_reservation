<?php
require_once  "../admis/db.php";
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email_user'] ?? '');
    $password = $_POST['mdp'] ?? '';

  //verification de l'utilisateur
    $sql = "SELECT * FROM utilisateurs WHERE email_user = ?";
    $smt = $pdo->prepare($sql);
    $smt->execute([$email]);
    $user = $smt->fetch();

    if ($user) {
        // Vérification du mot de passe haché
        if (password_verify($password, $user['mot_de_passe'])) {
             // Création de la session
            $_SESSION['user_id'] = $user['id_utilisateur'];
            $_SESSION['user_name'] = $user['nom_user'];
            header('Location: ../page/acceuil.php');
            exit();
        } else {
            header('Location: ../page/connexion.php?error=wrong_password');
            exit();
        }
    } else {
        header('Location: ../page/connexion.php?error=user_not_found');
        exit();
    }
}
?>
