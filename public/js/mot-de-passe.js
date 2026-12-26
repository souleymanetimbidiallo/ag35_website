// Ajoute un bouton « œil » à chaque champ mot de passe (page de connexion et administration)
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('input[type="password"]').forEach(function (champ) {
        var groupe = document.createElement('div');
        groupe.className = 'input-group';
        champ.replaceWith(groupe);

        var bouton = document.createElement('button');
        bouton.type = 'button';
        bouton.className = 'btn btn-outline-secondary';
        bouton.setAttribute('aria-label', 'Afficher le mot de passe');
        bouton.innerHTML = '<i class="fas fa-eye" aria-hidden="true"></i>';
        groupe.append(champ, bouton);

        function afficher(visible) {
            champ.type = visible ? 'text' : 'password';
            bouton.setAttribute('aria-pressed', visible);
            bouton.firstChild.className = visible ? 'fas fa-eye-slash' : 'fas fa-eye';
        }

        afficher(false);
        bouton.addEventListener('click', function () { afficher(champ.type === 'password'); });
        // Remasqué à l'envoi, sinon le navigateur peut mémoriser le mot de passe comme du texte
        if (champ.form) { champ.form.addEventListener('submit', function () { afficher(false); }); }
    });
});
