<?php
require_once "../admis/db.php";
require_once "../include/auth_security.php";
startAuthSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    header("Location: ../page/inscription.php?error=csrf");
    exit();
}

$username = $_POST['nom_user'] ?? '';
$email = $_POST['email_user'] ?? '';
$telephone = $_POST['telephone'] ?? '';
$password = $_POST['mdp'] ?? '';

if (!is_string($username) || !is_string($email) || !is_string($telephone) || !is_string($password)) {
    header("Location: ../page/inscription.php?error=invalid");
    exit();
}

$username = trim($username);
$email = strtolower(trim($email));
$telephone = trim($telephone);
$passwordLength = preg_match_all('/./us', $password, $passwordCharacters);

if (
    $username === ''
    || strlen($username) > 100
    || !filter_var($email, FILTER_VALIDATE_EMAIL)
    || strlen($email) > 150
    || !preg_match('/^\+?[0-9\s().-]{7,20}$/', $telephone)
    || $passwordLength === false
    || $passwordLength < 12
    || strlen($password) > 72
) {
    header("Location: ../page/inscription.php?error=invalid");
    exit();
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare(
    'INSERT INTO utilisateurs (nom_user, email_user, telephone, mdp) VALUES (:nom, :email, :telephone, :mdp)'
);

try {
    $stmt->execute([
        'nom' => $username,
        'email' => $email,
        'telephone' => $telephone,
        'mdp' => $hashedPassword,
    ]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        header("Location: ../page/inscription.php?error=registration");
        exit();
    }

    throw $e;
}

header("Location: ../page/connexion.php?registered=1");
exit();
?>