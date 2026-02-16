<?php
ob_start();
header('Content-Type: application/json');
require_once "../../config/security.php";
require_once "../../config/db_config.php";
require_once "../../includes/helpers.php";
ob_clean();

requireLoginAjax(); // Verifying Session 
verifyCSRF(); // Verifying CSRF token

$response = ["status" => 0, "message" => ""];

$photoRemoved = $_POST['photo_removed'] ?? 0;
$can_name           = clean($_POST['can_name']);
$can_gender         = $_POST['can_gender'] ?? '';
$can_dob            = $_POST['can_dob'] ?? '';
$can_work_status    = $_POST['can_work_status'] ?? '';
$can_exp_year       = $_POST['can_exp_year'] ?? '0';
$can_exp_month      = $_POST['can_exp_month'] ?? '0';
$can_curr_salary    = clean($_POST['can_curr_salary'] ?? '');
$can_np_id  = $_POST['can_np_id'] ?? '';
$phone_no           = clean($_POST['phone_no']);
$can_city           = clean($_POST['can_city']);
$can_area           = clean($_POST['can_area']);
$can_facebook       = clean($_POST['can_facebook']);
$can_twitter        = clean($_POST['can_twitter']);
$can_linkedin       = clean($_POST['can_linkedin']);

//echo "Work Status: ".$can_work_status;
$errors = [];
$status = "success";


// Photo validation and updates and DB updates

