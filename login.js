function check_login() {
    let errors = 0;
    const id = document.querySelector('#id');
    const mdp = document.querySelector('#mdp');
    const mdpRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/;

    // Validation ID
    if (id.value.trim() === "") {
        document.querySelector('#id_error').classList.remove('titanic');
        errors++;
    } else {
        document.querySelector('#id_error').classList.add('titanic');
    }

    // Validation MDP
    if (!mdpRegex.test(mdp.value)) {
        document.querySelector('#mdp_error').classList.remove('titanic');
        errors++;
        mdp.value = ""; // Reset si faux
    } else {
        document.querySelector('#mdp_error').classList.add('titanic');
    }

    return errors;
}

const f = document.querySelector('#loginForm');
const btn = document.querySelector('#submit-btn');
const successMsg = document.querySelector('#success');

if (f) {
    f.addEventListener("submit", function(event) {
        event.preventDefault();
        if (check_login() === 0) {
            btn.classList.add('titanic');
            successMsg.classList.remove('titanic');
            setTimeout(() => { window.location.href = "dashboard.php"; }, 600);
        }
    });
}