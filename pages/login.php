<?php
require_once "../config/config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - JobPortal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/icons.css">
<link href="<?php echo BASE_URL; ?>assets/css/style.css" rel="stylesheet" type="text/css">
<link href="<?php echo BASE_URL; ?>assets/css/style-own.css" rel="stylesheet" type="text/css">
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
                    <!-- Login Card -->
                    <div class="col-md-5">
                        <div class="content-card">
                            <h4 class="fw-bold mb-2  heading">Login</h4>
                            <form name="login" id="login">
                                <!-- Email Row -->
                                <div class="form-row">
                                    <label class="form-label-small required"><span>Email:</span></label>
                                    <div class="input-wrapper">
                                        <input type="email" name="email" id="email" class="form-control form-control-sm-custom" 
                                                        placeholder="Enter your email">
                                        <span class="error-msg d-block" id="emailErr"></span>
                                    </div>
                                    
                                </div>

                                <!-- Password Row -->
                                <div class="form-row"> 
                                    <label class="form-label-small required"><span>Password:</span></label>
                                    <div class="input-wrapper">
                                        <input type="password" name="password" id="password" class="form-control form-control-sm-custom" 
                                                        placeholder="Enter your password">
                                        <span class="error-msg d-block" id="passwordErr"></span>
                                    </div>
                                </div>

                                <!-- Buttons Row -->
                                <div class="d-flex gap-2 mb-2">
                                    <button type="submit" id="submitBtn"
                                            class="btn btn-custom">
                                        Login
                                    </button>
                                    <button type="button" id="submitBtn1" class="btn btn-custom">
                                        Login with OTP
                                    </button>
                                </div>
                                <p style="font-size: 13px;">No account? <a href="register.php">Create one</a></p>
                            </form>
                        </div>
                    </div>
                    <!-- Welcome Box -->
                    <div class="col-md-3">
                        <div class="info-box">
                            <h5 class="info-title">Welcome back</h5>
                            <p class="mt-2 mb-0">
                                Login using your registered email and password,  
                                or use OTP for quick access (OTP is simulated).
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE_URL; ?>js/page/login.js"></script>
<script>
    
</script>

</body>
</html>
<style>



/* Make footer stick bottom */

</style>
