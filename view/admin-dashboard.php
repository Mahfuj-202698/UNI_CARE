<?php
require_once "../controller/common.php";
requireRole("admin");                            // not logged in -> admin-login.php
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | UniCare</title>
    <link rel="stylesheet" href="../CSS/style.css">
    <link rel="stylesheet" href="../CSS/officer_dashboard.css">
</head>

<body>

    <header class="navbar">
        <div class="logo">
            <img src="../assets/Images/aiub-logo.png" alt="UniCare Logo">
            <span>UniCare</span>
        </div>
        <nav>
            <a href="../index.html">Home</a>
            <a href="../controller/logoutController.php?role=admin">Logout</a>
        </nav>
    </header>

    <div class="dashboard-container">

        <aside class="sidebar">
            <h2>Admin Panel</h2>
            <ul>
                <li><a href="#officers" class="active">Complaint Officers</a></li>
            </ul>
        </aside>

        <main class="main-content">

            <h1>System Administrator</h1>
            <p class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION["admin_name"]); ?></p>

            <section id="officers" class="complaint-section">
                <h2>Create Complaint Officer</h2>
                <p style="color:#666; margin-bottom:15px;">Officers cannot register themselves. Accounts are created here by the Admin.</p>

                <form id="officerForm" class="" novalidate>
                    <div class="inline-form">
                        <div>
                            <label for="full_name">Full Name</label>
                            <input type="text" id="full_name" name="full_name">
                        </div>
                        <div>
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email">
                        </div>
                        <div>
                            <label for="password">Temporary Password</label>
                            <input type="password" id="password" name="password">
                        </div>
                    </div>
                    <button type="submit" class="btn">Create Officer</button>
                    <p id="officerMessage" style="margin-top:12px;"></p>
                </form>
            </section>

            <section class="complaint-section">
                <h2>All Complaint Officers</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr><th>ID</th><th>Name</th><th>Email</th><th>Created</th><th>Action</th></tr>
                        </thead>
                        <tbody id="officerTable"></tbody>
                    </table>
                </div>
            </section>

        </main>
    </div>

    <input type="hidden" id="csrfToken" value="<?php echo csrfToken(); ?>">
    <script src="../javascript/admin_dashboard.js"></script>
</body>

</html>
