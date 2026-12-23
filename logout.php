<?php
session_start();
session_unset();
session_destroy();

// Delete Student  cookies on logout
$cookieExpire = time() - 3600;
setcookie("student_name", "", $cookieExpire, "/");
setcookie("student_id", "", $cookieExpire, "/");
setcookie("student_role", "", $cookieExpire, "/");

header("Location: student-login.html");
exit();