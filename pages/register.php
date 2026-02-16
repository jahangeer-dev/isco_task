<?php
require_once "../config/config.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register - JobPortal</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="../assets/css/icons.css">
  <link href="../assets/css/style.css" rel="stylesheet" type="text/css">
  <link href="../assets/css/style-own.css" rel="stylesheet" type="text/css">
  <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>assets/css/responsive.css" />
  
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
  <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

</head>

<body>

<?php include 'header.php'; ?>
<div class="theme-layout">
    <section>
        <div class="block no-padding">
				<div class="container py-4">
					<div class="row justify-content-center">
						<div class="col-md-3">
							<div class="info-box">
								<h5 class="info-title">Why Register?</h5>
								<ul class="info-list">
									<li>
										<svg class="icon-check"><use href="#icon-check"></use></svg>
										Find jobs faster
									</li>
									<li>
									<svg class="icon-check">
										<use href="#icon-check"></use>
									</svg>
									Apply with one click
									</li>
									<li>
									<svg class="icon-check">
										<use href="#icon-check"></use>
									</svg>
									Get instant job alerts
									</li>
									<li>
									<svg class="icon-check">
										<use href="#icon-check"></use>
									</svg>
									Save favourite jobs
									</li>
									<li>
									<svg class="icon-check">
										<use href="#icon-check"></use>
									</svg>
									Track applications
									</li>
								</ul>
							</div>
						</div>
						<div class="col-md-5">
							<div class="content-card">
								<h4 class="fw-bold mb-3  heading">Create Account</h4>

								<span class="error-msg d-block" id="technicalErr"></span>

								<form name="registerForm" id="registerForm">
									<!-- Register As Row (Single Line) -->
									<div class="form-row">
									
										<label class="form-label-small">User Type</label>
										<div class="radio-inline">
											<input type="radio" name="userType" id="candidateOption" value="candidate" checked><label class="form-check-label">Candidate</label>
											<input type="radio" name="userType" id="employerOption" value="employer"><label class="form-check-label">Employer</label>
										</div>
									
									</div>

									<!-- Candidate Fields -->
									<div id="candidateFields">
										<div class="form-row">
											<label class="form-label-small required"><span>Full Name:</span></label>
											<div class="input-wrapper">
												<input type="text" class="form-control form-control-sm-custom" name="can_name" id="can_name">
												<span class="error-msg d-block" id="can_nameErr"></span>
											</div>
										</div>
									</div>
									<!-- Employer Fields -->
									<div id="employerFields" style="display:none;">
										<div class="form-row">
											<label class="form-label-small required"><span>Company Name:</span></label>
											<div class="input-wrapper">
												<input type="text" class="form-control form-control-sm-custom" name="emp_company_name" id="emp_company_name">
												<span class="text-danger error-msg" id="emp_company_nameErr"></span>
											</div>
										</div>
										<div class="form-row">
											<label class="form-label-small required"><span>Contact Name:</span></label>
											<div class="input-wrapper">
												<input type="text" class="form-control form-control-sm-custom" name="emp_contact_name" id="emp_contact_name">
												<span class="text-danger error-msg" id="emp_contact_nameErr"></span>
											</div>
										</div>
									</div>
									<!-- Common Fields -->
									<div class="form-row">
										<label class="form-label-small required"><span>Email Address:</span></label>
										<div class="input-wrapper">
											<input type="email" class="form-control form-control-sm-custom" name="email" id="email" autocomplete="off">
											<span class="text-danger error-msg" id="emailErr"></span>
										</div>
									</div>
									<div class="form-row">
										<label class="form-label-small required"><span>Phone Number:</span></label>
										<div class="input-wrapper">
											<input type="text" class="form-control form-control-sm-custom" name="phone_no" id="phone_no">
											<span class="text-danger error-msg" id="phone_noErr"></span>
										</div>
									</div>
									<div class="form-row" id="workstatusFields">
										<label class="form-label-small">Work Status:</label>
										<div class="radio-inline">
											<input type="radio" name="can_work_status" id="fresher" value="fresher" checked><label class="form-check-label">I'm a Fresher </label>
											<input type="radio" name="can_work_status" id="experienced" value="experienced"><label class="form-check-label">I'm Experienced </label>
										</div>
									</div>
									<div class="form-row">
										<label class="form-label-small required"><span>Password:</span></label>
										<div class="input-wrapper">
											<input type="password" class="form-control form-control-sm-custom" name="password" id="password" autocomplete="off">
											<span class="text-danger error-msg" id="passwordErr"></span>
										</div>
									</div>
									<div class="form-row">
										<label class="form-label-small required"><span>Confirm Password:</span></label>
										<div class="input-wrapper">
										<input type="password" class="form-control form-control-sm-custom" name="confirm_password" id="confirm_password">
										<span class="text-danger error-msg" id="confirm_passwordErr"></span>
										</div>
									</div>
									<div>
										<label class="check-wrap">
											<input type="checkbox" name="t_c" id="t_c" value='1' />
											<span>By registering you agree to our <a href='terms.php'>Terms & Conditions</a>
											and <a href='terms.php'>Privacy policy</a></span>
										</label>
										<span class="text-danger error-msg" id="t_cErr" style="margin-top: -10px"></span>
									</div>
									<div class="form-row">
										<button type='submit' id="submitBtn" class="btn btn-custom">Register</button>
									</div>
								</form>
								<div class="text-center mt-2" style="font-size: 13px"> Already have an account? <a href="login.php">Login</a> </div>
							</div>
						</div>
				</div>
			</div>
		</div>
    </section>
</div>    
  <?php include 'footer.php'; ?>

<script src="<?php echo BASE_URL; ?>js/page/register.js"></script>

</body>

</html>