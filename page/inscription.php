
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

        <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid'): ?>
            <p class="error-message" role="alert">
                Veuillez renseigner correctement tous les champs.
            </p>
        <?php endif; ?>

        <form action="../logique/inscription.php" method="post">

            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <div class="input-box">
                    <i class="fa-regular fa-user"></i>
                    <input type="text" id="username" name="nom_user"
                           placeholder="Votre nom" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Adresse e-mail</label>
                <div class="input-box">
                    <i class="fa-regular fa-envelope"></i>
                    <input type="email" id="email" name="email_user"
                           placeholder="exemple@gmail.com" required>
                </div>
            </div>

            <div class="form-group">
                <label for="telephone">Téléphone</label>
                <div class="input-box">
                    <i class="fa-solid fa-phone"></i>
                    <input type="tel" id="telephone" name="telephone"
                           placeholder="Votre numéro de téléphone" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <div class="input-box">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" id="password" name="mdp"
                           placeholder="Choisissez un mot de passe" required>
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