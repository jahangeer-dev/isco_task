<?php
require_once "../../config/config.php";
require_once BASE_PATH . "config/security.php";

requireLoginPage();
generateCSRF();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="<?php echo $_SESSION['csrf_token']; ?>">

    <title>Employer Profile - JobPortal</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>assets/css/bootstrap-grid.css" />
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/icons.css">
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/animate.min.css">
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>assets/css/style.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>assets/css/style-own.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>assets/css/responsive.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>assets/css/chosen.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>assets/css/colors/colors.css" />
    <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>assets/css/bootstrap.css" />

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <style>
        .section-header {
            cursor: pointer;
            padding: 12px 15px;
            background: #f0f4ff;
            border-radius: 6px;
            margin-bottom: 15px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background 0.2s;
        }

        .section-header:hover {
            background: #e0e8ff;
        }

        .section-header h3 {
            margin: 0;
            font-size: 16px;
            color: #293691;
        }

        .section-header i {
            transition: transform 0.3s;
            color: #293691;
        }

        .section-header.collapsed i {
            transform: rotate(-90deg);
        }

        .section-body {
            padding: 0 5px 20px 5px;
        }

        .form-section {
            margin-bottom: 10px;
            border-bottom: 1px solid #eee;
            padding-bottom: 10px;
        }

        .form-section:last-child {
            border-bottom: none;
        }
    </style>

</head>

