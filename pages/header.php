<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!-- header.php -->

<!-- <header>
<div class="menu-sec">
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar fixed-top">

    <div class="container" >

      <a class="navbar-brand fw-bold" href="index.php"><img src="<?php echo BASE_URL; ?>assets/images/jobbaskets-logo.jpeg" alt="Job Baskets"></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">

        
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>jobs.php">Jobs</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>companies.php">Companies</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>contact.php">Contact</a></li>
        </ul>

        
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>pages/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>pages/register.php">Register</a></li>
        </ul>

      </div>
    </div>
  </nav>
</div>
</header> -->
<style>
.custom-navbar {
    background-color: #293691 !important;
}

.custom-navbar .nav-link {
    color: #ffffff !important;
}

.custom-navbar .nav-link:hover,
.custom-navbar .nav-link.active {
    color: #a8c4ff !important;
}
.custom-navbar ul li {
  margin-bottom: 0px !important;
}

.navbar .nav-link {
    position: relative;
    color: #ffffff;
    font-size: 14px;
    padding: 8px 12px;
    transition: color 0.2s ease-in-out;
}

.navbar .nav-link::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 2px;
    width: 0;
    height: 2px;
    background-color: #dbe5ff; /* underline color */
    transition: width 0.25s ease-in-out;
}

.navbar .nav-link:hover::after,
.navbar .nav-link.active::after {
    width: 100%;
}

.navbar .nav-link:hover {
    color: #dbe5ff;
}

.navbar .nav-link::after {
    left: 50%;
    transform: translateX(-50%);
}

.navbar .nav-link::after {
   /* border-radius: 2px;*/
}

</style>

<div class="responsive-header">
		<div class="responsive-menubar">
			<div class="res-logo"><a href="index.html" title=""><img src="http://placehold.it/178x40" alt="" /></a></div>
			<div class="menu-resaction">
				<div class="res-openmenu">
					<img src="images/icon.png" alt="" /> Menu
				</div>
				<div class="res-closemenu">
					<img src="images/icon2.png" alt="" /> Close
				</div>
			</div>
		</div>
		<div class="responsive-opensec">
			<div class="btn-extars">
				<a href="#" title="" class="post-job-btn"><i class="la la-plus"></i>Post Jobs</a>
				<ul class="account-btns">
					<li class="signup-popup"><a title=""><i class="la la-key"></i> Sign Up</a></li>
					<li class="signin-popup"><a title=""><i class="la la-external-link-square"></i> Login</a></li>
				</ul>
			</div><!-- Btn Extras -->
			<form class="res-search">
				<input type="text" placeholder="Job title, keywords or company name" />
				<button type="submit"><i class="la la-search"></i></button>
			</form>
			<div class="responsivemenu">
				<ul>
                    <li><a class="nav-link" href="<?php echo BASE_URL; ?>index.php">Home</a></li>
                    <li><a class="nav-link" href="<?php echo BASE_URL; ?>jobs.php">Jobs</a></li>
                    <li><a class="nav-link" href="<?php echo BASE_URL; ?>companies.php">Companies</a></li>
                    <li><a class="nav-link" href="<?php echo BASE_URL; ?>about.php">About Us</a></li>
                    <li><a class="nav-link" href="<?php echo BASE_URL; ?>contact.php">Contact</a></li>						
				</ul>
			</div>
		</div>
	</div>

<header class="stick-top">
		<div class="menu-sec fixed-top">
			<div class="container">
				<div class="logo">
					 <a class="navbar-brand fw-bold" href="index.php"><img src="<?php echo BASE_URL; ?>assets/images/jobbaskets-logo.jpeg" alt="Job Baskets"></a>
				</div><!-- Logo -->
				<?php 
				if (!empty($_SESSION['user_id'])) 
					{
				?>
				<div class="my-profiles-sec">
					<span><img src="http://placehold.it/50x50" alt="" /> Ali TUFAN <i class="la la-bars"></i></span>
				</div>
				<?php
					}
					else {
				?>
				<div class="my-profiles-sec">
					<span class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>pages/login.php">Login</a></span>
					<span class="nav-item" style="padding-left: 20px;"><a class="nav-link" href="<?php echo BASE_URL; ?>pages/register.php">Register</a></span>
					<!--  <ul class="navbar">
						<li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>pages/login.php">Login</a></li>
						<li class="nav-item"><a class="nav-link" href="<?php echo BASE_URL; ?>pages/register.php">Register</a></li>
					</ul> -->
				</div>
				<?php
					}
				?>
				<nav>
					<ul class="navbar">
						<li><a class="nav-link" href="<?php echo BASE_URL; ?>index.php">Home</a></li>
						<li><a class="nav-link" href="<?php echo BASE_URL; ?>jobs.php">Jobs</a></li>
						<li><a class="nav-link" href="<?php echo BASE_URL; ?>companies.php">Companies</a></li>
						<li><a class="nav-link" href="<?php echo BASE_URL; ?>about.php">About Us</a></li>
						<li><a class="nav-link" href="<?php echo BASE_URL; ?>contact.php">Contact</a></li>						
					</ul>
				</nav><!-- Menus -->
			</div>
		</div>
	</header>




<div class="profile-sidebar">
	<span class="close-profile"><i class="la la-close"></i></span>
	<div class="can-detail-s">
		<div class="cst"><img src="http://placehold.it/145x145" alt="" /></div>
		<h3>David CARLOS</h3>
		<span><i>UX / UI Designer</i> at Atract Solutions</span>
		<p>creativelayers088@gmail.com</p>
		<p>Member Since, 2017</p>
		<p><i class="la la-map-marker"></i>Istanbul / Turkey</p>
	</div>
	<div class="tree_widget-sec">
		<ul>
			<li><a href="candidates_profile.html" title=""><i class="la la-file-text"></i>My Profile</a></li>
			<li><a href="candidates_my_resume.html" title=""><i class="la la-briefcase"></i>My Resume</a></li>
			<li><a href="candidates_shortlist.html" title=""><i class="la la-money"></i>Shorlisted Job</a></li>
			<li><a href="candidates_applied_jobs.html" title=""><i class="la la-paper-plane"></i>Applied Job</a></li>
			<li><a href="candidates_job_alert.html" title=""><i class="la la-user"></i>Job Alerts</a></li>
			<li><a href="candidates_cv_cover_letter.html" title=""><i class="la la-file-text"></i>Cv & Cover Letter</a></li>
			<li><a href="candidates_change_password.html" title=""><i class="la la-flash"></i>Change Password</a></li>
			<li><a href="#" title=""><i class="la la-unlink"></i>Logout</a></li>
		</ul>
	</div>
</div><!-- Profile Sidebar -->

