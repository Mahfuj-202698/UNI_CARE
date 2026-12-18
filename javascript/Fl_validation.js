
const form = document.getElementById("facultyLoginForm");

form.addEventListener("submit", function (event) {

    event.preventDefault();

    clearErrors();

    let email = document.getElementById("email");

    let password = document.getElementById("password");

    let valid = true;


    // Email validation
    if (email.value.trim() === "") {

        showError(email, "emailError", "Email is required.");

        valid = false;

   } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value.trim())) {

    showError(email, "emailError", "Invalid email address.");

    valid = false;

} else {

        showSuccess(email);

    }


    // Password validation
    if (password.value === "") {

        showError(password, "passwordError", "Password is required.");

        valid = false;

    } else if (password.value.length < 8) {

        showError(password, "passwordError", "Password must be at least 8 characters.");

        valid = false;

    } else {

        showSuccess(password);

    }


    // Success
    // if (valid) {

    //     document.getElementById("formMessage").innerHTML =
    //         "Login form validation successful!";

    //     form.reset();

    // }

// Login Success

if (valid) {

    // Store Faculty Email

    sessionStorage.setItem(
        "facultyEmail",
        email.value.trim()
    );

    // Store Login Status

    sessionStorage.setItem(
        "facultyLoggedIn",
        "true"
    );

    // Redirect to Faculty Dashboard

    window.location.href = "faculty-dashboard.html";

}

});


// ---------- Functions ----------


// Show Error
function showError(input, errorId, message) {

    input.classList.add("errorBorder");

    input.classList.remove("successBorder");

    document.getElementById(errorId).innerHTML = message;

}


// Show Success
function showSuccess(input) {

    input.classList.remove("errorBorder");

    input.classList.add("successBorder");

}


// Clear Errors
function clearErrors() {

    let errors = document.querySelectorAll(".form-group small");

    errors.forEach(function (item) {

        item.innerHTML = "";

    });


    let fields = document.querySelectorAll("input");

    fields.forEach(function (field) {

        field.classList.remove("errorBorder");

        field.classList.remove("successBorder");

    });


    document.getElementById("formMessage").innerHTML = "";

}
