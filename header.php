<!-- header.php -->

<header>
<div class="menu-sec">
<nav class="navbar navbar-expand-lg navbar-dark custom-navbar fixed-top">

    <div class="container" >

      <div class="logo">
					 <a class="navbar-brand fw-bold" href="index.php"><img src="assets/images/jobbaskets-logo.jpeg" alt="Job Baskets"></a>
				</div><!-- Logo -->

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">

        <!-- LEFT MENU ITEMS -->
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="jobs.php">Jobs</a></li>
          <li class="nav-item"><a class="nav-link" href="companies.php">Companies</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        </ul>

        <!-- RIGHT MENU ITEMS -->
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="pages/login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link" href="pages/register.phpl">Register</a></li>
        </ul>

      </div>
    </div>
  </nav>
</div>
</header>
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
    border-radius: 2px;
}
.logo {
    float: left;
    margin: 3px 0;
    position: relative;
}

.navbar-brand img
{
    height: 45px;
    width: auto;
}

</style>
