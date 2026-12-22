<?php
require_once "db.php";

// Check officer login. Returns the officer row (without password) or null.
function checkOfficerLogin($email, $password)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id, full_name, email, password FROM officers WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);

    if ($row && password_verify($password, $row["password"])) {
        unset($row["password"]);
        return $row;
    }
    return null;
}

// Used by Admin: create / assign a complaint officer account. Returns true/false.
function addOfficer($officer)
{
    $conn = connectDB();
    $hash = password_hash($officer["password"], PASSWORD_DEFAULT);
    $stmt = mysqli_prepare($conn, "INSERT INTO officers (full_name, email, password, created_by) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "sssi", $officer["full_name"], $officer["email"], $hash, $officer["created_by"]);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok;
}

function officerEmailExists($email)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id FROM officers WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $exists = mysqli_fetch_assoc($result) ? true : false;
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $exists;
}

function getOfficers()
{
    $conn = connectDB();
    $result = mysqli_query($conn, "SELECT id, full_name, email, created_at FROM officers ORDER BY id DESC");
    $list = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $list[] = $row;
    }
    mysqli_close($conn);
    return $list;
}

function deleteOfficer($id)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "DELETE FROM officers WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    $rows = mysqli_stmt_affected_rows($stmt);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $ok && $rows > 0;
}
?>
