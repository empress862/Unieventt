const form = document.getElementById('registrationForm');
const dialog = document.getElementById('confirmDialog');
const confirmButton = document.getElementById('confirmRegistration');
const cancelButton = document.getElementById('cancelRegistration');

let confirmed = false;

if (form && dialog && confirmButton && cancelButton) {
    form.addEventListener('submit', function (event) {
        if (confirmed) {
            return;
        }

        event.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        if (typeof dialog.showModal === 'function') {
            if (!dialog.open) {
                dialog.showModal();
            }
        } else if (window.confirm('Confirm your registration?')) {
            confirmed = true;
            form.submit();
        }
    });

    confirmButton.addEventListener('click', function () {
        confirmed = true;
        confirmButton.disabled = true;
        confirmButton.textContent = 'Registering...';
        dialog.close();
        form.submit();
    });

    cancelButton.addEventListener('click', function () {
        dialog.close();
    });

    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) {
            dialog.close();
        }
    });
}
