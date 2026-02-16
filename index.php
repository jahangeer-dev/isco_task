<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>JobPortal - Find Your Dream Job</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

  <!-- Header -->
  <?php include 'header.php'; ?>

  <!-- Hero Section -->
  <section class="py-5" style="background: #e8f1fc;">
    <div class="container d-flex justify-content-center">

        <div class="col-md-8">
            <div class="p-5 bg-white shadow-sm rounded-4 text-center">

                <h3 class="fw-bold mb-4 text-primary">Find the Right Job for You</h3>

                <form class="row g-3 justify-content-center">

                    <!-- Job Title Field -->
                    <div class="col-md-5">
                        <div class="position-relative">
                            <i class="fa-solid fa-magnifying-glass input-icon"></i>
                            <input type="text" 
                                   class="form-control form-control-lg search-input" 
                                   placeholder="Job title, keywords...">
                        </div>
                    </div>

                    <!-- Location Field -->
                    <div class="col-md-4">
                        <div class="position-relative">
                            <i class="fa-solid fa-location-dot input-icon"></i>
                            <input type="text" 
                                   class="form-control form-control-lg search-input" 
                                   placeholder="Location">
                        </div>
                    </div>

                    <!-- Search Button -->
                    <div class="col-md-3 d-grid">
                        <button class="btn btn-primary btn-lg">Search</button>
                    </div>

                </form>


            </div>
        </div>

    </div>
</section>
  <!-- Job Categories -->
  <section class="py-5">
    <div class="container">
      <h3 class="fw-bold mb-4 text-center">Browse by Category</h3>

      <div class="row g-4">
        <div class="col-md-3">
          <div class="card text-center p-4 shadow-sm">
            <h5>IT & Software</h5>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-center p-4 shadow-sm">
            <h5>Marketing</h5>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-center p-4 shadow-sm">
            <h5>Sales</h5>
          </div>
        </div>

        <div class="col-md-3">
          <div class="card text-center p-4 shadow-sm">
            <h5>Customer Support</h5>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Latest Jobs -->
  <section class="py-5 bg-light">
    <div class="container">
      <h3 class="fw-bold mb-4 text-center">Latest Jobs</h3>

      <div class="row g-4">

        <!-- Job Card -->
        <div class="col-md-4">
          <div class="card p-3 shadow-sm">
            <h5>Frontend Developer</h5>
            <p class="text-muted">ABC Technologies</p>
            <p><strong>Location:</strong> Bangalore</p>
            <a href="job-details.html" class="btn btn-primary btn-sm">View Details</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card p-3 shadow-sm">
            <h5>Digital Marketing Executive</h5>
            <p class="text-muted">Creative Studios</p>
            <p><strong>Location:</strong> Mumbai</p>
            <a href="job-details.html" class="btn btn-primary btn-sm">View Details</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card p-3 shadow-sm">
            <h5>Customer Support Associate</h5>
            <p class="text-muted">Global Services</p>
            <p><strong>Location:</strong> Chennai</p>
            <a href="job-details.html" class="btn btn-primary btn-sm">View Details</a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Call to Action -->
  <section class="py-5 text-center">
    <div class="container">
      <h2 class="fw-bold mb-3">Are You Hiring?</h2>
      <p class="mb-4">Post a job and reach thousands of candidates.</p>
      <a href="post-job.html" class="btn btn-primary btn-lg">Post a Job</a>
    </div>
  </section>

  <!-- Footer -->
  <?php include 'footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
<style>
/* Icon inside inputs */
.input-icon {
    position: absolute;
    top: 50%;
    left: 15px;
    transform: translateY(-50%);
    color: #6c757d;
    font-size: 18px;
    pointer-events: none;
}

/* Apply padding ONLY to hero search inputs */
.search-input {
    padding-left: 40px !important;
}
</style>