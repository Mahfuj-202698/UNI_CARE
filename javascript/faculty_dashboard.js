
// Check Faculty Login

const facultyEmail = sessionStorage.getItem("facultyEmail");

if (
    sessionStorage.getItem("facultyLoggedIn") !== "true" ||
    !facultyEmail
) {
    window.location.href = "faculty-login.html";
}


// Show Faculty Information

document.getElementById("facultyWelcome").textContent =
    "Welcome, " + facultyEmail;

document.getElementById("facultyEmail").textContent =
    facultyEmail;


// Logout Function

function logout() {

    sessionStorage.removeItem("facultyLoggedIn");

    sessionStorage.removeItem("facultyEmail");

    window.location.href = "faculty-login.html";

}


// Update Complaint Statistics

function updateStatistics() {

    const statusFields = document.querySelectorAll(".status-select");

    let total = statusFields.length;

    let pending = 0;

    let resolved = 0;

    statusFields.forEach(function(field) {

        if (field.value === "Pending") {
            pending++;
        }

        if (field.value === "Resolved") {
            resolved++;
        }

    });

    document.getElementById("totalComplaints").textContent = total;

    document.getElementById("pendingComplaints").textContent = pending;

    document.getElementById("resolvedComplaints").textContent = resolved;

}


// Complaint Status Change

const complaintTable = document.getElementById("complaintTable");

complaintTable.addEventListener("change", function(event) {

    if (event.target.classList.contains("status-select")) {

        const selectedStatus = event.target.value;

        document.getElementById("statusMessage").textContent =
            "Complaint status updated to " + selectedStatus + "!";

        updateStatistics();

    }

});


// Initial Statistics

updateStatistics();
