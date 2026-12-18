
const form = document.getElementById("loginForm");

form.addEventListener("submit", function (event) {
    event.preventDefault();   // stops page reload on submit
    clearErrors();

    let adminEmail = document.getElementById("adminEmail");
    let password = document.getElementById("password");

    let valid = true;

    // Admin Email validation
    if (adminEmail.value.trim() === "") {
        showError(adminEmail, "adminEmailError", "Admin Email is required.");
        valid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(adminEmail.value.trim())) {
        showError(adminEmail, "adminEmailError", "Enter a valid email address.");
        valid = false;
    } else {
        showSuccess(adminEmail);
    }

    // Password validation
    if (password.value === "") {
        showError(password, "passwordError", "Password is required.");
        valid = false;
    } else {
        showSuccess(password);
    }

    // Success
    if (valid) {
        let message = "Input validation successful!";

        form.reset();
        clearErrors();

        document.getElementById("formMessage").innerHTML = message;
    }
});


// ---------- Functions ----------

// Show error
function showError(input, errorId, message) {
    input.classList.add("errorBorder");
    input.classList.remove("successBorder");
    document.getElementById(errorId).innerHTML = message;
}

// Show success
function showSuccess(input) {
    input.classList.remove("errorBorder");
    input.classList.add("successBorder");
}

// Clear all errors
function clearErrors() {
    let errors = document.querySelectorAll(".form-group small");

    errors.forEach(function (item) {
        item.innerHTML = "";
    });

    let fields = document.querySelectorAll("input, select, textarea");

    fields.forEach(function (field) {
        field.classList.remove("errorBorder");
        field.classList.remove("successBorder");
    });

    document.getElementById("formMessage").innerHTML = "";
}
