document.getElementById('monForm').onsubmit = function(event) {
    let aDesErreurs = false;

    // Récupération des champs
    const nom = document.getElementById('nom');
    const email = document.getElementById('email');
    const mdp = document.getElementById('mdp');
    const confirm = document.getElementById('confirm');

    // La Regex (8 car., 1 Maj, 1 Chiffre, 1 Spécial)
    const mdpRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;

    // 1. Verif Nom
    if (nom.value.trim().length < 3) {
        document.getElementById('err_nom').style.display = 'block';
        aDesErreurs = true;
    } else { document.getElementById('err_nom').style.display = 'none'; }

    // 2. Verif Email
    if (!email.value.includes('@') || email.value.length < 5) {
        document.getElementById('err_email').style.display = 'block';
        aDesErreurs = true;
    } else { document.getElementById('err_email').style.display = 'none'; }

    // 3. Verif MDP (Regex)
    if (!mdpRegex.test(mdp.value)) {
        document.getElementById('err_mdp').style.display = 'block';
        aDesErreurs = true;
    } else { document.getElementById('err_mdp').style.display = 'none'; }

    // 4. Verif Confirmation
    if (confirm.value !== mdp.value || confirm.value === "") {
        document.getElementById('err_confirm').style.display = 'block';
        aDesErreurs = true;
    } else { document.getElementById('err_confirm').style.display = 'none'; }

    // Si erreur : on bloque. Sinon : on laisse le PHP faire l'INSERT.
    if (aDesErreurs) {
        event.preventDefault();
    }
};