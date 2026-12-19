// Use the browser's accessible validation bubble for the first missing field.
// Keep HTML required attributes for visitors with JavaScript disabled.
const loginForm = document.querySelector('#login');
const credentials = loginForm.querySelectorAll('input[required]');
for (const field of credentials) {
    field.addEventListener('input', () => field.setCustomValidity(''));
}
loginForm.addEventListener('submit', event => {
    for (const field of credentials) {
        if (!field.value.trim()) {
            event.preventDefault();
            field.setCustomValidity(field.name === 'userid' ?
                'Enter your employee user ID.' : 'Enter your password.');
            field.reportValidity();
            return;
        }
    }
});
loginForm.noValidate = true;
