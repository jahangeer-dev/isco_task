<?php
ob_start();  
include '../config/db_config.php';
require_once '../includes/helpers.php';
ob_clean(); 
header('Content-Type: application/json');

// error_reporting(E_ALL);
// ini_set('display_errors', 1);

$user_type = $_POST['userType'];
$email = clean($_POST['email']);
$phone = clean($_POST['phone_no']);
$can_name = clean($_POST['can_name']);
$can_work_status =  $_POST['can_work_status'];
$emp_company_name = clean($_POST['emp_company_name']);
$emp_contact_name = clean($_POST['emp_contact_name']);
$password = clean(($_POST['password']));
$confirm_password = clean($_POST['confirm_password']);
$t_c = isset($_POST['t_c']) ? 1 : 0;
$created_by = 1;
$updated_by = 1;

$email_exists = false;
$phone_exists = false;
$status = false;
$errors = [];

// Form Validation
// Full Name
if (($can_name == '' || strlen($can_name) < 3) && $user_type === "candidate") {
    $errors['can_name'] = "Full name must be at least 3 characters";
}
if(($emp_company_name == '' || strlen($emp_company_name) < 3) && $user_type === "employer") {
    $errors['emp_company_name'] = "Company name must be at least 3 characters";
}
if(($emp_contact_name == '' || strlen($emp_contact_name) < 3) && $user_type === "employer") {
    $errors['emp_contact_name'] = "Contact name must be at least 3 characters";
}
if (empty($email)) {
    $errors['email'] = "Email is required";
}
// Email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Invalid email format";
}
if (empty($phone)) {
    $errors['phone_no'] = "Phone number is required";
}
// Phone
if (!preg_match('/^\d{10}$/', $phone)) {
    $errors['phone_no'] = "Phone number must be 10 digits.";
}

// Password
if (strlen($password) < 6) {
    $errors['password'] = "Password must be at least 6 characters.";
}

if(empty($confirm_password)) {
    $errors["confirm_password"] = "Password and confirm password must be the same";
}
if(!($t_c)) {
    $errors["t_c"] = "Accept our terms and condtion for successful registration";
}

if (!empty($errors)) {
    echo json_encode(['status' => "validation_err", 'errors' => $errors]);  //status 0 means errors exist
    exit;
}

//Database Validation
// Check email
$sql = "SELECT user_id  FROM users WHERE email='$email' LIMIT 1";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    $email_exists = true;
    $status = "exist_user";
}

// Check phone
$sql = "SELECT user_id  FROM users WHERE phone_no ='$phone' LIMIT 1";
$result = $conn->query($sql);
if ($result && $result->num_rows > 0) {
    $phone_exists = true;
    $status = "exist_user";
}

if(!$email_exists && !$phone_exists) // If new phone number and email addres are not exist
{
    $conn->begin_transaction();
    try {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
       
        $user_table = $conn->prepare(
            "INSERT INTO users (
                email, phone_no, password, user_type,
                created_by, updated_by
            ) VALUES (?, ?, ?, ?, ?, ?)"
        );

        $user_table->bind_param(
            "ssssii",
            $email,
            $phone,
            $hashpassword,
            $user_type,
            $created_by,
            $updated_by
        );

        if (!$user_table->execute()) {
            throw new Exception($user_table->error);
        }
       

        $new_user_id = $conn->insert_id;
        
           
        if($user_type == 'candidate')
        {
           
            $candidate_master = $conn->prepare(
                "INSERT INTO candidate_master(
                    user_id, can_name, can_work_status, created_by, updated_by
                ) VALUES (?, ?, ?, ?, ?)"
            );
            $candidate_master->bind_param(
                "issss",
                $new_user_id,
                $can_name,
                $can_work_status,
                $created_by,
                $updated_by
            );
            if (!$candidate_master->execute()) {
                
                throw new Exception($candidate_master->error);
            }
           $status = true;
        }
        if($user_type == 'employer')
        {
            $employer_master = $conn->prepare(
                "INSERT INTO employer_master(
                    user_id, emp_company_name, emp_contact_name, created_by, updated_by
                    ) VALUES(?, ? ,?, ?, ?)"
            );
            $employer_master->bind_param(
                "issss",
                $new_user_id,
                $emp_company_name,
                $emp_contact_name,
                $created_by,
                $updated_by
            );
            if (!$employer_master->execute()) {
                throw new Exception("db_error");
            }
           $status = true;
        }
        $conn->commit();

        // Set session so user is logged in immediately after registration
        if (session_status() === PHP_SESSION_NONE) session_start();
        $_SESSION['user_id']   = $new_user_id;
        $_SESSION['user_type'] = $user_type;
        $_SESSION['email']     = $email;

    } catch (Exception $e) {
        echo $e->getMessage();
        $conn->rollback();
        $status = "db_error";
    }
}

echo json_encode([
    "email_exists" => $email_exists,
    "phone_exists" => $phone_exists,
    "status" => $status
]);
exit;