<?php
require_once "common.php";
require_once "../model/officerModel.php";

$redirectBack = "../view/officer-login.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email    = trim($_POST["email"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $errors   = [];

    // ---------- PHP validation ----------
    if (!csrfValid()) {
        $errors[] = "Invalid request. Please refresh the page and try again.";
    }
    if ($email === "") {
        $errors[] = "Officer Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Enter a valid email address.";
    }
    if ($password === "") {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    $wait = loginLocked("officer");
    if ($wait > 0) {
        $errors[] = "Too many failed attempts. Try again in $wait seconds.";
    }

    // ---------- Check database ----------
    if (empty($errors)) {
        $officer = checkOfficerLogin($email, $password);
        if ($officer) {
            session_regenerate_id(true);               // stop session fixation
            loginReset("officer");
            $_SESSION["officer_id"]    = (int)$officer["id"];
            $_SESSION["officer_name"]  = $officer["full_name"];
            $_SESSION["officer_email"] = $officer["email"];
            saveCookie("last_officer_email", $officer["email"], 7);   // cookie: remember email 7 days
        } else {
            loginFailed("officer");
            $errors[] = "Wrong email or password.";
        }
    }

    // ---------- Reply ----------
    if (isAjax()) {
        if (!empty($errors)) {
            sendJson(["success" => false, "errors" => $errors], 422);
        }
        sendJson(["success" => true, "redirect" => "../view/officer-dashboard.php"]);
    }

    // Normal (no JavaScript) form post: session message + redirect
    if (!empty($errors)) {
        $_SESSION["errors"] = $errors;
    } else {
        $redirectBack = "../view/officer-dashboard.php";
    }
}

header("Location: " . $redirectBack);
exit();
?>
