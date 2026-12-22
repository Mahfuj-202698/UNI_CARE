// Complaint Officer Login: JavaScript validation + AJAX (fetch) login to PHP.
// PHP validates again on the server, so this is only for a faster user experience.

const form = document.getElementById("loginForm");

form.addEventListener("submit", function (event) {
    event.preventDefault();   // stop normal submit, we send with AJAX
    clearErrors();

    let officerEmail = document.getElementById("officerEmail");
    let password = document.getElementById("password");

    let valid = true;

    // Email validation
    if (officerEmail.value.trim() === "") {
        showError(officerEmail, "officerEmailError", "Officer Email is required.");
        valid = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(officerEmail.value.trim())) {
        showError(officerEmail, "officerEmailError", "Enter a valid email address.");
        valid = false;
    } else {
        showSuccess(officerEmail);
    }

    // Password validation
    if (password.value === "") {
        showError(password, "passwordError", "Password is required.");
        valid = false;
    } else if (password.value.length < 6) {
        showError(password, "passwordError", "Password must be at least 6 characters.");
        valid = false;
    } else {
        showSuccess(password);
    }

    if (!valid) {
        return;
    }

    // ---------- AJAX login ----------
    let button = form.querySelector("button[type='submit']");
    button.disabled = true;
    button.textContent = "Logging in...";

    fetch(form.action, {
        method: "POST",
        headers: { "X-Requested-With": "XMLHttpRequest" },
        body: new FormData(form),
        credentials: "same-origin"
    })
        .then(function (response) { return response.json(); })
        .then(function (data) {
            if (data.success) {
                document.getElementById("formMessage").style.color = "green";
                document.getElementById("formMessage").textContent = "Login successful. Redirecting...";
                window.location.href = data.redirect;
            } else {
                // errors that came from PHP validation
                document.getElementById("formMessage").style.color = "red";
                document.getElementById("formMessage").innerHTML = data.errors.map(escapeHtml).join("<br>");
                button.disabled = false;
                button.textContent = "Login";
            }
        })
        .catch(function () {
            document.getElementById("formMessage").style.color = "red";
            document.getElementById("formMessage").textContent = "Server error. Please try again.";
            button.disabled = false;
            button.textContent = "Login";
        });
});


// ---------- Functions ----------

function showError(input, errorId, message) {
    input.classList.add("errorBorder");
    input.classList.remove("successBorder");
    document.getElementById(errorId).textContent = message;
}

function showSuccess(input) {
    input.classList.remove("errorBorder");
    input.classList.add("successBorder");
}

function clearErrors() {
    document.querySelectorAll(".form-group small").forEach(function (item) {
        item.textContent = "";
    });
    document.querySelectorAll("input").forEach(function (field) {
        field.classList.remove("errorBorder");
        field.classList.remove("successBorder");
    });
    document.getElementById("formMessage").textContent = "";
    document.getElementById("serverErrors").innerHTML = "";
}

function escapeHtml(text) {
    let div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
}
