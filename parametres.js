const f = document.querySelector('#settingsForm');
const btn = document.querySelector('#submit-btn');
const successMsg = document.querySelector('#success');
const themeSelect = document.querySelector('#theme_select');

if (f) {
    f.addEventListener("submit", function(event) {
        event.preventDefault();

        // Logique Titanic : cacher bouton, montrer succès
        btn.classList.add('titanic');
        successMsg.classList.remove('titanic');

        setTimeout(() => {
            successMsg.classList.add('titanic');
            btn.classList.remove('titanic');
        }, 1500);
    });
}

// Bonus interactif : changement de thème
if (themeSelect) {
    themeSelect.addEventListener('change', function() {
        if (this.value === 'dark') {
            document.body.style.backgroundColor = '#2c3e50';
            document.body.style.color = '#ecf0f1';
        } else {
            document.body.style.backgroundColor = '#f4f4f4';
            document.body.style.color = '#000000';
        }
    });
}