$(document).ready(function () {

    // Load AJAX dropdowns, then fetch employer data
    let dropdownPromises = [];
    $('.dropdown[data-source="ajax"]').each(function () {
        dropdownPromises.push(loadAjaxDropdown($(this)));
    });

    // Load job type checkboxes
    let jobTypesPromise = loadJobTypeCheckboxes();

    Promise.all([...dropdownPromises, jobTypesPromise]).then(function () {
        fetchEmployerData();
    });

    /* ===== Logo preview BEFORE upload ===== */
    $("#company_logo").on("change", function () {
        let file = this.files[0];
        if (!file) return;

        let maxSize = 2 * 1024 * 1024; // 2MB
        if (file.size > maxSize) {
            $("#company_logoErr").text("File too large! Max size is 2MB.");
            $(this).val("");
            return;
        }

        let reader = new FileReader();
        reader.onload = function (e) {
            $("#logoPreview").attr("src", e.target.result).show();
        };
        reader.readAsDataURL(file);
        $("#logo_removed").val(0);  // mark for logo upload
    });

    /* ===== Remove logo ===== */
    $(".upload-img-bar i").on("click", function () {
        $("#logoPreview").attr("src", "http://placehold.it/140x140");
        $("#company_logo").val("");
        $("#logo_removed").val(1);  // mark for deletion
    });

    /* ===== Collapsible sections ===== */
    $(".section-header").on("click", function () {
        let target = "#" + $(this).data("target");
        $(target).slideToggle(250);
        $(this).toggleClass("collapsed");
    });

    /* ===== Mobile number: numbers only ===== */
    $("#mobile_no").on("input", function () {
        this.value = this.value.replace(/\D/g, '');
    });
    $("#mobile_no").on("keypress", function (e) {
        if (e.which < 48 || e.which > 57) e.preventDefault();
    });

    /* ===== Year of establishment: 4-digit year ===== */
    $("#year_of_establishment").on("input", function () {
        this.value = this.value.replace(/\D/g, '');
    });

    /* ===== PIN code: numbers only ===== */
    $("#pincode").on("input", function () {
        this.value = this.value.replace(/\D/g, '');
    });

    /* ===== PAN: uppercase ===== */
    $("#pan_card").on("input", function () {
        this.value = this.value.toUpperCase();
    });

    /* ===== Submit employer profile ===== */
    $("#employer_profile").on("submit", function (e) {
        e.preventDefault();

        let valid = true;
        let company_name = $("#company_name").val().trim();
        let company_type_id = $("#company_type_id").val();
        let industry_type_id = $("#industry_type_id").val();
        let contact_person_name = $("#contact_person_name").val().trim();
        let mobile_no = $("#mobile_no").val().trim();
        let official_email = $("#official_email").val().trim();
        let pincode = $("#pincode").val().trim();
        let pan_card = $("#pan_card").val().trim();
        let year_est = $("#year_of_establishment").val().trim();

        // Clear all errors
        $("span.error-msg").text("");

        // Company name
        if (company_name === "") {
            $("#company_nameErr").text("Company name is required");
            $("#company_name").focus();
            valid = false;
        }

        // Company type
        if (!company_type_id) {
            $("#company_type_idErr").text("Company type is required");
            valid = false;
        }

        // Industry type
        if (!industry_type_id) {
            $("#industry_type_idErr").text("Industry type is required");
            valid = false;
        }

        // Contact person
        if (contact_person_name === "") {
            $("#contact_person_nameErr").text("Contact person name is required");
            $("#contact_person_name").focus();
            valid = false;
        }

        // Mobile
        if (mobile_no === "") {
            $("#mobile_noErr").text("Mobile number is required");
            $("#mobile_no").focus();
            valid = false;
        } else if (!/^[0-9]{10}$/.test(mobile_no)) {
            $("#mobile_noErr").text("Enter a valid 10-digit mobile number");
            $("#mobile_no").focus();
            valid = false;
        }

        // Official email
        if (official_email === "") {
            $("#official_emailErr").text("Official email is required");
            $("#official_email").focus();
            valid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(official_email)) {
            $("#official_emailErr").text("Enter a valid email address");
            $("#official_email").focus();
            valid = false;
        }

        // PIN code (optional but must be valid)
        if (pincode !== "" && !/^[0-9]{6}$/.test(pincode)) {
            $("#pincodeErr").text("Enter a valid 6-digit PIN code");
            $("#pincode").focus();
            valid = false;
        }

        // PAN card (optional but must be valid)
        if (pan_card !== "" && !/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/.test(pan_card)) {
            $("#pan_cardErr").text("Enter a valid PAN (e.g., ABCDE1234F)");
            $("#pan_card").focus();
            valid = false;
        }

        // Year of establishment (optional, validate range)
        if (year_est !== "" && (!/^[0-9]{4}$/.test(year_est) || parseInt(year_est) < 1800 || parseInt(year_est) > new Date().getFullYear())) {
            $("#year_of_establishmentErr").text("Enter a valid year");
            $("#year_of_establishment").focus();
            valid = false;
        }

        if (!valid) return;

        // Disable button to prevent double-click
        let $btn = $("#submitBtn");
        $btn.prop("disabled", true).text("Updating...");

        let formData = new FormData(this);

        // Append job type checkboxes
        $("input[name='job_types[]']:checked").each(function () {
            formData.append("job_types[]", $(this).val());
        });

        $.ajax({
            url: "../../ajax/employer/employer_details_update_ajax.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (res) {
                $("span.error-msg").text("");
                if (res.status === "success") {
                    $("html, body").animate({ scrollTop: 0 }, 600);
                    $("#toastSuccess").fadeIn().delay(5000).fadeOut();
                } else if (res.errors) {
                    if (typeof res.errors === 'object') {
                        $.each(res.errors, function (field, msg) {
                            $("#" + field + "Err").text(msg);
                        });
                    }
                }
            },
            complete: function () {
                // Re-enable button after AJAX finishes (success or error)
                $btn.prop("disabled", false).text("Update");
            }
        });
    });
});


