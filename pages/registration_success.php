<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/security.php';
requireLoginPage(); // Redirect to login if not logged in
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Registration Successful - JobPortal</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="<?php echo BASE_URL; ?>assets/css/icons.css">
  <link href="<?php echo BASE_URL; ?>assets/css/style.css" rel="stylesheet" type="text/css">
  <link href="<?php echo BASE_URL; ?>assets/css/style-own.css" rel="stylesheet" type="text/css">
  <link rel="stylesheet" type="text/css" href="<?php echo BASE_URL; ?>assets/css/responsive.css" />

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<?php include 'header.php'; ?>

<div class="theme-layout">
  <section>
    <div class="block no-padding">
      <div class="container py-5">
        <div class="row justify-content-center">

          <div class="col-md-6 text-center">
            <div class="content-card">
              <div class="mb-3">
                <i class="la la-check-circle" style="font-size: 64px; color: #293691;"></i>
              </div>
              <h4 class="fw-bold heading mb-2">Registration Successful!</h4>
              <p class="mb-4" style="font-size: 14px; color: #555;">
                Welcome! Your account has been created successfully.<br>
                You are now logged in.
              </p>
              <a href="<?php echo BASE_URL; ?>index.php" class="btn btn-custom">
                Go to Home
              </a>
            </div>
          </div>

          <div class="col-md-3">
            <div class="info-box">
              <h5 class="info-title">What's Next?</h5>
              <ul class="info-list">
                <li>
                  <svg class="icon-check"><use href="#icon-check"></use></svg>
                  Complete your profile
                </li>
                <li>
                  <svg class="icon-check"><use href="#icon-check"></use></svg>
                  Browse available jobs
                </li>
                <li>
                  <svg class="icon-check"><use href="#icon-check"></use></svg>
                  Apply with one click
                </li>
              </ul>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>
</div>

<?php include 'footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
  // Auto-redirect to home after 5 seconds
  setTimeout(function () {
    window.location.href = "<?php echo BASE_URL; ?>index.php";
  }, 5000);
</script>

</body>
</html>