<body>

    <?php require_once BASE_PATH . 'pages/header.php'; ?>
    <div class="theme-layout" id="scrollup">
        <section>
            <div class="block no-padding">
                <div class="container">
                    <div class="row no-gape">
                        <aside class="col-lg-3 column border-right">
                            <?php require_once "leftcontent.php" ?>
                        </aside>
                        <div class="col-lg-9 column">
                            <div class="padding-left">
                                <form name="employer_profile" id="employer_profile" action=""
                                    enctype="multipart/form-data">
                                    <input type="hidden" name="csrf_token" id="csrf_token"
                                        value="<?php echo $_SESSION['csrf_token']; ?>">

                                    <!-- ==================== SECTION 1: Basic Company Information ==================== -->
                                    <div class="form-section">
                                        <div class="section-header" data-target="section1">
                                            <h3><i class="fa-solid fa-building"></i>&nbsp; Basic Company Information
                                            </h3>
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </div>
                                        <div class="section-body" id="section1">
                                            <div class="profile-title">
                                                <div class="upload-img-bar">
                                                    <span><img id="logoPreview" src="http://placehold.it/140x140"
                                                            alt="" /><i>x</i></span>
                                                    <div class="upload-info">
                                                        <input type="file" id="company_logo" name="company_logo"
                                                            class='hidden-file' accept="image/*" hidden>
                                                        <label for="company_logo" class="btn btn-custom">Upload
                                                            Logo</label>
                                                        <span>Max file size is 2MB. Accepted: .jpg & .png</span>
                                                        <span class="error-msg" id="company_logoErr"></span>
                                                        <input type="hidden" name="logo_removed" id="logo_removed"
                                                            value="0">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="profile-form-edit">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-field">
                                                            <label class="form-label-small required"><span>Company Name
                                                                    (as per registration)</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="company_name" id="company_name">
                                                                <span class="text-danger error-msg"
                                                                    id="company_nameErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Trade Name (if
                                                                    different)</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="trade_name" id="trade_name">
                                                                <span class="text-danger error-msg"
                                                                    id="trade_nameErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label class="form-label-small required"><span>Company
                                                                Type</span></label>
                                                        <div class="input-wrapper">
                                                            <div class="form-field">
                                                                <div class="dropdown" data-name="company_type_id"
                                                                    data-source="ajax"
                                                                    data-url="../../ajax/employer/employer_details_get_ajax.php"
                                                                    data-urlparam="companyTypes"
                                                                    data-placeholder="Select Company Type">
                                                                    <div class="dropdown-selected">Select Company Type
                                                                    </div>
                                                                    <div class="dropdown-list">
                                                                        <!-- AJAX loaded -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <input type="hidden" name="company_type_id"
                                                                id="company_type_id">
                                                            <span class="text-danger error-msg"
                                                                id="company_type_idErr"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label class="form-label-small required"><span>Industry
                                                                Type</span></label>
                                                        <div class="input-wrapper">
                                                            <div class="form-field">
                                                                <div class="dropdown" data-name="industry_type_id"
                                                                    data-source="ajax"
                                                                    data-url="../../ajax/employer/employer_details_get_ajax.php"
                                                                    data-urlparam="industryTypes"
                                                                    data-placeholder="Select Industry Type">
                                                                    <div class="dropdown-selected">Select Industry Type
                                                                    </div>
                                                                    <div class="dropdown-list">
                                                                        <!-- AJAX loaded -->
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <input type="hidden" name="industry_type_id"
                                                                id="industry_type_id">
                                                            <span class="text-danger error-msg"
                                                                id="industry_type_idErr"></span>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-12">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Company
                                                                    Description</span></label>
                                                            <div class="input-wrapper">
                                                                <textarea class="form-control"
                                                                    name="company_description" id="company_description"
                                                                    rows="3"
                                                                    placeholder="Brief description of your company..."></textarea>
                                                                <span class="text-danger error-msg"
                                                                    id="company_descriptionErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Year of
                                                                    Establishment</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="year_of_establishment"
                                                                    id="year_of_establishment" placeholder="e.g. 2015"
                                                                    maxlength="4">
                                                                <span class="text-danger error-msg"
                                                                    id="year_of_establishmentErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Company Size
                                                                    (Employees)</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="company_size" id="company_size"
                                                                    placeholder="e.g. 50-100">
                                                                <span class="text-danger error-msg"
                                                                    id="company_sizeErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Company
                                                                    Website</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="company_website" id="company_website"
                                                                    placeholder="https://www.example.com">
                                                                <span class="text-danger error-msg"
                                                                    id="company_websiteErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ==================== SECTION 2: Registered Office Address ==================== -->
                                    <div class="form-section">
                                        <div class="section-header" data-target="section2">
                                            <h3><i class="fa-solid fa-location-dot"></i>&nbsp; Registered Office Address
                                            </h3>
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </div>
                                        <div class="section-body" id="section2">
                                            <div class="profile-form-edit">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Address Line
                                                                    1</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="addr_line1" id="addr_line1">
                                                                <span class="text-danger error-msg"
                                                                    id="addr_line1Err"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Address Line
                                                                    2</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="addr_line2" id="addr_line2">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>City</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control" name="city"
                                                                    id="city">
                                                                <span class="text-danger error-msg" id="cityErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>State</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control" name="state"
                                                                    id="state">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>PIN
                                                                    Code</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control" name="pincode"
                                                                    id="pincode" maxlength="6">
                                                                <span class="text-danger error-msg"
                                                                    id="pincodeErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Country</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control" name="country"
                                                                    id="country" value="India">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label class="form-label-small"><span>GST Registered
                                                                Address?</span></label>
                                                        <div class="input-wrapper">
                                                            <span class="radio-inline">
                                                                <input type="radio" name="gst_registered_address"
                                                                    id="gst_yes" value="yes"><label
                                                                    for="gst_yes">Yes</label>
                                                                <input type="radio" name="gst_registered_address"
                                                                    id="gst_no" value="no" checked><label
                                                                    for="gst_no">No</label>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ==================== SECTION 3: Contact Person Details ==================== -->
                                    <div class="form-section">
                                        <div class="section-header" data-target="section3">
                                            <h3><i class="fa-solid fa-user-tie"></i>&nbsp; Contact Person Details</h3>
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </div>
                                        <div class="section-body" id="section3">
                                            <div class="profile-form-edit">
                                                <div class="row">
                                                    <div class="col-lg-6">
                                                        <div class="form-field">
                                                            <label class="form-label-small required"><span>Name of
                                                                    Authorized Person</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="contact_person_name" id="contact_person_name">
                                                                <span class="text-danger error-msg"
                                                                    id="contact_person_nameErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-field">
                                                            <label
                                                                class="form-label-small"><span>Designation</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="designation" id="designation">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small required"><span>Mobile
                                                                    Number</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control" name="mobile_no"
                                                                    id="mobile_no" maxlength="10"
                                                                    placeholder="10-digit number">
                                                                <span class="text-danger error-msg"
                                                                    id="mobile_noErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small required"><span>Official
                                                                    Email ID</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="email" class="form-control"
                                                                    name="official_email" id="official_email">
                                                                <span class="text-danger error-msg"
                                                                    id="official_emailErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Alternate Contact
                                                                    Number</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="alternate_contact_no"
                                                                    id="alternate_contact_no">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>LinkedIn Profile
                                                                    (Optional)</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="linkedin_profile" id="linkedin_profile"
                                                                    placeholder="https://linkedin.com/in/yourprofile">
                                                                <span class="text-danger error-msg"
                                                                    id="linkedin_profileErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="input-wrapper">
                                                            <label class="form-label-small label-icon">
                                                                <span>Email (Login)</span><a href="settings.php"><i
                                                                        class="fa-solid fa-pen edit-icon"></i></a>
                                                            </label>
                                                            <div class="form-field message-field">
                                                                <input type="text" name="email" id="email"
                                                                    class="form-control" placeholder="account@gmail.com"
                                                                    disabled>
                                                                <small id="emailInfo" class="info">Email address
                                                                    verified</small>
                                                                <i class="fa-solid fa-circle-check"
                                                                    id="emailTickIcon"></i>
                                                                <i class="fa-solid fa-circle-xmark"
                                                                    id="emailCrossIcon"></i>
                                                            </div>
                                                            <input type="hidden" name="email_verified"
                                                                id="email_verified">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ==================== SECTION 4: Legal & Compliance Documents ==================== -->
                                    <div class="form-section">
                                        <div class="section-header" data-target="section4">
                                            <h3><i class="fa-solid fa-file-shield"></i>&nbsp; Legal & Compliance
                                                Documents</h3>
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </div>
                                        <div class="section-body" id="section4">
                                            <div class="profile-form-edit">
                                                <div class="row">
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>PAN Card
                                                                    (Company/Proprietor)</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control" name="pan_card"
                                                                    id="pan_card" placeholder="ABCDE1234F"
                                                                    maxlength="10" style="text-transform: uppercase;">
                                                                <span class="text-danger error-msg"
                                                                    id="pan_cardErr"></span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>GST
                                                                    Certificate</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="gst_certificate" id="gst_certificate"
                                                                    placeholder="GST Number">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Certificate of
                                                                    Incorporation</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="incorporation_cert" id="incorporation_cert">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Shop & Establishment
                                                                    Cert</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="shop_establishment_cert"
                                                                    id="shop_establishment_cert">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>MSME
                                                                    Certificate</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="msme_certificate" id="msme_certificate">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>CIN
                                                                    Number</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="cin_number" id="cin_number">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>LLPIN (for
                                                                    LLP)</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control" name="llpin"
                                                                    id="llpin">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>TAN
                                                                    Number</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="tan_number" id="tan_number">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Company Registration
                                                                    Number</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="company_reg_number" id="company_reg_number">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ==================== SECTION 6: Job Posting Preferences ==================== -->
                                    <div class="form-section">
                                        <div class="section-header" data-target="section5">
                                            <h3><i class="fa-solid fa-briefcase"></i>&nbsp; Job Posting Preferences</h3>
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </div>
                                        <div class="section-body" id="section5">
                                            <div class="profile-form-edit">
                                                <div class="row">
                                                    <div class="col-lg-12">
                                                        <label class="form-label-small"><span>Type of Jobs
                                                                Posted</span></label>
                                                        <div class="input-wrapper">
                                                            <div id="job_types_container" class="radio-inline">
                                                                <!-- Loaded via AJAX -->
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <div class="form-field">
                                                            <label class="form-label-small"><span>Hiring
                                                                    Locations</span></label>
                                                            <div class="input-wrapper">
                                                                <input type="text" class="form-control"
                                                                    name="hiring_locations" id="hiring_locations"
                                                                    placeholder="e.g. Chennai, Bangalore, Mumbai">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label class="form-label-small"><span>Remote
                                                                Option</span></label>
                                                        <div class="input-wrapper">
                                                            <span class="radio-inline">
                                                                <input type="radio" name="remote_option" id="remote_yes"
                                                                    value="yes"><label for="remote_yes">Yes</label>
                                                                <input type="radio" name="remote_option" id="remote_no"
                                                                    value="no" checked><label for="remote_no">No</label>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label class="form-label-small"><span>Salary
                                                                Disclosure</span></label>
                                                        <div class="input-wrapper">
                                                            <span class="radio-inline">
                                                                <input type="radio" name="salary_disclosure"
                                                                    id="salary_yes" value="yes" checked><label
                                                                    for="salary_yes">Yes</label>
                                                                <input type="radio" name="salary_disclosure"
                                                                    id="salary_no" value="no"><label
                                                                    for="salary_no">No</label>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6">
                                                        <label class="form-label-small"><span>Company Profile
                                                                Visibility</span></label>
                                                        <div class="input-wrapper">
                                                            <span class="radio-inline">
                                                                <input type="radio" name="profile_visibility"
                                                                    id="vis_public" value="public" checked><label
                                                                    for="vis_public">Public</label>
                                                                <input type="radio" name="profile_visibility"
                                                                    id="vis_private" value="private"><label
                                                                    for="vis_private">Private</label>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div>
                                        <button type="submit" id="submitBtn" class="btn btn-custom mb-2"> Update
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Finally bootstrap bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo BASE_URL; ?>js/page/common_function.js"></script>
    <script src="<?php echo BASE_URL; ?>js/page/employer/employer_details.js"></script>

    <?php require_once BASE_PATH . 'pages/footer.php'; ?>
    <!-- SUCCESS TOAST -->
    <div id="toastSuccess" class="toast">
        <i class="fa-solid fa-circle-check"></i> Company profile updated successfully
    </div>
</body>

</html>