const form = document.getElementById('registrationForm');

let confirmed = false;

form.addEventListener('submit', function(event) {

    if (!confirmed) {

        event.preventDefault();

        const answer = confirm("Are you sure you want to register?");

        if (answer) {
            confirmed = true;
            form.requestSubmit();
        }

    }

});