<?php
require_once  "../admis/db.php";
require_once "../include/auth_security.php";
startAuthSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    header('Location: ../page/connexion.php?error=csrf');
    exit();
}

$email = $_POST['email_user'] ?? '';
$password = $_POST['mdp'] ?? '';

if (!is_string($email) || !is_string($password)) {
    header('Location: ../page/connexion.php?error=credentials');
    exit();
}

$email = strtolower(trim($email));
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150 || strlen($password) > 72) {
    header('Location: ../page/connexion.php?error=credentials');
    exit();
}

$stmt = $pdo->prepare('SELECT id_user, nom_user, email_user, mdp FROM utilisateurs WHERE email_user = ?');
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user || !password_verify($password, $user['mdp'])) {
    header('Location: ../page/connexion.php?error=credentials');
    exit();
}

if (password_needs_rehash($user['mdp'], PASSWORD_DEFAULT)) {
    $newHash = password_hash($password, PASSWORD_DEFAULT);
    $update = $pdo->prepare('UPDATE utilisateurs SET mdp = ? WHERE id_user = ?');
    $update->execute([$newHash, $user['id_user']]);
}

session_regenerate_id(true);
$_SESSION['id_user'] = (int) $user['id_user'];
$_SESSION['nom_user'] = $user['nom_user'];
unset($_SESSION['csrf_token']);

header('Location: ../page/acceuil.php');
exit();
?>
