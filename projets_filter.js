function filterProjects(status) {
    const rows = document.querySelectorAll('.project-row');

    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');

        if (status === 'all' || rowStatus === status) {

            row.classList.remove('titanic');
        } else {

            row.classList.add('titanic');
        }
    });
}