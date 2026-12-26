// Admin Dashboard: create / remove Complaint Officers with AJAX.

const API = "../controller/adminController.php";
const csrf = document.getElementById("csrfToken").value;
const table = document.getElementById("officerTable");
const message = document.getElementById("officerMessage");
const form = document.getElementById("officerForm");

function escapeHtml(text) {
    let div = document.createElement("div");
    div.textContent = text === null || text === undefined ? "" : text;
    return div.innerHTML;
}

function show(text, isError) {
    message.textContent = text;
    message.style.color = isError ? "red" : "green";
}

function post(fields) {
    let body = new FormData();
    body.append("csrf_token", csrf);
    Object.keys(fields).forEach(function (k) { body.append(k, fields[k]); });
    return fetch(API, {
        method: "POST",
        headers: { "X-Requested-With": "XMLHttpRequest" },
        body: body,
        credentials: "same-origin"
    }).then(function (r) {
        return r.json().then(function (data) {
            if (r.status === 401 && data.redirect) window.location.href = data.redirect;
            return data;
        });
    });
}

function render(list) {
    table.innerHTML = "";
    if (list.length === 0) {
        table.innerHTML = "<tr class='empty-row'><td colspan='5'>No officers yet.</td></tr>";
        return;
    }
    list.forEach(function (o) {
        let row = document.createElement("tr");
        row.innerHTML =
            "<td>" + o.id + "</td><td>" + escapeHtml(o.full_name) + "</td><td>" +
            escapeHtml(o.email) + "</td><td>" + escapeHtml(o.created_at) + "</td>" +
            "<td><button type='button' class='btn btn-danger' data-id='" + o.id + "'>Remove</button></td>";
        table.appendChild(row);
    });
}

function load() {
    fetch(API, { headers: { "X-Requested-With": "XMLHttpRequest" }, credentials: "same-origin" })
        .then(function (r) { return r.json(); })
        .then(function (data) { if (data.success) render(data.officers); });
}

form.addEventListener("submit", function (event) {
    event.preventDefault();

    let name = form.full_name.value.trim();
    let email = form.email.value.trim();
    let password = form.password.value.trim();

    // JavaScript validation (PHP checks again)
    if (name === "" || !/^[a-zA-Z .]+$/.test(name)) {
        show("Enter a valid full name (letters, spaces, dots).", true);
        return;
    }
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        show("Enter a valid email address.", true);
        return;
    }
    if (password.length < 6) {
        show("Password must be at least 6 characters.", true);
        return;
    }

    post({ action: "add", full_name: name, email: email, password: password }).then(function (data) {
        if (data.success) {
            form.reset();
            show(data.message, false);
            render(data.officers);
        } else {
            show(data.errors.join(" "), true);
        }
    });
});

table.addEventListener("click", function (event) {
    let id = event.target.dataset.id;
    if (!id || !confirm("Remove this officer?")) return;

    post({ action: "delete", id: id }).then(function (data) {
        if (data.success) {
            show(data.message, false);
            render(data.officers);
        } else {
            show(data.errors.join(" "), true);
        }
    });
});

load();
