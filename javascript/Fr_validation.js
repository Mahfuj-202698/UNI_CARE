
const form = document.getElementById("facultyRegisterForm");

form.addEventListener("submit", function (event) {

    event.preventDefault(); // Stops page reload on submit

    clearErrors();

    let name = document.getElementById("fullname");
    let employeeId = document.getElementById("employeeId");
    let email = document.getElementById("email");
    let department = document.getElementById("department");
    let designation = document.getElementById("designation");
    let password = document.getElementById("password");
    let confirmPassword = document.getElementById("confirmPassword");

    let valid = true;


    // Name validation
    if (name.value.trim() === "") {

        showError(name, "fullnameError", "Name is required.");
        valid = false;

    } else if (!/^[A-Za-z ]+$/.test(name.value.trim())) {

        showError(name, "fullnameError", "Only letters and spaces are allowed.");
        valid = false;

    } else if (name.value.trim().length < 3) {

        showError(name, "fullnameError", "Name must be at least 3 characters.");
        valid = false;

    } else {

        showSuccess(name);
    }


    // Employee ID validation
    if (employeeId.value.trim() === "") {

        showError(employeeId, "employeeIdError", "Employee ID is required.");
        valid = false;

    } else if (!/^[A-Za-z0-9-]+$/.test(employeeId.value.trim())) {

        showError(employeeId, "employeeIdError", "Enter a valid Employee ID.");
        valid = false;

    } else if (employeeId.value.trim().length < 3) {

        showError(employeeId, "employeeIdError", "Employee ID must be at least 3 characters.");
        valid = false;

    } else {

        showSuccess(employeeId);
    }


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


    // Department validation
    if (department.value === "") {

        showError(department, "departmentError", "Please select your department.");
        valid = false;

    } else {

        showSuccess(department);
    }


    // Designation validation
    if (designation.value === "") {

        showError(designation, "designationError", "Please select your designation.");
        valid = false;

    } else {

        showSuccess(designation);
    }


    // Password validation
    if (password.value === "") {

        showError(password, "passwordError", "Password is required.");
        valid = false;

    } else if (password.value.length < 8) {

        showError(password, "passwordError", "Password must be at least 8 characters.");
        valid = false;

    } else if (!/(?=.*[A-Za-z])(?=.*[0-9])/.test(password.value)) {

        showError(password, "passwordError", "Password must contain letters and numbers.");
        valid = false;

    } else {

        showSuccess(password);
    }


    // Confirm Password validation
    if (confirmPassword.value === "") {

        showError(confirmPassword, "confirmPasswordError", "Please confirm your password.");
        valid = false;

    } else if (confirmPassword.value !== password.value) {

        showError(confirmPassword, "confirmPasswordError", "Passwords do not match.");
        valid = false;

    } else {

        showSuccess(confirmPassword);
    }


    // Success
    if (valid) {

        let message = "Faculty registration successful! Welcome, " +
                      name.value.trim() + ".";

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
