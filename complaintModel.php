<?php
require_once "db.php";

// All complaints (newest first). $status = "" means all.
function getComplaints($status = "")
{
    $conn = connectDB();
    if ($status === "") {
        $result = mysqli_query($conn, "SELECT c.*, o.full_name AS officer_name FROM complaints c
                                       LEFT JOIN officers o ON o.id = c.handled_by ORDER BY c.id DESC");
    } else {
        $stmt = mysqli_prepare($conn, "SELECT c.*, o.full_name AS officer_name FROM complaints c
                                       LEFT JOIN officers o ON o.id = c.handled_by
                                       WHERE c.status = ? ORDER BY c.id DESC");
        mysqli_stmt_bind_param($stmt, "s", $status);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
    }
    $list = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row;
    }
    mysqli_close($conn);
    return $list;
}

function getComplaintById($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT * FROM complaints WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $row;
}

// Counts for the dashboard cards
function getComplaintStats()
{
    $conn = connectDB();
    $stats = ["total" => 0, "new" => 0, "progress" => 0, "resolved" => 0];
    $result = mysqli_query($conn, "SELECT status, COUNT(*) AS n FROM complaints GROUP BY status");
    while ($row = mysqli_fetch_assoc($result)) {
        $stats["total"] += (int)$row["n"];
        if ($row["status"] === "New") $stats["new"] = (int)$row["n"];
        if ($row["status"] === "In Progress") $stats["progress"] = (int)$row["n"];
        if ($row["status"] === "Resolved") $stats["resolved"] = (int)$row["n"];
    }
    mysqli_close($conn);
    return $stats;
}

// Update status. Returns true/false (the controller checks the complaint exists first).
function updateComplaintStatus($id, $status, $officer_id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE complaints SET status = ?, handled_by = ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "sii", $status, $officer_id, $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

// Save the officer's response (and status together)
function saveComplaintResponse($id, $response, $status, $officer_id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "UPDATE complaints SET response = ?, status = ?, handled_by = ?, responded_at = NOW() WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "ssii", $response, $status, $officer_id, $id);
    $ok = mysqli_stmt_execute($stmt);
    $rows = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok && $rows > 0;
}
?>
