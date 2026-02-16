<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Candidate Registration - JobBase</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
        }
        .navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .register-card {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.07);
        }
        .footer {
            background: white;
            text-align: center;
            padding: 20px 0;
            margin-top: 50px;
            border-top: 1px solid #e5e5e5;
        }
        .form-control {
            border-radius: 8px;
        }
        .btn-primary {
            border-radius: 8px;
            padding: 10px;
        }
    </style>
</head>

<body>

<!-- HEADER -->
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.html" style="color:#264bcd;">
            <span class="px-2 py-1 bg-primary text-white rounded fw-bold">JB</span> JobBase
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto fw-semibold">
                <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="jobs.html">Jobs</a></li>
                <li class="nav-item"><a class="nav-link" href="login.html">Login</a></li>
                <li class="nav-item">
                    <a class="nav-link active text-primary" href="candidate-register.html">Register</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- PAGE TITLE -->
<div class="container mt-4">
    <h3 class="fw-bold">Candidate Registration</h3>
    <p class="text-muted">Create your job seeker account</p>
</div>

<!-- REGISTRATION FORM -->
<div class="container mt-3">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="register-card">

                <form id="candidateForm">

                    <!-- First Name -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">First Name</label>
                        <input type="text" class="form-control" id="first_name">
                        <div class="invalid-feedback"></div>
                    </div>

                    <!-- Last Name -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Last Name</label>
                        <input type="text" class="form-control" id="last_name">
                        <div class="invalid-feedback"></div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email Address</label>
                        <input type="email" class="form-control" id="email">
                        <div class="invalid-feedback"></div>
                    </div>

                    <!-- Mobile -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mobile Number</label>
                        <input type="text" class="form-control" id="phone">
                        <div class="invalid-feedback"></div>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" class="form-control" id="password">
                        <div class="invalid-feedback"></div>
                    </div>

                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary w-100">
                        Create Account
                    </button>

                    <p class="text-center mt-3">
                        Already have an account? <a href="login.html">Login</a>
                    </p>

                </form>

            </div>

        </div>
    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    <p class="text-muted mb-0">© 2025 JobBase. All Rights Reserved.</p>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</body>
</html>
