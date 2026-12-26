<?php
require_once "db.php";

// Check admin login. Returns the admin row (without password) or null.
function checkAdminLogin($email, $password)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT id, full_name, email, password FROM admins WHERE email = ?");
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
?>
