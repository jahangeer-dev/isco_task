<?php
ob_start();
header('Content-Type: application/json');
require_once "../../config/security.php";
require_once "../../config/db_config.php";
require_once "../../includes/helpers.php";
ob_clean();

requireLoginAjax();
verifyCSRF();

$response = ["status" => 0, "message" => ""];

// Collect form data
$logoRemoved = $_POST['logo_removed'] ?? 0;
$company_name = clean($_POST['company_name'] ?? '');
$trade_name = clean($_POST['trade_name'] ?? '');
$company_type_id = $_POST['company_type_id'] ?? '';
$industry_type_id = $_POST['industry_type_id'] ?? '';
$company_description = clean($_POST['company_description'] ?? '');
$year_of_establishment = clean($_POST['year_of_establishment'] ?? '');
$company_size = clean($_POST['company_size'] ?? '');
$company_website = clean($_POST['company_website'] ?? '');

// Address
$addr_line1 = clean($_POST['addr_line1'] ?? '');
$addr_line2 = clean($_POST['addr_line2'] ?? '');
$city = clean($_POST['city'] ?? '');
$state = clean($_POST['state'] ?? '');
$pincode = clean($_POST['pincode'] ?? '');
$country = clean($_POST['country'] ?? 'India');
$gst_registered_address = $_POST['gst_registered_address'] ?? 'no';

// Contact Person
$contact_person_name = clean($_POST['contact_person_name'] ?? '');
$designation = clean($_POST['designation'] ?? '');
$mobile_no = clean($_POST['mobile_no'] ?? '');
$official_email = clean($_POST['official_email'] ?? '');
$alternate_contact_no = clean($_POST['alternate_contact_no'] ?? '');
$linkedin_profile = clean($_POST['linkedin_profile'] ?? '');

// Legal Documents
$pan_card = clean($_POST['pan_card'] ?? '');
$gst_certificate = clean($_POST['gst_certificate'] ?? '');
$incorporation_cert = clean($_POST['incorporation_cert'] ?? '');
$shop_establishment_cert = clean($_POST['shop_establishment_cert'] ?? '');
$msme_certificate = clean($_POST['msme_certificate'] ?? '');
$cin_number = clean($_POST['cin_number'] ?? '');
$llpin = clean($_POST['llpin'] ?? '');
$tan_number = clean($_POST['tan_number'] ?? '');
$company_reg_number = clean($_POST['company_reg_number'] ?? '');

// Job Preferences
$job_types = $_POST['job_types'] ?? [];
$hiring_locations = clean($_POST['hiring_locations'] ?? '');
$remote_option = $_POST['remote_option'] ?? 'no';
$salary_disclosure = $_POST['salary_disclosure'] ?? 'yes';
$profile_visibility = $_POST['profile_visibility'] ?? 'public';

$errors = [];


// ===================== Validation =====================
$namePattern = "/^[A-Za-z0-9 .&,'-]+$/";
$alphaPattern = "/^[A-Za-z ]{2,}$/";

if ($company_name === "") {
    $errors['company_name'] = "Company name is required";
} elseif (!preg_match($namePattern, $company_name)) {
    $errors['company_name'] = "Company name contains invalid characters";
}

if (!$company_type_id) {
    $errors['company_type_id'] = "Company type is required";
}

if (!$industry_type_id) {
    $errors['industry_type_id'] = "Industry type is required";
}

if ($contact_person_name === "") {
    $errors['contact_person_name'] = "Contact person name is required";
}

if ($mobile_no === "") {
    $errors['mobile_no'] = "Mobile number is required";
} elseif (!preg_match("/^[0-9]{10}$/", $mobile_no)) {
    $errors['mobile_no'] = "Enter a valid 10-digit mobile number";
}

if ($official_email === "") {
    $errors['official_email'] = "Official email is required";
} elseif (!filter_var($official_email, FILTER_VALIDATE_EMAIL)) {
    $errors['official_email'] = "Enter a valid email address";
}