/* ===== Fetch & populate employer data ===== */
function fetchEmployerData() {
    $.ajax({
        url: "../../ajax/employer/employer_details_get_ajax.php?val=allData",
        type: "GET",
        dataType: "json",
        success: function (res) {
            if (handleSecurityErrors(res)) return;
            if (res.status === 1 && res.data) {
                let d = res.data;

                // Section 1: Basic Company Info
                $("#company_name").val(d.company_name);
                $("#trade_name").val(d.trade_name);
                setCustomDropdownValue("company_type_id", d.company_type_id);
                setCustomDropdownValue("industry_type_id", d.industry_type_id);
                $("#company_description").val(d.company_description);
                $("#year_of_establishment").val(d.year_of_establishment);
                $("#company_size").val(d.company_size);
                $("#company_website").val(d.company_website);

                // Logo
                if (d.company_logo && d.company_logo !== "") {
                    $("#logoPreview")
                        .attr("src", "../../uploads/employer/logos/" + d.company_logo + "?t=" + Date.now())
                        .show();
                } else {
                    $("#logoPreview").attr("src", "../../uploads/default_user.jpg");
                }

                // Section 2: Address
                $("#addr_line1").val(d.addr_line1);
                $("#addr_line2").val(d.addr_line2);
                $("#city").val(d.city);
                $("#state").val(d.state);
                $("#pincode").val(d.pincode);
                $("#country").val(d.country);
                if (d.gst_registered_address) {
                    $('input[name="gst_registered_address"][value="' + d.gst_registered_address + '"]').prop("checked", true);
                }

                // Section 3: Contact Person
                $("#contact_person_name").val(d.contact_person_name);
                $("#designation").val(d.designation);
                $("#mobile_no").val(d.mobile_no);
                $("#official_email").val(d.official_email);
                $("#alternate_contact_no").val(d.alternate_contact_no);
                $("#linkedin_profile").val(d.linkedin_profile);

                // Email (login)
                $("#email").val(d.email);
                $("#email_verified").val(d.email_verified);
                showEmailStatus();

                // Section 4: Legal Documents
                $("#pan_card").val(d.pan_card);
                $("#gst_certificate").val(d.gst_certificate);
                $("#incorporation_cert").val(d.incorporation_cert);
                $("#shop_establishment_cert").val(d.shop_establishment_cert);
                $("#msme_certificate").val(d.msme_certificate);
                $("#cin_number").val(d.cin_number);
                $("#llpin").val(d.llpin);
                $("#tan_number").val(d.tan_number);
                $("#company_reg_number").val(d.company_reg_number);

                // Section 6: Job Preferences
                $("#hiring_locations").val(d.hiring_locations);
                if (d.remote_option) {
                    $('input[name="remote_option"][value="' + d.remote_option + '"]').prop("checked", true);
                }
                if (d.salary_disclosure) {
                    $('input[name="salary_disclosure"][value="' + d.salary_disclosure + '"]').prop("checked", true);
                }
                if (d.profile_visibility) {
                    $('input[name="profile_visibility"][value="' + d.profile_visibility + '"]').prop("checked", true);
                }

                // Job type checkboxes
                if (d.selected_job_types && d.selected_job_types.length > 0) {
                    d.selected_job_types.forEach(function (jt_id) {
                        $('input[name="job_types[]"][value="' + jt_id + '"]').prop("checked", true);
                    });
                }
            }
        }
    });
}


/* ===== Load job type checkboxes ===== */
function loadJobTypeCheckboxes() {
    return $.ajax({
        url: "../../ajax/employer/employer_details_get_ajax.php",
        type: "POST",
        data: { val: "jobTypes", csrf_token: CSRF_TOKEN },
        dataType: "json",
        success: function (res) {
            let html = "";
            if (res.list) {
                $.each(res.list, function (i, item) {
                    html += '<label style="margin-right:15px;cursor:pointer;">' +
                        '<input type="checkbox" name="job_types[]" value="' + item.id + '">&nbsp;' +
                        item.text +
                        '</label>';
                });
            }
            $("#job_types_container").html(html);
        }
    });
}


/* ===== Show email verification status ===== */
function showEmailStatus() {
    let email_verified = $("#email_verified").val();

    if (email_verified === 'yes') {
        $("#emailInfo")
            .text("This is a verified email address.")
            .removeClass("not-verified")
            .addClass("verified");
        $("#emailCrossIcon").hide();
        $("#emailTickIcon").show();
    } else {
        $("#emailInfo")
            .text("Email address is not verified yet")
            .removeClass("verified")
            .addClass("not-verified");
        $("#emailCrossIcon").show();
        $("#emailTickIcon").hide();
    }
}
