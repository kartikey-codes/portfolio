// Validate the contact form (name, email, message) before it submits.
document.addEventListener('DOMContentLoaded', function () {
    var contactForm = document.querySelector('form[action="form-handler.php"]');
    if (!contactForm) {
        return;
    }

    var nameInput = contactForm.querySelector('input[name="name"]');
    var emailInput = contactForm.querySelector('input[name="email"]');
    var messageInput = contactForm.querySelector('textarea[name="message"]');

    function clearError(input) {
        var next = input.nextElementSibling;
        if (next && next.classList.contains('form-error')) {
            next.remove();
        }
    }

    function showError(input, message) {
        clearError(input);
        var errorEl = document.createElement('small');
        errorEl.className = 'form-error';
        errorEl.style.color = 'red';
        errorEl.style.display = 'block';
        errorEl.textContent = message;
        input.insertAdjacentElement('afterend', errorEl);
    }

    function isValidEmail(value) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
    }

    contactForm.addEventListener('submit', function (event) {
        var isValid = true;

        var nameValue = nameInput.value.trim();
        if (nameValue === '') {
            showError(nameInput, 'Please enter your name.');
            isValid = false;
        } else {
            clearError(nameInput);
        }

        var emailValue = emailInput.value.trim();
        if (emailValue === '') {
            showError(emailInput, 'Please enter your email address.');
            isValid = false;
        } else if (!isValidEmail(emailValue)) {
            showError(emailInput, 'Please enter a valid email address.');
            isValid = false;
        } else {
            clearError(emailInput);
        }

        var messageValue = messageInput.value.trim();
        if (messageValue === '') {
            showError(messageInput, 'Please enter a message.');
            isValid = false;
        } else {
            clearError(messageInput);
        }

        if (!isValid) {
            event.preventDefault();
        }
    });
});
