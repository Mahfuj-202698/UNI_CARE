
// Check Student Login

// const studentId = sessionStorage.getItem("studentId");

// if (sessionStorage.getItem("studentLoggedIn") !== "true" || !studentId) {
//     window.location.href = "student-login.html";
// }


// // Show Student Information

// document.getElementById("studentWelcome").textContent =
//     "Welcome, " + studentId;

// document.getElementById("profileStudentId").textContent =
//     studentId;
const studentId = sessionStorage.getItem("studentId");

if (sessionStorage.getItem("studentLoggedIn") !== "true" || !studentId) {

    window.location.href = "student-login.html";

}

document.getElementById("studentWelcome").textContent =
    "Welcome, " + studentId;

document.getElementById("profileStudentId").textContent =
    studentId;

// Logout Function

function logout() {

    sessionStorage.removeItem("studentLoggedIn");
    sessionStorage.removeItem("studentId");

    window.location.href = "student-login.html";

}


// Initial Complaint Statistics

let total = document.querySelectorAll("#complaintTable tr").length;
let pending = document.querySelectorAll("#complaintTable .status.pending").length;
let resolved = document.querySelectorAll("#complaintTable .status.resolved").length;

let complaintNumber = total + 1;


// Complaint Submission

const complaintForm = document.getElementById("complaintForm");

complaintForm.addEventListener("submit", function(event) {

    event.preventDefault();

    const title = document.getElementById("complaintTitle").value.trim();

    const category = document.getElementById("category").value;

    const description = document.getElementById("description").value.trim();

    const message = document.getElementById("complaintMessage");

    if (title === "" || category === "" || description === "") {

        message.style.color = "red";
        message.textContent = "Please fill in all fields.";

        return;

    }


    // Generate Complaint ID

    const complaintId = "UC" + String(complaintNumber).padStart(3, "0");


    // Create New Table Row

    const table = document.getElementById("complaintTable");

    const newRow = document.createElement("tr");

    const values = [
        complaintId,
        title,
        category
    ];

    values.forEach(function(value) {

        const cell = document.createElement("td");

        cell.textContent = value;

        newRow.appendChild(cell);

    });


    // Status Cell

    const statusCell = document.createElement("td");

    const status = document.createElement("span");

    status.className = "status pending";

    status.textContent = "Pending";

    statusCell.appendChild(status);

    newRow.appendChild(statusCell);


    table.appendChild(newRow);


    // Update Statistics

    total++;
    pending++;
    complaintNumber++;


    document.getElementById("totalComplaints").textContent = total;

    document.getElementById("pendingComplaints").textContent = pending;


    // Success Message

    message.style.color = "green";

    message.textContent = "Complaint submitted successfully!";


    // Reset Form

    complaintForm.reset();

});
