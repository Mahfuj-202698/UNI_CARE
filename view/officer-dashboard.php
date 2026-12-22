<?php
require_once "../controller/common.php";
require_once "../model/complaintModel.php";
requireRole("officer");                         // not logged in -> officer-login.php

$stats = getComplaintStats();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Officer Dashboard | UniCare</title>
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
            <a href="../controller/logoutController.php?role=officer" id="logoutBtn">Logout</a>
        </nav>
    </header>

    <div class="dashboard-container">

        <aside class="sidebar">
            <h2>Officer Panel</h2>
            <ul>
                <li><a href="#dashboard" class="active" data-filter="">Dashboard</a></li>
                <li><a href="#complaints" data-filter="">All Complaints</a></li>
                <li><a href="#complaints" data-filter="New">New Complaints</a></li>
                <li><a href="#complaints" data-filter="In Progress">In Progress</a></li>
                <li><a href="#complaints" data-filter="Resolved">Resolved Complaints</a></li>
                <li><a href="#profile">My Profile</a></li>
            </ul>
        </aside>

        <main class="main-content">

            <section id="dashboard">
                <h1>Complaint Officer Dashboard</h1>
                <p class="welcome-text">
                    Welcome, <span id="officerWelcome"><?php echo htmlspecialchars($_SESSION["officer_name"]); ?></span>
                </p>

                <div class="stats-container">
                    <div class="stat-card"><h3>Total Complaints</h3><p id="totalComplaints"><?php echo $stats["total"]; ?></p></div>
                    <div class="stat-card"><h3>New Complaints</h3><p id="newCount"><?php echo $stats["new"]; ?></p></div>
                    <div class="stat-card"><h3>In Progress</h3><p id="progressCount"><?php echo $stats["progress"]; ?></p></div>
                    <div class="stat-card"><h3>Resolved</h3><p id="resolvedCount"><?php echo $stats["resolved"]; ?></p></div>
                </div>
            </section>

            <section id="complaints" class="complaint-section">
                <h2 id="tableTitle">All Complaints</h2>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Complaint ID</th>
                                <th>Student ID</th>
                                <th>Category</th>
                                <th>Subject</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Response</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="complaintTable">
                            <tr class="empty-row"><td colspan="8">Loading complaints...</td></tr>
                        </tbody>
                    </table>
                </div>

                <p id="statusMessage"></p>
            </section>

            <section id="profile" class="info-section">
                <h2>My Profile</h2>
                <div class="profile-card">
                    <p><strong>Name:</strong> <?php echo htmlspecialchars($_SESSION["officer_name"]); ?></p>
                    <p><strong>Role:</strong> Complaint Officer</p>
                    <p><strong>Email:</strong> <span id="officerEmail"><?php echo htmlspecialchars($_SESSION["officer_email"]); ?></span></p>
                    <p><strong>Department:</strong> Complaint Management</p>
                </div>
            </section>

        </main>
    </div>

    <!-- Respond modal -->
    <div class="modal" id="respondModal">
        <div class="modal-box">
            <h2>Complaint <span id="mId"></span></h2>
            <div class="detail" id="mDetail"></div>

            <label for="mStatus">Status</label>
            <select id="mStatus">
                <option value="New">New</option>
                <option value="In Progress">In Progress</option>
                <option value="Resolved">Resolved</option>
            </select>

            <label for="mResponse">Your Response</label>
            <textarea id="mResponse" maxlength="1000" placeholder="Write a response to the student..."></textarea>
            <small id="mError" class="msg-error"></small>

            <div class="modal-actions">
                <button type="button" class="btn btn-grey" id="mCancel">Cancel</button>
                <button type="button" class="btn" id="mSend">Send Response</button>
            </div>
        </div>
    </div>

    <input type="hidden" id="csrfToken" value="<?php echo csrfToken(); ?>">
    <script src="../javascript/officer_dashboard.js"></script>
</body>

</html>
