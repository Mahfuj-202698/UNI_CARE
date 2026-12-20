<?php
$errors = [];
 
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname         = trim($_POST["fullname"] ?? "");
    $employee_id      = trim($_POST["employee_id"] ?? "");
    $email            = trim($_POST["email"] ?? "");
    $department       = trim($_POST["department"] ?? "");
    $designation      = trim($_POST["designation"] ?? "");
    $password         = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
 
    if (empty($fullname)) {
        $errors[] = "Full Name is required.";
    }
 
    if (empty($employee_id)) {
        $errors[] = "Employee ID is required.";
    }
 
    if (empty($email)) {
        $errors[] = "University Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email address.";
    }
 
    if (empty($department)) {
        $errors[] = "Please select a department.";
    }
 
    if (empty($designation)) {
        $errors[] = "Please select a designation.";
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
            "Location: faculty_reg_success.php?name=" .
            urlencode($fullname) .
            "&emp_id=" .
            urlencode($employee_id) .
            "&email=" .
            urlencode($email) .
            "&dept=" .
            urlencode($department) .
            "&desig=" .
            urlencode($designation)
        );
        exit();
    }
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Faculty Registration Result | UniCare</title>
<link rel="stylesheet" href="CSS/style.css">
<link rel="stylesheet" href="CSS/faculty_reg.css">
</head>
<body>
 
<section class="auth-section">
<div class="auth-card">
<h2>Registration Result</h2>
 
        <?php
        if (count($errors) > 0) {
            echo "<h3>Registration Failed</h3>";
            foreach ($errors as $error) {
                echo "<p>" . htmlspecialchars($error) . "</p>";
            }
            echo '<a href="faculty-register.html" class="auth-btn">Go Back</a>';
        } else {
            echo "<p>Registration successful.</p>";
        }
        ?>
</div>
</section>
 
</body>
</html>