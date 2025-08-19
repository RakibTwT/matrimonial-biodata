// Client-side form validation
document.addEventListener("DOMContentLoaded", function() {
    const form = document.querySelector(".harvard-form");
    if(!form) return;

    form.addEventListener("submit", function(e) {
        let valid = true;
        let messages = [];

        // Required fields
        form.querySelectorAll("[required]").forEach(input => {
            if(!input.value.trim()) {
                valid = false;
                messages.push(`${input.name} is required.`);
                input.classList.add("is-invalid");
            } else {
                input.classList.remove("is-invalid");
            }
        });

        // Email check
        const emailField = form.querySelector("input[type='email']");
        if(emailField && emailField.value) {
            const re = /\S+@\S+\.\S+/;
            if(!re.test(emailField.value)) {
                valid = false;
                messages.push("Invalid email format.");
                emailField.classList.add("is-invalid");
            }
        }

        // Phone check
        const phoneField = form.querySelector("input[name='phone']");
        if(phoneField && phoneField.value) {
            const rePhone = /^[0-9]{10,15}$/;
            if(!rePhone.test(phoneField.value)) {
                valid = false;
                messages.push("Invalid phone number.");
                phoneField.classList.add("is-invalid");
            }
        }

        if(!valid) {
            e.preventDefault();
            alert(messages.join("\n"));
        }
    });
});
