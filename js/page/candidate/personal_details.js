$(document).ready(function () {

    let dropdownPromises = [];
    $('.dropdown[data-source="ajax"]').each(function () {
         dropdownPromises.push(
            loadAjaxDropdown($(this)) // this function defined in common_function.js
        );
    });

    Promise.all(dropdownPromises).then(function () {
        fetchCandidateData();
    });

    

    /* Load profile data */
 

    /*  Photo preview BEFORE upload */
    $("#can_photo").on("change", function () {
        let file = this.files[0];
        if (!file) return;

        // ---------- 1. Check File Size ----------
        let maxSize = 2 * 1024 * 1024; // 2MB
        if (file.size > maxSize) {
            $("#can_photoErr").text("File too large! Max size is 2MB.")
            $(this).val(""); // reset input
            return;
        }

          // ---------- 2. Check Dimensions ----------  It may require later
        /* let img = new Image();
        img.src = URL.createObjectURL(file);

        img.onload = function () {
            if (img.width < 270 || img.height < 210) {
                $("#can_photoErr").text("Image too small! Minimum 270 x 210 pixels required.")
                $("#can_photo").val(""); // reset input
            } 
            if(img.width > 320 || img.height > 320) {
                $("#can_photoErr").text("Image is bigger than 320 x 320  pixels.")
                $("#can_photo").val(""); // reset input
            }
            else {
                console.log("Valid image!");
            }
        }; */

        let reader = new FileReader();
        reader.onload = function (e) {
            $("#photoPreview").attr("src", e.target.result).show();
        };
        reader.readAsDataURL(file);
        $("#photo_removed").val(0);    // mark for photo upload
    });

    

    // Run when selection of work status changes
    $("input[name='can_work_status']").change(toggleExperienceFields);

    // Run on page load
    toggleExperienceFields();

    // Remove photo while clicking on X icon
    $(".upload-img-bar i").on("click", function () {
        $("#photoPreview").attr("src", "http://placehold.it/140x140");
        $("#can_photo").val(""); // clear file input
        $("#photo_removed").val(1);    // mark for deletion
    });

    $("#can_curr_salary").on("input", function () {
        this.value = this.value.replace(/\D/g, ''); // removes everything except digits
    });

    $("#can_curr_salary").on("keypress", function (e) {
        if (e.which < 48 || e.which > 57) {
            e.preventDefault();
        }
    });

    /* 🔹 Update profile */
    $("#candidate_profile").on("submit", function (e) {
        e.preventDefault();

        let valid = true;
        var can_name = $("#can_name").val().trim();
        let namePattern = /^[A-Za-z]+(?: [A-Za-z]+)*$/;
        var can_gender = $("input[name='can_gender']:checked").val()
        var can_dob = $("#can_dob").val();
        var can_work_status = $("input[name='can_work_status']:checked").val();
        var can_exp_year = $("#can_exp_year").val();
        var can_exp_month = $("#can_exp_month").val();
        var can_exp_year = $("#can_exp_year").val();
        var can_curr_salary = $("#can_curr_salary").val().trim();
        var can_np_id = $("#can_np_id").val();
        var phone_no = $("#phone_no").val().trim();
        var can_city = $("#can_city").val().trim();
        var can_area = $("#can_area").val().trim();
        var onlyAlphaPattern = /^[A-Za-z ]{2,}$/;

       $("span.error-msg").text("");

         if(can_name === "") {
            $("#can_nameErr").text("Name is required");
            $("#can_name").focus();
            valid = false;
        } 
        
        if (!namePattern.test(can_name) && can_name != "") {
            $("#can_nameErr").text("Only letters and spaces allowed (min 2 characters)");
            $("#can_name").focus();
            valid = false;
        }
        
        if (!can_gender) {
            $("#can_genderErr").text("Gender is required");
            $("#can_gender").focus();
            valid = false;
        }
       
        if(can_dob === "") {
            $("#can_dobErr").text("Date of birth is required");
            $("#can_dob").focus();
            valid = false;
        }
        
        if(!can_work_status) {
            $("#can_work_statusErr").text('Work status is required');
            $("#can_work_status").focus();
            valid = false;
        }
        
        if((can_work_status == "experienced") && (can_exp_year == '0' && can_exp_month == '0')) {
            $("#can_exp_yearErr").text('Total work experience in years / months is required');
            $("#can_exp_year").focus();
            valid = false;
        }
       
       if ((can_work_status == "experienced") && can_curr_salary === "") {
            $("#can_curr_salaryErr").text("Salary is required");
            $("#can_curr_salary").focus();
            valid = false;
        } 
        
        if ((can_work_status == "experienced") && can_curr_salary !== "" &&  (!/^\d+$/.test(can_curr_salary))) {
            $("#can_curr_salaryErr").text("Salary should be in numbers only");
            $("#can_curr_salary").focus();
            valid = false;
        } 
      
        if((can_work_status === "experienced") && (can_np_id === "")) {
            $("#can_np_idErr").text('Notice period is required');
            $("#can_np_id").focus();
            valid = false;
        }
       
        if(phone_no === "")
        {
            $("#phone_noErr").text('Phone number is required');
            $("#phone_no").focus();
            valid = false;
        }
        
        if (!onlyAlphaPattern.test(can_city) && can_city != "") {
            $("#can_cityErr").text("City name should contain only letters");
            $("#can_city").focus();
            valid = false;
        } 
        
        if (!onlyAlphaPattern.test(can_area) && can_area != "") {
            $("#can_areaErr").text("Area name should contain only letters");
            $("#can_area").focus();
            valid = false;
        }     
        if(!valid) 
            return
        
        let formData = new FormData(this);

        $.ajax({
            url: "../../ajax/candidate/personal_details_update_ajax.php",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (res) {
               
                $("span.error-msg").text("");
                if (res.status === "success") {
                    //alert("Profile updated successfully");
                    // Page up (scroll to top)
                    $("html, body").animate({ scrollTop: 0 }, 600);
                    $("#toastSuccess").fadeIn().delay(5000).fadeOut();
                } else if(res.errors){
                    $.each(res.errors, function(field, msg){
                    $("#" + field + "Err").text(msg);
                    });
                }
            }
        });
    });
});

