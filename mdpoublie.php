<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Récupération - ESN Manager</title>
        <link rel="stylesheet" href="tp1.css">
    </head>
    <body class="login-page">
        <form id="forgotForm" action="login.php" style="display: flex; flex-direction: column; gap: 5px;">
            <h1 style="margin-top: 50px; text-align: center;">Modifier mot de passe</h1>
            
            <div class="form-group">
                <label for="email">Email professionnel</label>
                <input type="email" id="email" name="email" placeholder="#####">
                <span id="email_error" class="titanic error">⚠ Email invalide</span>
            </div>

            <button type="submit" id="submit-btn" style="margin-top: 15px; padding: 12px; cursor: pointer; font-weight: bold;">
                Réinitialiser
            </button>

            <div id="success" class="titanic" style="margin-top: 10px; background: #28a745; color: white; padding: 12px; border-radius: 4px; text-align: center; font-weight: bold;">
                ✓ Lien envoyé ! Redirection...
            </div>
            
            <div class="form-footer" style="text-align: center; margin-top: 10px;">
                <p><a href="login.php">Retour à la connexion</a></p>
            </div>
        </form>

        <script>
        document.querySelector('#forgotForm').addEventListener("submit", function(event) {
            event.preventDefault();
            const email = document.querySelector('#email');
            const err = document.querySelector('#email_error');
            const btn = document.querySelector('#submit-btn');
            const successMsg = document.querySelector('#success');
            const footer = document.querySelector('.form-footer');
            
            // Logique Titanic
            if (!email.value.includes('@') || email.value.length < 5) {
                err.classList.remove('titanic');
                email.value = "";
            } else {
                err.classList.add('titanic');
                
                // Cache le bouton et le footer lors du succès
                btn.classList.add('titanic');
                footer.classList.add('titanic');
                successMsg.classList.remove('titanic');
                
                // Redirection après 1.5s
                setTimeout(() => { 
                    window.location.href = "login.php"; 
                }, 1500);
            }
        });
        </script>
    </body>
</html>