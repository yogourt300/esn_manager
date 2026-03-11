function filterPriority(level) {
    const tickets = document.querySelectorAll('.ticket-row');

    tickets.forEach(ticket => {
        const priority = ticket.dataset.priority;

        if (level === 'all' || priority === level) {
            ticket.classList.remove('titanic'); 
        } else {
            ticket.classList.add('titanic');
        }
    });
}