if ($pincode !== "" && !preg_match("/^[0-9]{6}$/", $pincode)) {
    $errors['pincode'] = "Enter a valid 6-digit PIN code";
}

if ($pan_card !== "" && !preg_match("/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/", strtoupper($pan_card))) {
    $errors['pan_card'] = "Enter a valid PAN number (e.g., ABCDE1234F)";
}

// Validate logo file (if uploaded) BEFORE any DB work
$newLogoName = "";
$uploadPath = "";
$uploadDir = __DIR__ . "/../../uploads/employer/logos/";

if (!empty($_FILES['company_logo']['name']) && $_FILES['company_logo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['company_logo'];
    $maxSize = 2 * 1024 * 1024;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExt = ['jpg', 'jpeg', 'png'];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors['company_logo'] = "Logo upload failed";
    } elseif (!in_array($ext, $allowedExt)) {
        $errors['company_logo'] = "Only JPG & PNG files are allowed";
    } elseif (!getimagesize($file['tmp_name'])) {
        $errors['company_logo'] = "Invalid image file";
    } elseif ($file['size'] > $maxSize) {
        $errors['company_logo'] = "File too large! Max size is 2MB.";
    } else {
        $newLogoName = "emp_" . $user_id . "_" . date("Ymd_His") . "." . $ext;
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }
    }
}

if (!empty($errors)) {
    echo json_encode(['status' => 'validation_err', 'errors' => $errors]);
    exit;
}


// ===================== Upsert Employer Details =====================
$conn->begin_transaction();

