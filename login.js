document.getElementById('loginForm').onsubmit = function(event) {
    let stop = false;

    const id = document.getElementById('id');
    const mdp = document.getElementById('mdp');


    if (id.value.trim() === "") {
        document.getElementById('err_id').style.display = 'block';
        stop = true;
    } else {
        document.getElementById('err_id').style.display = 'none';
    }


    if (mdp.value.trim() === "") {
        document.getElementById('err_mdp').style.display = 'block';
        stop = true;
    } else {
        document.getElementById('err_mdp').style.display = 'none';
    }

    if (stop === true) {
        event.preventDefault();
    }

};