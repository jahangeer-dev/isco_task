<?php
require_once "../config/security.php";

requireLoginPage();
generateCSRF();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="<?php echo $_SESSION['csrf_token']; ?>">

<title>Candidate Profile - JobPortal</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" type="text/css" href="../assets/bootstrap-grid.css" />
<link rel="stylesheet" href="../assets/css/icons.css">
<link rel="stylesheet" href="../assets/css/animate.min.css">
<link rel="stylesheet" type="text/css" href="../assets/css/style.css" />
<link rel="stylesheet" type="text/css" href="../assets/css/style-own.css" />
<link rel="stylesheet" type="text/css" href="../assets/css/responsive.css" />
<link rel="stylesheet" type="text/css" href="../assets/css/chosen.css" />
<link rel="stylesheet" type="text/css" href="../assets/css/colors/colors.css" />
<link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css" />

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<style>
	.ui-datepicker .ui-state-active {
  background: #293691 !important;
  color: #fff;
}
.ui-datepicker .ui-state-hover {
  background: #2c3e50 !important;
  color: #fff;
}
.ui-datepicker
{
	width: 13rem !important;
	font-size: 11px;
	font-family: Open Sans;
}
</style>
 
<script>
	$(document).ready( function() {
  $("#can_dob").datepicker({
    dateFormat: "dd-mm-yy",
    changeMonth: true,
    changeYear: true,
    yearRange: "1950:2025",
    onSelect: function (dateText) {
        $(this).val(dateText);
    }
  });
});
</script>

</head>

<body>


