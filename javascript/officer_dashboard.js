// Officer Dashboard: AJAX (fetch) to ../controller/officerController.php
// Loads complaints, filters by status, updates status, sends responses.

const API = "../controller/officerController.php";
const csrf = document.getElementById("csrfToken").value;

const tableBody = document.getElementById("complaintTable");
const statusMessage = document.getElementById("statusMessage");

let currentFilter = "";
let complaintsCache = {};    // id -> complaint (used by the modal)


// ---------- Helpers ----------

function escapeHtml(text) {
    let div = document.createElement("div");
    div.textContent = text === null || text === undefined ? "" : text;
    return div.innerHTML;
}

function complaintCode(id) {
    return "UC" + String(id).padStart(3, "0");
}

function formatDate(text) {
    let d = new Date(text.replace(" ", "T"));
    return isNaN(d) ? text : d.toLocaleDateString("en-GB", { day: "2-digit", month: "short", year: "numeric" });
}

function showMessage(text, isError) {
    statusMessage.textContent = text;
    statusMessage.className = isError ? "error" : "";
}

// Send a POST with AJAX. Handles an expired session.
function postData(fields) {
    let body = new FormData();
    body.append("csrf_token", csrf);
    Object.keys(fields).forEach(function (key) { body.append(key, fields[key]); });

    return fetch(API, {
        method: "POST",
        headers: { "X-Requested-With": "XMLHttpRequest" },
        body: body,
        credentials: "same-origin"
    }).then(handleResponse);
}

function handleResponse(response) {
    return response.json().then(function (data) {
        if (response.status === 401 && data.redirect) {
            window.location.href = data.redirect;   // session expired
        }
        return data;
    });
}

function updateStatistics(stats) {
    document.getElementById("totalComplaints").textContent = stats.total;
    document.getElementById("newCount").textContent = stats.new;
    document.getElementById("progressCount").textContent = stats.progress;
    document.getElementById("resolvedCount").textContent = stats.resolved;
}


// ---------- Load complaints (AJAX GET) ----------

function loadComplaints() {
    fetch(API + "?action=list&status=" + encodeURIComponent(currentFilter), {
        headers: { "X-Requested-With": "XMLHttpRequest" },
        credentials: "same-origin"
    })
        .then(handleResponse)
        .then(function (data) {
            if (!data.success) {
                showMessage(data.errors.join(" "), true);
                return;
            }
            renderTable(data.complaints);
            updateStatistics(data.stats);
        })
        .catch(function () {
            showMessage("Could not load complaints. Please refresh.", true);
        });
}

function renderTable(list) {
    complaintsCache = {};
    tableBody.innerHTML = "";

    if (list.length === 0) {
        tableBody.innerHTML = "<tr class='empty-row'><td colspan='8'>No complaints found.</td></tr>";
        return;
    }

    list.forEach(function (c) {
        complaintsCache[c.id] = c;

        let replied = c.response
            ? "<span class='badge badge-replied'>Replied</span>"
            : "<span class='badge badge-pending'>No reply</span>";

        let row = document.createElement("tr");
        row.dataset.id = c.id;
        row.innerHTML =
            "<td>" + complaintCode(c.id) + "</td>" +
            "<td>" + escapeHtml(c.student_id) + "</td>" +
            "<td>" + escapeHtml(c.category) + "</td>" +
            "<td>" + escapeHtml(c.subject) + "</td>" +
            "<td>" + escapeHtml(formatDate(c.created_at)) + "</td>" +
            "<td><select class='status-select'>" +
            ["New", "In Progress", "Resolved"].map(function (s) {
                return "<option value='" + s + "'" + (s === c.status ? " selected" : "") + ">" + s + "</option>";
            }).join("") +
            "</select></td>" +
            "<td>" + replied + "</td>" +
            "<td><button type='button' class='btn respond-btn'>View / Respond</button></td>";
        tableBody.appendChild(row);
    });
}


// ---------- Update status (AJAX POST) ----------

tableBody.addEventListener("change", function (event) {
    if (!event.target.classList.contains("status-select")) return;

    let select = event.target;
    let id = select.closest("tr").dataset.id;
    let oldStatus = complaintsCache[id].status;

    postData({ action: "update_status", id: id, status: select.value }).then(function (data) {
        if (data.success) {
            complaintsCache[id].status = select.value;
            updateStatistics(data.stats);
            showMessage(data.message, false);
            if (currentFilter !== "" && select.value !== currentFilter) {
                loadComplaints();                 // row no longer belongs to this filter
            }
        } else {
            select.value = oldStatus;             // put the old value back
            showMessage(data.errors.join(" "), true);
        }
    }).catch(function () {
        select.value = oldStatus;
        showMessage("Server error. Please try again.", true);
    });
});


// ---------- Respond modal ----------

const modal = document.getElementById("respondModal");
let openId = 0;

tableBody.addEventListener("click", function (event) {
    if (!event.target.classList.contains("respond-btn")) return;

    openId = event.target.closest("tr").dataset.id;
    let c = complaintsCache[openId];

    document.getElementById("mId").textContent = complaintCode(c.id);
    document.getElementById("mDetail").innerHTML =
        "<strong>Student:</strong> " + escapeHtml(c.student_id) + "<br>" +
        "<strong>Category:</strong> " + escapeHtml(c.category) + "<br>" +
        "<strong>Subject:</strong> " + escapeHtml(c.subject) + "<br>" +
        "<strong>Details:</strong> " + escapeHtml(c.details);
    document.getElementById("mStatus").value = c.status;
    document.getElementById("mResponse").value = c.response || "";
    document.getElementById("mError").textContent = "";
    modal.classList.add("open");
});

document.getElementById("mCancel").addEventListener("click", function () {
    modal.classList.remove("open");
});

document.getElementById("mSend").addEventListener("click", function () {
    let response = document.getElementById("mResponse").value.trim();
    let mError = document.getElementById("mError");

    // JavaScript validation (PHP checks again)
    if (response === "") {
        mError.textContent = "Response cannot be empty.";
        return;
    }
    if (response.length < 5 || response.length > 1000) {
        mError.textContent = "Response must be 5 to 1000 characters.";
        return;
    }

    postData({
        action: "respond",
        id: openId,
        status: document.getElementById("mStatus").value,
        response: response
    }).then(function (data) {
        if (data.success) {
            modal.classList.remove("open");
            showMessage(data.message, false);
            loadComplaints();
        } else {
            mError.textContent = data.errors.join(" ");
        }
    }).catch(function () {
        mError.textContent = "Server error. Please try again.";
    });
});


// ---------- Sidebar filter ----------

const sidebarLinks = document.querySelectorAll(".sidebar a");

sidebarLinks.forEach(function (link) {
    link.addEventListener("click", function () {
        sidebarLinks.forEach(function (item) { item.classList.remove("active"); });
        link.classList.add("active");

        if (link.dataset.filter !== undefined) {
            currentFilter = link.dataset.filter;
            document.getElementById("tableTitle").textContent =
                currentFilter === "" ? "All Complaints" : currentFilter + " Complaints";
            showMessage("", false);
            loadComplaints();
        }
    });
});

loadComplaints();
