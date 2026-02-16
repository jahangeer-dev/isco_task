
     
$(function () {

     const candidate = document.getElementById("candidateOption");
	const employer = document.getElementById("employerOption");
	const candidateFields = document.getElementById("candidateFields");
	const workstatusFields = document.getElementById("workstatusFields");
	const employerFields = document.getElementById("employerFields");
     candidate.addEventListener("change", toggleFields);
	employer.addEventListener("change", toggleFields);

     if (candidate && employer) {

        candidate.addEventListener("change", toggleFields);
        employer.addEventListener("change", toggleFields);
    }

     function toggleFields() {
		if (candidate.checked) {
			$("span.error-msg").text("");
			candidateFields.style.display = "block";
			workstatusFields.style.display = "block";
			employerFields.style.display = "none";
		} else {
			$("span.error-msg").text("");
			candidateFields.style.display = "none";
			workstatusFields.style.display = "none";
			employerFields.style.display = "block";

		}
	}
		$("#submitBtn").click(function(e){
			e.preventDefault();
			let user_type = $("input[name='userType']:checked").val();
			if(user_type == 'candidate') 
			{
				var can_name = $('#can_name').val().trim();
				var can_work_status = $("input[name='can_work_status']:checked").val();
				var emp_company_name = "";
				var emp_contact_name = "";
			}
			if(user_type == 'employer') 
			{
				var emp_company_name = $('#emp_company_name').val().trim();
				var emp_contact_name = $('#emp_contact_name').val().trim();
				var can_name = "";
				var can_work_status = "";
			}
			var email = $("#email").val().trim();
			var phone = $("#phone_no").val().trim();
			var password = $("#password").val().trim();
			var confirm_password = $("#confirm_password").val().trim();
			let emailPattern = /^[a-zA-Z0-9._+-]+@[a-z0-9.-]+\.[a-z]{2,}$/i;
			let valid = true;

			// Clear previous errors
			$("span.error-msg").text("");

			// Candidate validation
			if(user_type === "candidate"){
			if(can_name === ""){
					$("#can_nameErr").text("Full name is required");
					valid = false;
				}
			}

			// Employer validation
			if(user_type === "employer"){
				if(emp_company_name === ""){
					$("#emp_company_nameErr").text("Company name is required");
					valid = false;
				}
				if(emp_contact_name === ""){
					$("#emp_contact_nameErr").text("Contact name is required");
					valid = false;
				}
			}

			// Common validations
			if(email === ""){
				$("#emailErr").text("Email is required");
				valid = false;
			}
			if ((!emailPattern.test(email)) && (email !== "") ) {
				$("#emailErr").text("Invalid email format");
				valid = false;
			}
			if(phone === ""){
				$("#phone_noErr").text("Phone number is required");
				valid = false;
			}
			if(password === ""){
				$("#passErr").text("Password is required");
				valid = false;
			}
			if(confirm_password === ""){
				$("#confirm_passwordErr").text("Confirm password is required");
				valid = false;
			}
			if(password !== confirm_password){
				$("#confirm_passwordErr").text("Passwords do not match");
				valid = false;
			}
			if(!$("#t_c").is(":checked")) {
			$("#t_cErr").text("Accept our terms and condtion for successful regisration");
			valid = false;
			}
			if(!valid) return;
				
			$.ajax({
			
				url: "../ajax/register_ajax.php?val=check_user",   // PHP file
				type: "POST",
				data: $('#registerForm').serialize(), // This will send all the form data
				dataType: "json",
				success: function(response){
					console.log(response.status);
					if(response.status == "validation_err")
					{
						// Show each error
						$.each(response.errors, function(key, message){
							$('#' + key + 'Err').text(message);
							//console.log(key + " => " + message);
						});
						return;
					}
					if(response.status == "exist_user")
					{
						if(response.email_exists){
							$("#emailErr").text("Email already exists");
							valid = false;
						}
						if(response.phone_exists){
							$("#phone_noErr").text("Phone no already exists");
							valid = false;
						}
					}
					if(!response.status)
					{
						console.log(response.status);
						$("html, body").animate({ scrollTop: 0 }, "slow");
						$("#technicalErr").text("Due to techincal issue, your account has not registered. Please try sometime later.")
						return;
					}
					if(valid && response.status){
						window.location = "registration_success.php" // finally submit form
					}
				},
				error: function(xhr, status, error){
					console.log("AJAX error:", status, error);
				}
			});
    		});
	});

    