function fetchCandidateData() {
       $.ajax({
        url: "../../ajax/candidate/personal_details_get_ajax.php?val=allData",
        type: "GET",
        dataType: "json",
        success: function (res) {
            if (handleSecurityErrors(res)) return;
            if (res.status === 1) {
                $("#can_name").val(res.data.can_name);
               
                if (res.data.can_photo !== "" && res.data.can_photo !== null) {
                     $("#photoPreview")
                        .attr("src", "../../uploads/candidate/profile_photos/" + res.data.can_photo + "?t=" + Date.now())
                        .show();
                } else {
                    $("#photoPreview").attr("src", "../../uploads/default_user.jpg");
                }
                
                if (res.data.can_gender) {
                    $('input[name="can_gender"][value="'+res.data.can_gender+'"]').prop("checked", true);
                }
                $("#can_dob").val(res.data.can_dob);
                if (res.data.can_work_status) {
                    $('input[name="can_work_status"][value="'+res.data.can_work_status+'"]').prop("checked", true);
                }
                setCustomDropdownValue("can_exp_year", res.data.can_exp_year);
                setCustomDropdownValue("can_exp_month", res.data.can_exp_month);
                $("#can_curr_salary").val(formatSalary(res.data.can_curr_salary));
                setCustomDropdownValue("can_np_id", res.data.can_np_id);           
                $("#email").val(res.data.email);
                $("#email_verified").val(res.data.email_verified);
                // Phone and Email verification status
                showPhoneEmailStatus();
                $("#phone_no").val(res.data.phone_no);
                // $("#phone_no_verified").val(res.data.phone_no_verified);
                $("#can_city").val(res.data.can_city);
                $("#can_area").val(res.data.can_area);
                $("#can_facebook").val(res.data.can_facebook);
                $("#can_twitter").val(res.data.can_twitter);
                $("#can_linkedin").val(res.data.can_linkedin);

            }
        }
    });
}

function toggleExperienceFields() {
    let status = $("input[name='can_work_status']:checked").val();

    if (status === "fresher") {

        // Disable hidden inputs (actual values)
        $("#can_exp_year, #can_exp_month, #can_curr_salary, #can_np_id")
            .prop("disabled", true);

        // Clear values
        $("#can_exp_year").val("0");
        $("#can_exp_month").val("0");
        $("#can_curr_salary").val("");
        $("#can_np_id").val("");

        // Clear error messages if any
        $("#can_exp_yearErr").text("");
        $("#can_curr_salaryErr").text("");
        $("#can_np_idErr").text("");

        // Reset visible dropdown text
        $("div[data-name='can_exp_year'] .dropdown-selected").text("Year");
        $("div[data-name='can_exp_month'] .dropdown-selected").text("Month");
        $("div[data-name='can_np_id'] .dropdown-selected").text("Notice Period");

        // Optional visual effect
        $("div[data-name='can_exp_year'], div[data-name='can_exp_month'], div[data-name='can_np_id']")
            .addClass("disabled");
    } 
    
    else if (status === "experienced") {

        // Enable inputs
        $("#can_exp_year, #can_exp_month, #can_curr_salary, #can_np_id")
            .prop("disabled", false);

        // Remove disabled style
        $("div[data-name='can_exp_year'], div[data-name='can_exp_month'], div[data-name='can_np_id']")
            .removeClass("disabled");
    }
}

function showPhoneEmailStatus() {

    //let phone_no_verified = $("#phone_no_verified").val();
    let email_verified = $("#email_verified").val();

     /* if(phone_no_verified) {
        $("#phoneInfo")
            .text("This is verified phone number.")
            .removeClass("not-verified")
            .addClass("verified");
        $("#phoneCrossIcon").hide();
        $("#phoneTickIcon").show();
    }
    else {
         $("#phoneInfo")
            .text("Phone number is not verified yet")
            .removeClass("verified")
            .addClass("not-verified");
         $("#phoneTickIcon").hide();
         $("#phoneCrossIcon").show();
    } */

    if(email_verified === 'yes') {
        $("#emailInfo")
            .text("This is verified email address.")
            .removeClass("not-verified")
            .addClass("verified");
        $("#emailCrossIcon").hide();
        $("#emailTickIcon").show();
    }
    else {
        $("#emailInfo")
            .text("Email address is not verified yet")
            .removeClass("verified")
            .addClass("not-verified");
        $("#emailCrossIcon").show();
        $("#emailTickIcon").hide();
    }
}