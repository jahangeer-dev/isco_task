<?php
ob_start();
require_once "../../config/security.php";
require_once "../../config/db_config.php";
ob_clean();

requireLoginAjax();
verifyCSRF();


// Company Types dropdown
if ($_REQUEST['val'] == 'companyTypes') {
    $sql = "SELECT ct_id, ct_value FROM company_type_master WHERE status = 'active' ORDER BY ct_id";
    $result = $conn->query($sql);
    $list = [];
    while ($row = $result->fetch_assoc()) {
        $list[] = [
            "id" => $row['ct_id'],
            "text" => $row['ct_value']
        ];
    }
    echo json_encode(["list" => $list]);
}

// Industry Types dropdown
if ($_REQUEST['val'] == 'industryTypes') {
    $sql = "SELECT it_id, it_value FROM industry_type_master WHERE status = 'active' ORDER BY it_id";
    $result = $conn->query($sql);
    $list = [];
    while ($row = $result->fetch_assoc()) {
        $list[] = [
            "id" => $row['it_id'],
            "text" => $row['it_value']
        ];
    }
    echo json_encode(["list" => $list]);
}

// Job Types list (for checkboxes)
if ($_REQUEST['val'] == 'jobTypes') {
    $sql = "SELECT jt_id, jt_value FROM job_type_master WHERE status = 'active' ORDER BY jt_id";
    $result = $conn->query($sql);
    $list = [];
    while ($row = $result->fetch_assoc()) {
        $list[] = [
            "id" => $row['jt_id'],
            "text" => $row['jt_value']
        ];
    }

    // Also get selected job types for this user
    $selected = [];
    $stmt = $conn->prepare("SELECT jt_id FROM employer_job_types WHERE user_id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($r = $res->fetch_assoc()) {
        $selected[] = $r['jt_id'];
    }

    echo json_encode(["list" => $list, "selected" => $selected]);
}

// All employer data
if ($_REQUEST['val'] == 'allData') {
    $sql = "SELECT u.email, u.email_verified, u.phone_no, u.phone_no_verified,
                   ed.*
            FROM users u
            LEFT JOIN employer_details_master ed ON u.user_id = ed.user_id
            WHERE u.user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        // Also get selected job types
        $selected_jt = [];
        $jt_stmt = $conn->prepare("SELECT jt_id FROM employer_job_types WHERE user_id = ?");
        $jt_stmt->bind_param("i", $user_id);
        $jt_stmt->execute();
        $jt_res = $jt_stmt->get_result();
        while ($jt_row = $jt_res->fetch_assoc()) {
            $selected_jt[] = $jt_row['jt_id'];
        }
        $row['selected_job_types'] = $selected_jt;

        echo json_encode([
            "status" => 1,
            "data" => $row
        ]);
    } else {
        echo json_encode([
            "status" => 0,
            "message" => "Employer profile not found"
        ]);
    }
}
