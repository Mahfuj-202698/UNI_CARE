
// Check Officer Login

const officerEmail = sessionStorage.getItem("officerEmail");

if (
    sessionStorage.getItem("officerLoggedIn") !== "true" ||
    !officerEmail
) {
    window.location.href = "officer-login.html";
}


// Show Officer Email

document.getElementById("officerWelcome").textContent = officerEmail;

document.getElementById("officerEmail").textContent = officerEmail;


// Get Elements

const complaintRows = document.querySelectorAll("#complaintTable tr");

const statusSelects = document.querySelectorAll(".status-select");


// Update Statistics

function updateStatistics() {

    let total = complaintRows.length;
    let newComplaints = 0;
    let inProgress = 0;
    let resolved = 0;

    complaintRows.forEach(function (row) {

        let status = row.querySelector(".status-select").value;

        if (status === "New") {
            newComplaints++;
        }

        else if (status === "In Progress") {
            inProgress++;
        }

        else if (status === "Resolved") {
            resolved++;
        }

    });

    document.getElementById("totalComplaints").textContent = total;
    document.getElementById("newCount").textContent = newComplaints;
    document.getElementById("progressCount").textContent = inProgress;
    document.getElementById("resolvedCount").textContent = resolved;

}


// Update Complaint Status

statusSelects.forEach(function (select) {

    select.addEventListener("change", function () {

        let row = select.closest("tr");

        row.dataset.status = select.value;

        updateStatistics();

        document.getElementById("statusMessage").textContent =
            "Complaint status updated successfully!";

    });

});


// Sidebar Navigation and Complaint Filtering

const sidebarLinks = document.querySelectorAll(".sidebar a");

sidebarLinks.forEach(function (link) {

    link.addEventListener("click", function (event) {

        sidebarLinks.forEach(function (item) {
            item.classList.remove("active");
        });

        link.classList.add("active");

        const target = link.getAttribute("href");

        if (target === "#complaints" || target === "#newComplaints" ||
            target === "#resolvedComplaints") {

            event.preventDefault();

            let filter = "All";

            if (target === "#newComplaints") {
                filter = "New";
            }

            else if (target === "#resolvedComplaints") {
                filter = "Resolved";
            }

            complaintRows.forEach(function (row) {

                if (filter === "All" || row.dataset.status === filter) {
                    row.style.display = "";
                }

                else {
                    row.style.display = "none";
                }

            });

            document.getElementById("complaints").scrollIntoView({
                behavior: "smooth"
            });

        }

    });

});


// Logout

document.getElementById("logoutBtn").addEventListener("click", function (event) {

    event.preventDefault();

    sessionStorage.removeItem("officerLoggedIn");
    sessionStorage.removeItem("officerEmail");

    window.location.href = "officer-login.html";

});


// Initial Statistics

updateStatistics();
