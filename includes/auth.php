
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
function require_login() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

// Check user's role
function require_role($allowed_roles) {
    require_login();

    $user_role = strtolower($_SESSION['role'] ?? '');

    if (!in_array($user_role, $allowed_roles)) {
        http_response_code(403);
        exit("Access Denied! You are not authorized to access this page.");
    }
}

?>
