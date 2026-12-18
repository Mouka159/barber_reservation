<?php

require_once "../admis/db.php";

if (isset($_POST['envoyer'])) {

    $username = $_POST['nom_user'] ?? '';
    $email = $_POST['email_user'] ?? '';
    $telephone = $_POST['telephone'] ?? '';
    $password = $_POST['mdp'] ?? '';

    $username = trim($username);
    $email = trim($email);
    $telephone = trim($telephone);

    if ($username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $telephone === '' || $password === '') {
        header("Location: ../page/inscription.php?error=invalid");
        exit();
    }

    $sql = "SELECT * FROM utilisateurs WHERE email_user = ?";
    $smt = $pdo->prepare($sql);
    $smt->execute([$email]);
    $user = $smt->fetch();

    if ($user) {

        $message = "Email existe déjà";

    } else {

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO utilisateurs
                (nom_user, email_user, telephone, mdp)
                VALUES
                (:nom, :email, :telephone, :mdp)";

        $smt = $pdo->prepare($sql);

        $smt->execute([
            'nom' => $username,
            'email' => $email,
            'telephone' => $telephone,
            'mdp' => $hashedPassword
        ]);

        header("Location: ../page/connexion.php?email=" . urlencode($email));
        exit();
    }
}
?>