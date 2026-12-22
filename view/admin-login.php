<?php
require_once "../controller/common.php";
if (isset($_SESSION["admin_id"])) {            // already logged in -> go to dashboard
    header("Location: admin-dashboard.php");
    exit();
}
$last_email = $_COOKIE["last_admin_email"] ?? "";     // cookie: last email used
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | UniCare</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="stylesheet" href="../CSS/admin_login.css">
</head>

<body>

    <header class="navbar">
        <div class="logo">
            <img src="../assets/Images/aiub-logo.png" alt="UniCare Logo">
            <span>UniCare</span>
        </div>
        <nav>
            <a href="../index.html">Home</a>
            <a href="admin-login.php">Admin Login</a>
        </nav>
    </header>

    <section class="auth-section">
        <div class="auth-card">

            <h1>Admin Login</h1>
            <p>Login to your UniCare Admin Account</p>

            <!-- PHP validation messages (shown when JavaScript is off / server side errors) -->
            <div id="serverErrors">
<?php
if (isset($_SESSION["errors"])) {
    foreach ($_SESSION["errors"] as $error) {
        echo "<p style='color:red;'>" . htmlspecialchars($error) . "</p>";
    }
    unset($_SESSION["errors"]);
}
?>
            </div>

            <form id="loginForm" action="../controller/adminLoginController.php" method="POST" novalidate>

                <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">

                <div class="form-group">
                    <label for="adminEmail">Admin Email</label>
                    <input type="email" id="adminEmail" name="email"
                           placeholder="Enter your university email"
                           value="<?php echo htmlspecialchars($last_email); ?>">
                    <small id="adminEmailError"></small>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password">
                    <small id="passwordError"></small>
                </div>

                <button type="submit" class="auth-btn">Login</button>

                <p id="formMessage"></p>
            </form>

            <p class="back-link"><a href="../index.html">Back to Home</a></p>

        </div>
    </section>

    <script src="../javascript/AL_validation.js"></script>
</body>

</html>
