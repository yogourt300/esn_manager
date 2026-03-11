function check_inscription() {
    let errors = 0;

    const nom = document.querySelector('#nom');
    const email = document.querySelector('#email');
    const role = document.querySelector('#role');
    const mdp = document.querySelector('#new-mdp');
    const confirm = document.querySelector('#confirm-mdp');

    const mdpRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&]).{8,}$/;

    if (nom.value.length < 3) {
        document.querySelector('#nom_error').classList.remove('titanic');
        errors++;
    } else {
        document.querySelector('#nom_error').classList.add('titanic');
    }

    if (email.value.length < 5 || !email.value.includes('@')) {
        document.querySelector('#email_error').classList.remove('titanic');
        errors++;
    } else {
        document.querySelector('#email_error').classList.add('titanic');
    }

    if (role.value === "") {
        document.querySelector('#role_error').classList.remove('titanic');
        errors++;
    } else {
        document.querySelector('#role_error').classList.add('titanic');
    }

    if (!mdpRegex.test(mdp.value)) {
        document.querySelector('#mdp_error').classList.remove('titanic');
        errors++;
    } else {
        document.querySelector('#mdp_error').classList.add('titanic');
    }

    if (confirm.value !== mdp.value || confirm.value === "") {
        document.querySelector('#confirm_error').classList.remove('titanic');
        errors++;
    } else {
        document.querySelector('#confirm_error').classList.add('titanic');
    }

    return errors;
}



const form = document.querySelector('#registerForm');
const button = document.querySelector('#submit-btn');
const success = document.querySelector('#success');

form.addEventListener('submit', function (event) {
    event.preventDefault(); 

    if (check_inscription() === 0) {
        button.classList.add('titanic');  
        success.classList.remove('titanic');

        form.reset();

        setTimeout(function () {
            window.location.href = "login.php";
        }, 1200);
    }
});
