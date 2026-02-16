<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$user_id   = $_SESSION['user_id']   ?? null;
$user_type = $_SESSION['user_type'] ?? null;
$email     = $_SESSION['email']     ?? null;

/*  Page-level login check (redirect) */
function requireLoginPage() {
    
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

/*  AJAX-level login check (JSON) */
// Verifying session in Ajax page, if expired this is handled in common_function.js 
function requireLoginAjax() {
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode([
            "status" => 0,
            "message" => "Session expired. Please login again."
        ]);
        exit;
    }
}

/*  CSRF generation (for forms/pages) */
function generateCSRF() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

/*  CSRF validation (POST/AJAX only) */
function verifyCSRF() {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (
            empty($_POST['csrf_token']) ||
            empty($_SESSION['csrf_token']) ||
            !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {
            http_response_code(403);
            echo json_encode([
                "status" => 0,
                "message" => "Invalid CSRF token"
            ]);
            exit;
        }
    }
}