<?php include 'header.php'; ?>
<div class="theme-layout" id="scrollup">
	<section>
		<div class="block no-padding">
			<div class="container">
				 <div class="row no-gape">
				 	<aside class="col-lg-3 column border-right">
				 		<div class="widget">
				 			<div class="tree_widget-sec">
				 				<ul>
				 					<li><a href="candidates_profile.html" title=""><i class="la la-file-text"></i>Personal details</a></li>
									<li><a href="candidates_my_resume.html" title=""><i class="la la-briefcase"></i>My Profile</a></li>
									<li><a href="candidates_shortlist.html" title=""><i class="la la-money"></i>Shorlisted Job</a></li>
									<li><a href="candidates_applied_jobs.html" title=""><i class="la la-paper-plane"></i>Applied Job</a></li>
									<li><a href="candidates_job_alert.html" title=""><i class="la la-user"></i>Job Alerts</a></li>
									<li><a href="candidates_cv_cover_letter.html" title=""><i class="la la-file-text"></i>Cv & Cover Letter</a></li>
									<li><a href="candidates_change_password.html" title=""><i class="la la-flash"></i>Change Password</a></li>
									<li><a href="#" title=""><i class="la la-unlink"></i>Logout</a></li>
				 				</ul>
				 			</div>
				 		</div>
				 		<div class="widget">
				 			<div class="skill-perc">
				 				<h3>Skills Percentage </h3>
				 				<p>Put value for "Cover Image" field to increase your skill up to "15%"</p>
				 				<div class="skills-bar">
				 					<span>85%</span>
				 					<div 
				 						class="second circle" 
				 						data-size="155"
				 						data-thickness="60">
								    </div>
				 				</div>
				 			</div>
				 		</div>
				 	</aside>
				 	<div class="col-lg-9 column">
				 		<div class="padding-left">
							<form name="candidate_profile" id="candidate_profile" action="">
								<input type="hidden" name="csrf_token" id="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
								<div class="profile-title">
									<h3>Personal Details</h3>
									<div class="upload-img-bar">
										<span><img id="photoPreview" src="http://placehold.it/140x140" alt="" /><i>x</i></span>
										<div class="upload-info">
											<!-- <a href="#" title="">Browse</a> -->                                      
											<input type="file" id="can_photo" name="can_photo" class='hidden-file' accept="image/*" hidden>
											<label for="can_photo" class="btn btn-custom">Upload Photo</label>
											<span>Max file size is 1MB and suitable files are .jpg & .png</span>
											<span class="error-msg" id="can_photoErr"></span>
											<input type="hidden" name="photo_removed" id="photo_removed" value="0">
										</div>
										
									</div>
									
								</div>
								<div class="profile-form-edit">
									<div class="row">
										<div class="col-lg-6">
											<div class="form-field">
												<label class="form-label-small required"><span>Full Name</span></label>
												<div class="input-wrapper">
													<input type="text" class="form-control" name="can_name" id="can_name">
													<span class="text-danger error-msg" id="can_nameErr"></span>
												</div>	
											</div>										
										</div>
										<div class="col-lg-6">											
											<label class="form-label-small required"><span>Gender</span></label>
											<div class="input-wrapper">
												<span class="radio-inline">
													<input type="Radio" name="can_gender" id="Male" value="male"><label>Male</label>
													<input type="Radio" name="can_gender" id="Female" value="female"><label>Female</label>
													<input type="Radio" name="can_gender" id="Transgender" value="transgender"><label>Transgender</label>
												</span>
												<span class="text-danger error-msg" id="can_genderErr"></span>
											</div>											
										</div>
										<div class="col-lg-3">		
											<div class="form-field">
												<label class="form-label-small required"><span>Date of birth</span></label>
												<div class="input-wrapper">
													<input type="text" id="can_dob" name="can_dob" class="form-control" placeholder="DD-MM-YYYY">
													<span class="text-danger error-msg" id="can_dobErr"></span>
												</div>	
											</div>																						
										</div>
										<div class="col-lg-4">											
											<label class="form-label-small required"><span>Work Status</span></label>
											<div class="input-wrapper">
												<span class="radio-inline">
													<input type="Radio" name="can_work_status" id="Fresher" value="fresher"><label for="Fresher">Fresher</label>
													<input type="Radio" name="can_work_status" id="Experience" value="experienced"><label for="Experience">Experience</label>												
												</span>
												<span class="text-danger error-msg" id="can_work_statusErr"></span>
											</div>
										</div>
										<div class="col-lg-5">
											
											<label class="form-label-small required"><span>Total Experience</span></label>
											<div class="input-wrapper">
												<div class="form-field multi-field">
													<div class="dropdown" data-name="can_exp_year">
														<div class="dropdown-selected">Year</div>
															<div class="dropdown-list">
																<div data-value="0">Year</div>
																<div data-value="1">1 year</div>
																<?php
																for($y=2;$y<=30;$y++)
																{
																	echo "<div data-value=".$y.">".$y." years</div>";
																}
																?>
																<!-- up to 31 -->
															</div>
														<input type="hidden" name="can_exp_year" id="can_exp_year" value="0">
													</div>
													<!-- Month -->
													<div class="dropdown" data-name="can_exp_month">
														<div class="dropdown-selected">Month</div>
														<div class="dropdown-list">
															<div data-value="0">Month</div>
															<?php
																for($m=2;$m<=11;$m++)
																{
																	echo "<div data-value=".$m.">".$m." months</div>";
																}
															?>
															<!-- etc -->
														</div>
														<input type="hidden" name="can_exp_month" id="can_exp_month" value="">
													</div>
												</div>
												<span class="text-danger error-msg" id="can_exp_yearErr" value=""></span>
											</div>											
										</div>
										<div class="col-lg-4">
											<div class="form-field">
												<label class="form-label-small required"><span>Current Salary</span></label>
												<div class="input-wrapper">
													<div class="multi-field">
														<input type="text" id="sal_currency" style="width: 50px;" class="form-control"  value="Rs.">
														<input type="text" id="can_curr_salary" name="can_curr_salary"  class="form-control" style="width: 200px;"placeholder="Eg. 3,50,000" >
													</div>
													<span class="text-danger error-msg" id="can_curr_salaryErr"></span>
												</div>
											</div>
										</div>
										<div class="col-lg-4">
											<label class="form-label-small required"><span>Notice Period</span></label>
											<div class="input-wrapper">	
												<div class="form-field">												
													<div class="dropdown" 
														data-name="can_np_id"
														data-source="ajax"
														data-url="../ajax/candidate_profile_get_ajax.php?"
														data-urlparam="noticePeriod"
														data-placeholder="Notice Period">
														<div class="dropdown-selected">Notice Period</div>
														<div class="dropdown-list">
														<!-- This data will get loaded from ajax -->	
														</div>
													</div>
												</div>
												<input type="hidden" name="can_np_id" id="can_np_id">
												<span class="text-danger error-msg" id="can_np_idErr"></span>
											</div>											
										</div>									
									</div>
								</div>
								<div class="contact-edit">
									<h3>Contact</h3>
									<div class="row section-padding">
										<div class="col-lg-6">
											
												<label class="form-label-small required"><span>Phone Number</span></label>
												<div class="input-wrapper">
													<div class="form-field message-field">
														<input type="text" name="phone_no" id="phone_no" class="form-control" placeholder="Phone number">
														<!-- <small id="phoneInfo" class="info">Phone number verified</small> -->
														<!-- <i class="fa-solid fa-circle-check" id="phoneTickIcon"></i>
														<i class="fa-solid fa-circle-xmark" id="phoneCrossIcon"></i> -->
													</div>
													
													<span class="text-danger error-msg" id="phone_noErr"></span>
													<input type="hidden" name="phone_no_verified" id="phone_no_verified">
												</div>
											
										</div>
										<div class="col-lg-6">
											
												<div class="input-wrapper">
													<label class="form-label-small label-icon">
														<span>Email</span><a href="settings.php"><i class="fa-solid fa-pen edit-icon"></a></i>
													</label>
													<div class="form-field message-field">
														<input type="text" name="email" id="email" class="form-control" placeholder="Joe@gmail.com" disabled>
														<small id="emailInfo" class="info">Email address verified</small>
														<i class="fa-solid fa-circle-check" id="emailTickIcon"></i>
														<i class="fa-solid fa-circle-xmark" id="emailCrossIcon"></i>
													</div>
													<span class="text-danger error-msg" id="phone_noErr"></span>
													<input type="hidden" name="email_verified" id="email_verified">
												</div>
											
										</div>
										<div class="col-lg-6">
											<div class="form-field">
												<label class="form-label-small">Current Location</label>
												<div class="input-wrapper">
													<div class="multi-field">
														<input type="text" id="can_city" name="can_city" style="display: inline; width: 150px;" class="form-control" placeholder="City" >
														<input type="text" id="can_area" name="can_area" style="display: inline; width: 150px;" class="form-control" placeholder="Area/Town" >
													</div>
													<span class="text-danger error-msg" id="can_cityErr"></span>
												</div>
											</div>
										</div>
									</div>
								</div>
								<div class="social-edit">
									<h3>Social Edit</h3>
									<div class="row section-padding">
										<div class="col-lg-6">
											<label class="form-label-small">Facebook</label>
											<div class="form-field">
												<input type="text" name="can_facebook" id="can_facebook" placeholder="www.facebook.com/TeraPlaner" />
												<i class="fa-brands fa-facebook-f"></i>
											</div>
										</div>
										<div class="col-lg-6">
											<label class="form-label-small">Twitter</label>
											<div class="form-field">
												<input type="text" name="can_twitter" id="can_twitter" placeholder="www.twitter.com/TeraPlaner" />
												<i class="fa-brands fa-twitter"></i>
											</div>
										</div>
										<!-- <div class="col-lg-6">
											<label class="form-label-small">Google</label>
											<div class="form-field">
												<input type="text" name="can_google" id="can_google" placeholder="www.google-plus.com/TeraPlaner" />
												<i class="la la-google"></i>
											</div>
										</div> -->
										<div class="col-lg-6">
											<label class="form-label-small">Linkedin</label>
											<div class="form-field">
												<input type="text" name="can_linkedin" id="can_linkedin" placeholder="www.Linkedin.com/TeraPlaner" />
												<i class="la la-linkedin"></i>
											</div>
										</div>
									</div>
								</div>
								<div>
									<button type="submit" id="submitBtn" class="btn btn-custom mb-2"> Update </button>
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
<script src="../js/page/common_function.js"></script>
<script src="../js/page/candidate_profile.js"></script>
<?php include 'footer.php'; ?>
<!-- SUCCESS TOAST (place here) -->
<div id="toastSuccess" class="toast">
    <i class="fa-solid fa-circle-check"></i> Profile updated successfully
</div>
</body>
</html>
