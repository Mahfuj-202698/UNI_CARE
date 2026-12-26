<?php
// Database connection (MySQLi procedural style)
// Change the 4 details below if your MySQL user/password is different.
function connectDB()
{
    $conn = mysqli_connect("127.0.0.1", "root", "", "unicare_db");
    if (!$conn) {
        die("Database connection failed: " . mysqli_connect_error());
    }
    mysqli_set_charset($conn, "utf8mb4");
    return $conn;
}
?>
