<?php
session_start();

if (!isset($_SESSION["username"]) || ($_SESSION["role"] ?? "") !== "student") {
    header("Location: student-login.html");
    exit();
}
// Read Student cookies (fallback to session if cookie is missing)
$studentName = $_COOKIE["student_name"] ?? $_SESSION["username"];
$studentId   = $_COOKIE["student_id"] ?? ($_SESSION["student_id"] ?? "");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard | UniCare</title>

    <link rel="stylesheet" href="CSS/student_dashboard.css">

</head>

<body>

    <!-- Header -->
    <header class="navbar">

        <div class="logo">
            <img src="assets/images/aiub-logo.png" alt="AIUB Logo">
            <span>UniCare</span>
        </div>

        <div class="student-info">
           <span id="studentWelcome">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?></span>
           <a href="logout.php" class="logout-btn">Logout</a>
        </div>

    </header>


    <!-- Dashboard Layout -->
    <div class="dashboard-container">

        <!-- Sidebar -->
        <aside class="sidebar">

            <h3>Student Panel</h3>

            <a href="#dashboard" class="active">Dashboard</a>

            <a href="#submit-complaint">Submit Complaint</a>

            <a href="#my-complaints">My Complaints</a>

            <a href="#profile">My Profile</a>

        </aside>


        <!-- Main Content -->
        <main class="main-content" id="dashboard">

            <div class="page-heading">
                <h1>Student Dashboard</h1>
                <p>Welcome to your UniCare account.</p>
            </div>


            <!-- Statistics -->
            <section class="stats-container">

                <div class="stat-card blue">
                    <h3>Total Complaints</h3>
                    <h1 id="totalComplaints">3</h1>
                </div>

                <div class="stat-card orange">
                    <h3>Pending Complaints</h3>
                    <h1 id="pendingComplaints">2</h1>
                </div>

                <div class="stat-card green">
                    <h3>Resolved Complaints</h3>
                    <h1 id="resolvedComplaints">1</h1>
                </div>

            </section>


            <!-- Submit Complaint -->
            <section class="content-card" id="submit-complaint">

                <h2>Submit New Complaint</h2>

                <form id="complaintForm">

                    <div class="form-group">

                        <label for="complaintTitle">
                            Complaint Title
                        </label>

                        <input
                            type="text"
                            id="complaintTitle"
                            placeholder="Enter complaint title"
                            required
                        >

                    </div>


                    <div class="form-group">

                        <label for="category">
                            Complaint Category
                        </label>

                        <select id="category" required>

                            <option value="">Select Category</option>

                            <option value="Academic">Academic</option>

                            <option value="IT Support">IT Support</option>

                            <option value="Classroom">Classroom</option>

                            <option value="Administration">Administration</option>

                            <option value="Other">Other</option>

                        </select>

                    </div>


                    <div class="form-group">

                        <label for="description">
                            Description
                        </label>

                        <textarea
                            id="description"
                            rows="4"
                            placeholder="Describe your complaint..."
                            required
                        ></textarea>

                    </div>


                    <button type="submit" class="submit-btn">
                        Submit Complaint
                    </button>

                    <p id="complaintMessage"></p>

                </form>

            </section>


            <!-- My Complaints -->
            <section class="content-card" id="my-complaints">

                <h2>My Recent Complaints</h2>

                <div class="table-wrapper">

                    <table>

                        <thead>

                            <tr>
                                <th>Complaint ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody id="complaintTable">

                            <tr>
                                <td>UC001</td>
                                <td>Classroom Projector Issue</td>
                                <td>Classroom</td>
                                <td><span class="status pending">Pending</span></td>
                            </tr>

                            <tr>
                                <td>UC002</td>
                                <td>WiFi Connection Problem</td>
                                <td>IT Support</td>
                                <td><span class="status pending">Pending</span></td>
                            </tr>

                            <tr>
                                <td>UC003</td>
                                <td>Course Registration Issue</td>
                                <td>Academic</td>
                                <td><span class="status resolved">Resolved</span></td>
                            </tr>

                        </tbody>

                    </table>

                </div>

            </section>


            <!-- Profile -->
            <section class="content-card" id="profile">

                <h2>My Profile</h2>

                <p><strong>Student ID:</strong>
                    <span id="profileStudentId"><?php echo htmlspecialchars($_SESSION["student_id"] ?? ""); ?></span>
                </p>>
                <?php if (!empty($_SESSION["department"])): ?>
                <p><strong>Department:</strong> <?php echo htmlspecialchars($_SESSION["department"]); ?></p>
                <?php endif; ?>
                <p><strong>Account Type:</strong> Student</p>

                <p><strong>University:</strong> AIUB</p>

            </section>


            <!-- Footer -->
            <footer>
                <p>© 2026 UniCare | University Complaint Management System</p>
            </footer>

        </main>

    </div>


    <script src="javascript/student_dashboard.js"></script>

</body>
</html>
