const toggle = document.querySelector('.toggle');
if (toggle) {
    toggle.addEventListener('click', () => {
        const open = document.querySelector('#navlinks').classList.toggle('open');
        toggle.setAttribute('aria-expanded', String(open));
    });
}

for (const form of document.querySelectorAll('form[data-validate]')) {
    form.addEventListener('submit', event => {
        const error = form.querySelector('.js-error');
        const username = form.elements.username;
        const password = form.elements.password;
        const email = form.elements.email;
        let message = '';
        error.textContent = '';

        if (!email.validity.valid) {
            message = 'Ελέγξτε το email σας.';
        } else if (username && (username.value.trim().length < 3 || username.value.trim().length > 50)) {
            message = 'Το username πρέπει να έχει 3–50 χαρακτήρες.';
        } else if (!password.value || (username && (password.value.length < 8 || new TextEncoder().encode(password.value).length > 72))) {
            message = 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες και έως 72 bytes.';
        } else if (username && (!form.elements.role.value || !form.elements.registration_code.value.trim())) {
            message = 'Συμπληρώστε ρόλο και ειδικό κωδικό.';
        }
        if (message) {
            event.preventDefault();
            error.textContent = message;
        }
    });
}
