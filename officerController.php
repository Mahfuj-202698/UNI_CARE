<?php
// AJAX controller for the Officer Dashboard.
// GET  ?action=list&status=New|In Progress|Resolved|""   -> complaints + stats
// POST action=update_status  (id, status)
// POST action=respond        (id, response, status)
require_once "common.php";
require_once "../model/complaintModel.php";

requireRoleJson("officer");                       // only a logged-in officer
$officer_id = (int)$_SESSION["officer_id"];
$allowed    = ["New", "In Progress", "Resolved"];

// ---------- READ ----------
if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $status = trim($_GET["status"] ?? "");
    if ($status !== "" && !in_array($status, $allowed, true)) {
        sendJson(["success" => false, "errors" => ["Invalid status filter."]], 422);
    }
    sendJson([
        "success"    => true,
        "complaints" => getComplaints($status),
        "stats"      => getComplaintStats()
    ]);
}

// ---------- WRITE ----------
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    sendJson(["success" => false, "errors" => ["Invalid request."]], 405);
}
if (!csrfValid()) {
    sendJson(["success" => false, "errors" => ["Invalid request. Refresh the page."]], 403);
}

$action = $_POST["action"] ?? "";
$id     = (int)($_POST["id"] ?? 0);
$status = trim($_POST["status"] ?? "");
$errors = [];

if ($id <= 0 || !getComplaintById($id)) {
    $errors[] = "Complaint not found.";
}
if (!in_array($status, $allowed, true)) {
    $errors[] = "Status must be New, In Progress or Resolved.";
}

if ($action === "update_status") {
    if (empty($errors) && !updateComplaintStatus($id, $status, $officer_id)) {
        $errors[] = "Could not update the status.";
    }
    $message = "Complaint status updated successfully!";

} elseif ($action === "respond") {
    $response = trim($_POST["response"] ?? "");
    if ($response === "") {
        $errors[] = "Response cannot be empty.";
    } elseif (strlen($response) < 5 || strlen($response) > 1000) {
        $errors[] = "Response must be 5 to 1000 characters.";
    }
    if (empty($errors) && !saveComplaintResponse($id, $response, $status, $officer_id)) {
        $errors[] = "Could not save the response.";
    }
    $message = "Response sent successfully!";

} else {
    $errors[] = "Unknown action.";
}

if (!empty($errors)) {
    sendJson(["success" => false, "errors" => $errors], 422);
}
sendJson(["success" => true, "message" => $message, "stats" => getComplaintStats()]);
?>
