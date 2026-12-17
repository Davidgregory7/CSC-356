// Both pages load this file. Only the application page contains a form.
const application = document.querySelector('form');
if (application) {
    setupValidation(application);
}

function setupValidation(application) {
    const fields = application.querySelectorAll('input, select, textarea');

    // Clear previous errors before checking the corrected answer.
    function validate(field) {
        field.setCustomValidity('');
        const answer = field.value.trim();
        let error = '';
        if (field.validity.badInput) {
            error = 'Enter a whole number.';
        } else if (!answer) {
            error = 'Please answer this question.';
        } else if (field.type === 'email' &&
            (field.validity.typeMismatch || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(answer))) {
            error = 'Enter an email such as pilot@example.com.';
        } else if (field.type === 'number' &&
            (!/^\d+$/.test(answer) || !field.validity.valid)) {
            error = 'Enter a whole number from 0 to ' + field.max + '.';
        } else if (field.name === 'message' && Array.from(answer).length < 20) {
            error = 'Write at least 20 characters, excluding outer spaces.';
        }
        field.setCustomValidity(error);
        return field.checkValidity();
    }

    // Validate on departure from a field, then clear errors as the user types.
    for (const field of fields) {
        field.addEventListener('blur', () => validate(field));
        field.addEventListener('input', () => field.setCustomValidity(''));
    }

    // Use one native feedback bubble at a time. A successful submission
    // continues through the browser's normal POST to receipt.php.
    application.addEventListener('submit', event => {
        for (const field of fields) {
            if (!validate(field)) {
                event.preventDefault();
                field.reportValidity();
                return;
            }
        }
    });
    application.noValidate = true;
}
