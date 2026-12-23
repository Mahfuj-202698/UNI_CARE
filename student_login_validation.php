<?php
session_start();
require_once __DIR__ . "/config/db.php";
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
        $stmt = $conn->prepare(
            "SELECT id, fullname, student_id, department, password FROM students WHERE student_id = ? LIMIT 1"
        );
        $stmt->bind_param("s", $student_id);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user["password"])) {
            session_regenerate_id(true);
            $_SESSION["user_id"]    = $user["id"];
            $_SESSION["username"]   = $user["fullname"];
            $_SESSION["student_id"] = $user["student_id"];
            $_SESSION["department"] = $user["department"];
            $_SESSION["role"]       = "student";

            // Student cookie set (1 hour)
            $cookieExpiry = time() + 3600;
            setcookie("student_name", $user["fullname"], $cookieExpiry, "/");
            setcookie("student_id", $user["student_id"], $cookieExpiry, "/");
            setcookie("student_role", "student", $cookieExpiry, "/");
        
            header("Location: student-dashboard.php");
            exit();
        } else {
            $errors[] = "Invalid Student ID or password.";
        }
    }
}

// Direct GET/refresh guard
else {
    $errors[] = "Please submit the login form first.";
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