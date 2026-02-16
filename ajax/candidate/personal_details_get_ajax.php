<?php
ob_start();
require_once "../../config/security.php";
require_once "../../config/db_config.php";
ob_clean();

requireLoginAjax();
verifyCSRF();


if($_REQUEST['val'] == 'noticePeriod') {
    $np_sql = "SELECT np_id, np_value
        FROM notice_period_master
        WHERE status = 'active'
        ORDER BY np_id";

    $result = $conn->query($np_sql);

    $list = [];

    while ($row = $result->fetch_assoc()) {
        $list[] = [
            "id"   => $row['np_id'], // id and text variables should not be changed because this is passing in common_function.js file
            "text" => $row['np_value']
        ];
    }
    echo json_encode([
        "list"     => $list
    ]);
}

if($_REQUEST['val'] == 'allData') 
{
    $can_details_sql = "SELECT u.email, u.email_verified, u.phone_no, u.phone_no_verified, cm.can_name, cm.can_photo, cm.can_gender, 
                                DATE_FORMAT(cm.can_dob, '%d-%m-%Y') AS can_dob, cm.can_work_status,
                                cm.can_exp_year, cm.can_exp_month, cm.can_curr_salary, cm.can_np_id, 
                                cm.can_city, cm.can_area, cm.can_facebook, cm.can_twitter, cm.can_linkedin
                        FROM users u
                        INNER JOIN candidate_master cm
                        ON u.user_id = cm.user_id  
                        WHERE u.user_id = ?";
    $stmt = $conn->prepare($can_details_sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        echo json_encode([
            "status" => 1,
            "data" => $row
        ]);
    } else {
        echo json_encode([
            "status" => 0,
            "message" => "Profile not found"
        ]);
    }
}



