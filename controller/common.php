<?php
// Shared helpers for the Officer / Admin controllers and views.
// Include AFTER nothing else has printed output.

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        "lifetime" => 0,            // session cookie: ends when browser closes
        "path"     => "/",
        "httponly" => true,         // JavaScript cannot read the session cookie
        "samesite" => "Lax"
    ]);
    session_start();
}

// CSRF token: made once per session, sent with every form / AJAX POST
function csrfToken()
{
    if (empty($_SESSION["csrf_token"])) {
        $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf_token"];
}

function csrfValid()
{
    $sent = $_POST["csrf_token"] ?? ($_SERVER["HTTP_X_CSRF_TOKEN"] ?? "");
    return is_string($sent) && isset($_SESSION["csrf_token"]) && hash_equals($_SESSION["csrf_token"], $sent);
}

// Is this an AJAX (fetch) request?
function isAjax()
{
    return ($_SERVER["HTTP_X_REQUESTED_WITH"] ?? "") === "XMLHttpRequest";
}

function sendJson($data, $code = 200)
{
    http_response_code($code);
    header("Content-Type: application/json; charset=utf-8");
    echo json_encode($data);
    exit();
}

// Cookie helper (HttpOnly + SameSite). Never store passwords in cookies.
function saveCookie($name, $value, $days)
{
    setcookie($name, $value, [
        "expires"  => time() + ($days * 24 * 60 * 60),
        "path"     => "/",
        "httponly" => true,
        "samesite" => "Lax"
    ]);
}

// Login-attempt limit: 5 wrong tries -> wait 60 seconds
function loginLocked($key)
{
    $a = $_SESSION["attempts"][$key] ?? ["count" => 0, "time" => 0];
    if ($a["count"] >= 5) {
        $left = 60 - (time() - $a["time"]);
        if ($left > 0) {
            return $left;
        }
        $_SESSION["attempts"][$key] = ["count" => 0, "time" => 0];
    }
    return 0;
}

function loginFailed($key)
{
    $a = $_SESSION["attempts"][$key] ?? ["count" => 0, "time" => 0];
    $_SESSION["attempts"][$key] = ["count" => $a["count"] + 1, "time" => time()];
}

function loginReset($key)
{
    unset($_SESSION["attempts"][$key]);
}

// Page guard (views): redirect to login if the role is not logged in
function requireRole($role)
{
    $key = $role . "_id";
    if (!isset($_SESSION[$key])) {
        header("Location: " . $role . "-login.php");
        exit();
    }
}

// Guard for AJAX controllers: JSON 401 if not logged in
function requireRoleJson($role)
{
    if (!isset($_SESSION[$role . "_id"])) {
        sendJson(["success" => false, "errors" => ["Session expired. Please login again."], "redirect" => "../view/" . $role . "-login.php"], 401);
    }
}
?>
