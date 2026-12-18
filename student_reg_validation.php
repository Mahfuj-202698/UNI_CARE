<?php
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname         = trim($_POST["fullname"] ?? "");
    $student_id       = trim($_POST["student_id"] ?? "");
    $email            = trim($_POST["email"] ?? "");
    $department       = trim($_POST["department"] ?? "");
    $password         = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";

    if (empty($fullname)) {
        $errors[] = "Full Name is required.";
    }

    if (empty($student_id)) {
        $errors[] = "Student ID is required.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }

    if (empty($department)) {
        $errors[] = "Please select your department.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must contain at least 6 characters.";
    }

    if (empty($confirm_password)) {
        $errors[] = "Please confirm your password.";
    } elseif ($password !== $confirm_password) {
        $errors[] = "Password and Confirm Password do not match.";
    }

    if (count($errors) == 0) {
        header(
            "Location: student_reg_success.php?name=" .
            urlencode($fullname) .
            "&id=" .
            urlencode($student_id) .
            "&email=" .
            urlencode($email) .
            "&dept=" .
            urlencode($department)
        );
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Registration Result | UniCare</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/student_reg.css">
</head>
<body>

<h2>Registration Result</h2>

<?php
if (count($errors) > 0) {
    echo "<h3>Registration Failed</h3>";
    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }
    echo '<a href="student-register.html">Go Back</a>';
} else {
    echo "<p>Registration successful.</p>";
}
?>

</body>
</html>