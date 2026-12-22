<?php
// AJAX controller: Admin creates / assigns Complaint Officer accounts.
// GET  -> list of officers
// POST action=add (full_name, email, password)   | action=delete (id)
require_once "common.php";
require_once "../model/officerModel.php";

requireRoleJson("admin");

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    sendJson(["success" => true, "officers" => getOfficers()]);
}
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendJson(["success" => false, "errors" => ["Invalid request."]], 405);
}
if (!csrfValid()) {
    sendJson(["success" => false, "errors" => ["Invalid request. Refresh the page."]], 403);
}

$action = $_POST["action"] ?? "";

if ($action === "add") {
    $officer = [
        "full_name"  => trim($_POST["full_name"] ?? ""),
        "email"      => trim($_POST["email"] ?? ""),
        "password"   => trim($_POST["password"] ?? ""),
        "created_by" => (int)$_SESSION["admin_id"]
    ];
    $errors = [];

    if ($officer["full_name"] === "") {
        $errors[] = "Full name cannot be empty.";
    } elseif (!preg_match("/^[a-zA-Z .]+$/", $officer["full_name"])) {
        $errors[] = "Full name can contain only letters, spaces and dots.";
    }
    if (!filter_var($officer["email"], FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    } elseif (officerEmailExists($officer["email"])) {
        $errors[] = "This email already has an officer account.";
    }
    if (strlen($officer["password"]) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (!empty($errors)) {
        sendJson(["success" => false, "errors" => $errors], 422);
    }
    if (!addOfficer($officer)) {
        sendJson(["success" => false, "errors" => ["Could not create the officer."]], 500);
    }
    sendJson(["success" => true, "message" => "Complaint Officer created successfully!", "officers" => getOfficers()]);
}

if ($action === "delete") {
    $id = (int)($_POST["id"] ?? 0);
    if ($id > 0 && deleteOfficer($id)) {
        sendJson(["success" => true, "message" => "Officer removed.", "officers" => getOfficers()]);
    }
    sendJson(["success" => false, "errors" => ["Could not remove the officer."]], 422);
}

sendJson(["success" => false, "errors" => ["Unknown action."]], 422);
?>
