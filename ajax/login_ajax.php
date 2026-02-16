<?php
ob_start();
include '../config/db_config.php';
ob_clean();
header('Content-Type: application/json');


error_reporting(E_ALL);
ini_set('display_errors', 1);

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

$response = [
    "status" => "error",
    "email_error" => "",
    "password_error" => "",
    "general_error" => ""
];

if (empty($email)) {
    $response['email_error'] = "Email is required";
}
if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(["email_error" => "Invalid email format"]);
    exit;
}
if (empty($password)) {
    $response['password_error'] = "Password is required";
}
if ($response['email_error'] || $response['password_error']) {
    echo json_encode($response);
    exit;
}

$stmt = $conn->prepare("SELECT user_id, password, user_type FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if($res->num_rows === 0){
    echo json_encode(["email_error" => "Email doesn't exist"]);
    exit;
}

$user = $res->fetch_assoc();

// Validate password
if(!password_verify($password, $user['password'])){
    echo json_encode(["password_error" => "Incorrect password"]);
    exit;
}

// SUCCESS → login the user
session_start();
$_SESSION['user_id'] = $user['user_id'];
$_SESSION['email']   = $email;
$_SESSION['user_type'] = $user['user_type'];
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

echo json_encode([
    "status" => "success",
    "redirect" => ($user['user_type'] === 'candidate')
        ? "candidate/personal_details.php"
        : "employer/employer_profile.php"
    ]);
exit;