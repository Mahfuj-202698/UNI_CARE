
<?php
$name        = $_GET["name"] ?? "";
$employee_id = $_GET["emp_id"] ?? "";
$email       = $_GET["email"] ?? "";
$department  = $_GET["dept"] ?? "";
$designation = $_GET["desig"] ?? "";
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Faculty Registration Successful | UniCare</title>
<link rel="stylesheet" href="CSS/style.css">
</head>
<body>
 
<h2>Faculty Registration Successful</h2>
 
<p><strong>Employee ID:</strong> <?php echo htmlspecialchars($employee_id); ?></p>
<p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
<p><strong>Department:</strong> <?php echo htmlspecialchars($department); ?></p>
<p><strong>Designation:</strong> <?php echo htmlspecialchars($designation); ?></p>
 
<a href="faculty-register.html">Register Another Faculty</a>
<br>
<a href="faculty-login.html">Go to Faculty Login</a>
 
</body>
</html>