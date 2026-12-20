<?php
$name       = $_GET["name"] ?? "";
$student_id = $_GET["student_id"] ?? "";
$email      = $_GET["email"] ?? "";
$department = $_GET["dept"] ?? "";

$request_name = $_REQUEST["name"] ?? "";
$request_id   = $_REQUEST["id"] ?? "";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Successful | UniCare</title>
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

<h2>Registration Successful</h2>

<p>
    <strong>Student ID:</strong>
    <?php echo htmlspecialchars($student_id); ?>
</p>

<p>
    <strong>Name:</strong>
    <?php echo htmlspecialchars($name); ?>
</p>

<p>
    <strong>Email:</strong>
    <?php echo htmlspecialchars($email); ?>
</p>

<p>
    <strong>Department:</strong>
    <?php echo htmlspecialchars($department); ?>
</p>

<p>
    <strong>Request Name:</strong>
    <?php echo htmlspecialchars($request_name); ?>
</p>

<p>
    <strong>Request ID:</strong>
    <?php echo htmlspecialchars($request_id); ?>
</p>

<a href="student-register.html">Register Another Student</a>
<br>
<a href="student-login.html">Go to Login</a>

</body>
</html>