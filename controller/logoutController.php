<?php
require_once "common.php";

// ?role=officer  or  ?role=admin
$role = ($_GET["role"] ?? "") === "admin" ? "admin" : "officer";

$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(session_name(), "", time() - 3600, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
}
session_destroy();

header("Location: ../view/" . $role . "-login.php");
exit();
?>
