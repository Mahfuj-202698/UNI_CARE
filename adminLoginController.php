<?php
require_once "common.php";
require_once "../model/adminModel.php";

$redirectBack = "../view/admin-login.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $errors   = [];

    // ---------- PHP validation ----------
    if (!csrfValid()) {
        $errors[] = "Invalid request. Please refresh the page and try again.";
    }
    if ($email === "") {
        $errors[] = "Admin Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if ($password === "") {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    $wait = loginLocked("admin");
    if ($wait > 0) {
        $errors[] = "Too many failed attempts. Try again in $wait seconds.";
    }

    // ---------- Check database ----------
    if (empty($errors)) {
        $admin = checkAdminLogin($email, $password);
        if ($admin) {
            session_regenerate_id(true);               // stop session fixation
            loginReset("admin");
            $_SESSION["admin_id"]    = (int)$admin["id"];
            $_SESSION["admin_name"]  = $admin["full_name"];
            $_SESSION["admin_email"] = $admin["email"];
            saveCookie("last_admin_email", $admin["email"], 7);   // cookie: remember email 7 days
        } else {
            loginFailed("admin");
            $errors[] = "Wrong email or password.";
        }
    }

    // ---------- Reply ----------
    if (isAjax()) {
        if (!empty($errors)) {
            sendJson(["success" => false, "errors" => $errors], 422);
        }
        sendJson(["success" => true, "redirect" => "../view/admin-dashboard.php"]);
    }

    // Normal (no JavaScript) form post: session message + redirect
    if (!empty($errors)) {
        $_SESSION["errors"] = $errors;
    } else {
        $redirectBack = "../view/admin-dashboard.php";
    }
}

header("Location: " . $redirectBack);
exit();
?>
