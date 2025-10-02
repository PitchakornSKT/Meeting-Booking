document.querySelectorAll('.form-group input').forEach(input => {
    input.addEventListener('focus', () => {
        input.parentElement.querySelector('label').classList.add('active');
    });

    input.addEventListener('blur', () => {
        if (input.value === '') {
            input.parentElement.querySelector('label').classList.remove('active');
        }
    });
});

document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        events: [
            {
                title: 'Meeting Room A',
                start: '2023-10-10T10:00:00',
                end: '2023-10-10T12:00:00'
            },
            {
                title: 'Meeting Room B',
                start: '2023-10-15T14:00:00',
                end: '2023-10-15T16:00:00'
            }
        ]
    });
    calendar.render();
});
