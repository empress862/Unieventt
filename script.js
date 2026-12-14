const enrollmentForms = document.querySelectorAll('.js-enroll-form');
const enrollmentDialog = document.getElementById('enrollDialog');

if (enrollmentForms.length && enrollmentDialog) {
    const dialogEvent = document.getElementById('enrollDialogEvent');
    const cancelButton = document.getElementById('cancelEnroll');
    const confirmButton = document.getElementById('confirmEnroll');

    let activeForm = null;
    let submitting = false;

    const resetConfirmButton = () => {
        if (!confirmButton) {
            return;
        }

        confirmButton.disabled = false;
        confirmButton.classList.remove('is-loading');
        confirmButton.textContent = 'Reserve spot';
    };

    enrollmentForms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            const eventTitle = form.dataset.eventTitle || 'this event';
            const eventWhen = form.dataset.eventWhen || '';

            if (typeof enrollmentDialog.showModal !== 'function') {
                if (!window.confirm(`Reserve your spot for ${eventTitle}?`)) {
                    event.preventDefault();
                }
                return;
            }

            event.preventDefault();
            activeForm = form;

            if (dialogEvent) {
                dialogEvent.textContent = eventWhen;
            }

            if (!enrollmentDialog.open) {
                enrollmentDialog.showModal();
            }
        });
    });

    if (confirmButton) {
        confirmButton.addEventListener('click', () => {
            if (!activeForm) {
                return;
            }

            const form = activeForm;
            submitting = true;
            confirmButton.disabled = true;
            confirmButton.classList.add('is-loading');
            confirmButton.textContent = 'Reserving...';
            enrollmentDialog.close();
            form.submit();
        });
    }

    if (cancelButton) {
        cancelButton.addEventListener('click', () => {
            enrollmentDialog.close();
        });
    }

    enrollmentDialog.addEventListener('click', (event) => {
        if (event.target === enrollmentDialog) {
            enrollmentDialog.close();
        }
    });

    enrollmentDialog.addEventListener('close', () => {
        if (submitting) {
            return;
        }

        activeForm = null;
        resetConfirmButton();
    });
}

const printTicketButton = document.getElementById('printTicket');

if (printTicketButton) {
    printTicketButton.addEventListener('click', () => {
        window.print();
    });
}

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
    const input = document.getElementById(button.dataset.passwordToggle || '');

    if (!input) {
        return;
    }

    button.addEventListener('click', () => {
        const showPassword = input.type === 'password';
        input.type = showPassword ? 'text' : 'password';
        button.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
        button.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
        input.focus();
    });
});