try {
    // Check if record exists and get old logo
    $checkStmt = $conn->prepare("SELECT ed_id, company_logo FROM employer_details_master WHERE user_id = ?");
    $checkStmt->bind_param("i", $user_id);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    $existingRow = $checkResult->fetch_assoc();
    $exists = $existingRow !== null;
    $oldLogo = $exists ? $existingRow['company_logo'] : '';
    $checkStmt->close();

    if ($exists) {
        // UPDATE
        $stmt = $conn->prepare("UPDATE employer_details_master SET
            company_name=?, trade_name=?, company_type_id=?, industry_type_id=?,
            company_description=?, year_of_establishment=?, company_size=?, company_website=?,
            addr_line1=?, addr_line2=?, city=?, state=?, pincode=?, country=?, gst_registered_address=?,
            contact_person_name=?, designation=?, mobile_no=?, official_email=?,
            alternate_contact_no=?, linkedin_profile=?,
            pan_card=?, gst_certificate=?, incorporation_cert=?, shop_establishment_cert=?,
            msme_certificate=?, cin_number=?, llpin=?, tan_number=?, company_reg_number=?,
            hiring_locations=?, remote_option=?, salary_disclosure=?, profile_visibility=?,
            updated_on=NOW(), updated_by=?
            WHERE user_id=?");

        $stmt->bind_param(
            "ssiissssssssssssssssssssssssssssssii",
            $company_name,
            $trade_name,
            $company_type_id,
            $industry_type_id,
            $company_description,
            $year_of_establishment,
            $company_size,
            $company_website,
            $addr_line1,
            $addr_line2,
            $city,
            $state,
            $pincode,
            $country,
            $gst_registered_address,
            $contact_person_name,
            $designation,
            $mobile_no,
            $official_email,
            $alternate_contact_no,
            $linkedin_profile,
            $pan_card,
            $gst_certificate,
            $incorporation_cert,
            $shop_establishment_cert,
            $msme_certificate,
            $cin_number,
            $llpin,
            $tan_number,
            $company_reg_number,
            $hiring_locations,
            $remote_option,
            $salary_disclosure,
            $profile_visibility,
            $user_id,
            $user_id
        );

    } else {
        // INSERT
        $stmt = $conn->prepare("INSERT INTO employer_details_master
            (user_id, company_name, trade_name, company_type_id, industry_type_id,
             company_description, year_of_establishment, company_size, company_website,
             addr_line1, addr_line2, city, state, pincode, country, gst_registered_address,
             contact_person_name, designation, mobile_no, official_email,
             alternate_contact_no, linkedin_profile,
             pan_card, gst_certificate, incorporation_cert, shop_establishment_cert,
             msme_certificate, cin_number, llpin, tan_number, company_reg_number,
             hiring_locations, remote_option, salary_disclosure, profile_visibility,
             created_by, updated_by)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        $stmt->bind_param(
            "issiissssssssssssssssssssssssssssssii",
            $user_id,
            $company_name,
            $trade_name,
            $company_type_id,
            $industry_type_id,
            $company_description,
            $year_of_establishment,
            $company_size,
            $company_website,
            $addr_line1,
            $addr_line2,
            $city,
            $state,
            $pincode,
            $country,
            $gst_registered_address,
            $contact_person_name,
            $designation,
            $mobile_no,
            $official_email,
            $alternate_contact_no,
            $linkedin_profile,
            $pan_card,
            $gst_certificate,
            $incorporation_cert,
            $shop_establishment_cert,
            $msme_certificate,
            $cin_number,
            $llpin,
            $tan_number,
            $company_reg_number,
            $hiring_locations,
            $remote_option,
            $salary_disclosure,
            $profile_visibility,
            $user_id,
            $user_id
        );
    }

    if (!$stmt->execute()) {
        throw new Exception("Update failed: " . $stmt->error);
    }

    // ===================== Logo Upload (AFTER row exists) =====================
    if ($newLogoName !== "") {
        $uploadPath = $uploadDir . $newLogoName;

        if (!move_uploaded_file($_FILES['company_logo']['tmp_name'], $uploadPath)) {
            throw new Exception("Logo upload failed");
        }

        // Update DB with logo name
        $logoStmt = $conn->prepare("UPDATE employer_details_master SET company_logo=? WHERE user_id=?");
        $logoStmt->bind_param("si", $newLogoName, $user_id);

        if (!$logoStmt->execute()) {
            if (file_exists($uploadPath)) unlink($uploadPath);
            throw new Exception("Logo update failed");
        }

        // Delete old logo file
        if ($oldLogo && file_exists($uploadDir . $oldLogo)) {
            unlink($uploadDir . $oldLogo);
        }
    }

    // ===================== Logo Removal =====================
    if ($logoRemoved == 1 && $newLogoName === "") {
        $blankLogo = "";
        $logoStmt = $conn->prepare("UPDATE employer_details_master SET company_logo=? WHERE user_id=?");
        $logoStmt->bind_param("si", $blankLogo, $user_id);
        $logoStmt->execute();

        if ($oldLogo && file_exists($uploadDir . $oldLogo)) {
            unlink($uploadDir . $oldLogo);
        }
    }

    // ===================== Handle Job Types =====================
    $delStmt = $conn->prepare("DELETE FROM employer_job_types WHERE user_id = ?");
    $delStmt->bind_param("i", $user_id);
    $delStmt->execute();

    if (!empty($job_types) && is_array($job_types)) {
        $jtStmt = $conn->prepare("INSERT INTO employer_job_types (user_id, jt_id) VALUES (?, ?)");
        foreach ($job_types as $jt_id) {
            $jt_id = intval($jt_id);
            $jtStmt->bind_param("ii", $user_id, $jt_id);
            $jtStmt->execute();
        }
    }

    $conn->commit();
    echo json_encode([
        "status" => 'success',
        "errors" => ''
    ]);

} catch (Exception $e) {
    $conn->rollback();
    // Clean up uploaded file on failure
    if ($uploadPath && file_exists($uploadPath)) {
        unlink($uploadPath);
    }
    echo json_encode([
        "status" => false,
        "errors" => $e->getMessage()
    ]);
}
