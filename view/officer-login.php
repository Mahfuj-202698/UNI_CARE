<?php
require_once "../controller/common.php";
if (isset($_SESSION["officer_id"])) {            // already logged in -> go to dashboard
    header("Location: officer-dashboard.php");
    exit();
}
$last_email = $_COOKIE["last_officer_email"] ?? "";     // cookie: last email used
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complaint Officer Login | UniCare</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="stylesheet" href="../CSS/officer_login.css">
</head>

<body>

    <header class="navbar">
        <div class="logo">
            <img src="../assets/Images/aiub-logo.png" alt="UniCare Logo">
            <span>UniCare</span>
        </div>
        <nav>
            <a href="../index.html">Home</a>
            <a href="officer-login.php">Officer Login</a>
        </nav>
    </header>

    <section class="auth-section">
        <div class="auth-card">

            <h1>Complaint Officer Login</h1>
            <p>Login to your UniCare Officer Account</p>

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

            <form id="loginForm" action="../controller/officerLoginController.php" method="POST" novalidate>

                <input type="hidden" name="csrf_token" value="<?php echo csrfToken(); ?>">

                <div class="form-group">
                    <label for="officerEmail">Officer Email</label>
                    <input type="email" id="officerEmail" name="email"
                           placeholder="Enter your university email"
                           value="<?php echo htmlspecialchars($last_email); ?>">
                    <small id="officerEmailError"></small>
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

    <script src="../javascript/OL_validation.js"></script>
</body>

</html>