if (!empty($_FILES['can_photo']['name']) && $_FILES['can_photo']['error'] !== UPLOAD_ERR_NO_FILE) {  // Old photo deleted and new photo file selected
    // 🗑 Delete old photo

    $conn->begin_transaction();

    try {

    // Validation before upload

     $file       = $_FILES['can_photo'];
     $maxSize    = 2 * 1024 * 1024; // 2MB
     $ext = strtolower(pathinfo($_FILES['can_photo']['name'], PATHINFO_EXTENSION));
     $allowedExt = ['jpg', 'jpeg', 'png'];

     /*  1. Check upload errors */
     if ($file['error'] !== UPLOAD_ERR_OK) {
          throw new Exception("Photo upload failed");
     }
     if (!in_array($ext, $allowedExt)) {
          throw new Exception("Only JPG & PNG photo files are allowed");
     }
     if (!getimagesize($file['tmp_name'])) {
          throw new Exception("Invalid image file");
     }
     if ($file['size'] > $maxSize) {
          throw new Exception("File too large! Max size is 2MB.");
     }          

    // Step 1: Get old photo name
    $stmt = $conn->prepare("SELECT can_photo FROM candidate_master WHERE user_id=?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $stmt->bind_result($oldPhoto);
    $stmt->fetch();
    $stmt->close();

    // Step 2: Upload new file FIRST
    
     $newPhotoName = $user_id . "_" . date("Ymd_His") . "." . $ext;
     $uploadPath = "../../uploads/candidate/profile_photos/".$newPhotoName;

     if (!move_uploaded_file($_FILES['can_photo']['tmp_name'], $uploadPath)) {
          throw new Exception("Profile photo upload failed");
     }
     if ($_FILES['can_photo']['error'] !== 0) {
          throw new Exception("Profile photo upload failed");
     }

     // Step 3: Update DB with new photo name
    
     $stmt = $conn->prepare("UPDATE candidate_master SET can_photo=? WHERE user_id=?");
     $stmt->bind_param("si", $newPhotoName, $user_id);

     if (!$stmt->execute()) {
          throw new Exception("Profile photo update failed");
     }

     $conn->commit(); // DB success confirmed

     // Step 4: NOW delete old photo (after commit)
     if ($oldPhoto && file_exists("../../uploads/candidate/profile_photos/".$oldPhoto)) {
          unlink("../../uploads/candidate/profile_photos/".$oldPhoto);
     }

     // echo "Photo updated successfully";

     } catch (Exception $e) {
          $conn->rollback(); // DB rolled back
          //  Remove newly uploaded file because DB failed
          if (isset($uploadPath) && file_exists($uploadPath)) {
               unlink($uploadPath);
          }         
          /* echo $e->getMessage();
          echo json_encode([
          'status' => 'profile_photo_err',
          'message' => $e->getMessage()
          ]); */
          $errors['can_photo'] = $e->getMessage();
     }
     
}

if ($photoRemoved == 1 && empty($_FILES['can_photo']['name'])) {

     try {

     // Step 1: Get old photo name
     $stmt = $conn->prepare("SELECT can_photo FROM candidate_master WHERE user_id=?");
     $stmt->bind_param("i", $user_id);
     $stmt->execute();
     $stmt->bind_result($oldPhoto);
     $stmt->fetch();
     $stmt->close();
     $blankPhoto = "";
    
     // Step 2: Update DB with blank photo name
     $stmt = $conn->prepare("UPDATE candidate_master SET can_photo=? WHERE user_id=?");
     $stmt->bind_param("si", $blankPhoto, $user_id);

     if (!$stmt->execute()) {
          throw new Exception("Profile photo deletion failed. Please try sometime later.");
     }

     $conn->commit(); // DB success confirmed

     // Step 3: NOW delete old photo (after commit)
     if ($oldPhoto && file_exists("../../uploads/candidate/profile_photos/".$oldPhoto)) {
          if(!unlink("../../uploads/candidate/profile_photos/".$oldPhoto)) {
               throw new Exception("Unable to delete profile photo. Please try sometime later");
          }
     }

     // echo "Photo updated successfully";

     } catch (Exception $e) {

          $conn->rollback(); // DB rolled back
         /*  echo json_encode([
               'status' => 'profile_photo_err',  // status false
               'message' => $e->getMessage()
          ]); */
          $errors['can_photo'] = $e->getMessage();
     }
}

// Form Validation

/*  Regex */
$namePattern  = "/^[A-Za-z]+(?: [A-Za-z]+)*$/";
$alphaPattern = "/^[A-Za-z ]{2,}$/";


if ($can_name === "") {
    $errors['can_name'] = "Name is required";
} elseif (!preg_match($namePattern, $can_name)) {
    $errors['can_name'] = "Name should have only letters and spaces";
}

if (!$can_gender) {
    $errors['can_gender'] = "Gender is required";
}

if ($can_dob === "") {
    $errors['can_dob'] = "Date of birth is required";
}

if (!$can_work_status) {
    $errors['can_work_status'] = "Work status is required";
}

if ($can_work_status === "experienced" && $can_exp_year == '0' && $can_exp_month == '0') {
    $errors['can_exp_year'] = "Total work experience in years / months is required";
}

if ($can_work_status === "experienced" && $can_curr_salary === "") {
    $errors['can_curr_salary'] = "Salary is required PHP";
} elseif ($can_curr_salary && !ctype_digit($can_curr_salary)) {
    $errors['can_curr_salary'] = "Enter valid salary (numbers only) PHP";
}

if ($can_work_status === "experienced" && !$can_np_id) {
    $errors['can_np_id'] = "Notice period is required";
}

if ($phone_no === "") {
    $errors['phone_no'] = "Phone number is required";
}

if ($can_city && !preg_match($alphaPattern, $can_city)) {
    $errors['can_city'] = "City name should have only letters";
}

if ($can_area && !preg_match($alphaPattern, $can_area)) {
    $errors['can_area'] = "Area letters only";
}

/*  If validation failed */
if (!empty($errors)) {
     $status = "validation_err";
    echo json_encode(['status' => $status, 'errors' => $errors]);  
    exit;
}

// Updating profile details

$conn->begin_transaction(); // optional but professional

try {

     $date = DateTime::createFromFormat('d-m-Y', $can_dob);

     if (!$date) {
          throw new Exception("Invalid date format");
     }
     $can_dob = $date->format('Y-m-d');
     $stmt = $conn->prepare("UPDATE candidate_master 
                            SET can_name = ?, 
                                can_gender = ?, 
                                can_dob = ?, 
                                can_work_status = ?,
                                can_exp_year = ?,
                                can_exp_month = ?,
                                can_curr_salary = ?,
                                can_np_id = ?,
                                can_city = ?,
                                can_area = ?,
                                can_facebook = ?,
                                can_twitter = ?,
                                can_linkedin = ?,
                                updated_on = NOW(),
                                updated_by = ? 
                            WHERE user_id  = ?");

    $stmt->bind_param("ssssssssssssssi", $can_name, $can_gender, $can_dob, $can_work_status, $can_exp_year, $can_exp_month, $can_curr_salary, $can_np_id, $can_city,
                              $can_area, $can_facebook, $can_twitter, $can_linkedin, $updated_by, $user_id);

    if (!$stmt->execute()) {
        throw new Exception("Update failed");
    }

    if ($stmt->affected_rows > 0) {
        $conn->commit();
        echo json_encode([
          "status"     => 'success',
          "errors"     => ''
    ]);
    } else {
        throw new Exception("No changes made or invalid ID");
    }

} catch (Exception $e) {
    $conn->rollback();
       echo json_encode([
          "status"     => false,
          "errors"     => $e->getMessage()
    ]);
}



