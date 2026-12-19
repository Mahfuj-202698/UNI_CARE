<?php
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = trim($_POST["student_id"] ?? "");
    $password   = $_POST["password"] ?? "";

    if (empty($student_id)) {
        $errors[] = "Student ID is required.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must contain at least 6 characters.";
    }

    if (count($errors) == 0) {
        
        header("Location: student-dashboard.html?id=" . urlencode($student_id));
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Result | UniCare</title>
    <link rel="stylesheet" href="CSS/style.css">
    <link rel="stylesheet" href="CSS/student_login.css">
</head>
<body>

<section class="auth-section">
    <div class="auth-card">
        <h2>Login Result</h2>

        <?php
        if (count($errors) > 0) {
            echo "<h3>Login Failed</h3>";
            foreach ($errors as $error) {
                echo "<p>" . htmlspecialchars($error) . "</p>";
            }
            echo '<a href="student-login.html" class="auth-btn">Go Back</a>';
        }
        ?>
    </div>
</section>

</body>
</html>