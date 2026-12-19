
<?php
require_once "../include/auth_security.php";
startAuthSession();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | Barber & Coiffeuse</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="../css/inscription.css">
</head>
<body>

<section class="inscription-section">
    <div class="container">

        <div class="logo">
            <i class="fa-solid fa-scissors"></i>
            <span>BARBER <strong>& COIFFEUSE</strong></span>
        </div>

        <div class="form-header">
            <h1>Créer un compte</h1>
            <p>Rejoignez notre univers beauté et prenez rendez-vous facilement.</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <p class="error-message" role="alert">
                <?= $_GET['error'] === 'csrf'
                    ? 'La session du formulaire a expiré. Veuillez réessayer.'
                    : ($_GET['error'] === 'registration'
                        ? 'Impossible de créer le compte avec ces informations. Vérifiez les champs ou connectez-vous.'
                        : 'Veuillez vérifier les informations saisies. Le mot de passe doit contenir au moins 12 caractères.') ?>
            </p>
        <?php endif; ?>

        <form action="../logique/inscription.php" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(getCsrfToken(), ENT_QUOTES, 'UTF-8') ?>">

            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <div class="input-box">
                    <i class="fa-regular fa-user"></i>
                    <input type="text" id="username" name="nom_user"
                           maxlength="100" autocomplete="name" placeholder="Votre nom" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <div class="input-box">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" id="email" name="email_user"
                           maxlength="150" autocomplete="email" placeholder="exemple@gmail.com" required>
                </div>
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <div class="input-box">
                    <i class="fa-solid fa-phone"></i>
                    <input type="tel" id="telephone" name="telephone"
                           maxlength="20" autocomplete="tel" placeholder="Votre numéro de téléphone" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div class="input-box">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="mdp"
                           minlength="12" maxlength="72" autocomplete="new-password"
                           placeholder="12 caractères minimum" required>
                </div>
            </div>

            <button type="submit" name="envoyer" class="signup">
                Créer mon compte
                <i class="fa-solid fa-arrow-right"></i>
            </button>

        </form>

        <div class="inscri">
            <p>Vous avez déjà un compte ?
                <a href="connexion.php">Connectez-vous</a>
            </p>
        </div>

        <div class="footer-text">
            © 2026 Barber & Coiffeuse — Tous droits réservés.
        </div>

    </div>
</section>

</body>
</html>
```