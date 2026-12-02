<?php
$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';
?>

<section class="container py-5">
    <!-- Welcome Section -->
    <div class="hero-section shadow-lg mb-5">
        <div class="row align-items-center gy-4">
            <div class="col-lg-8">
                <span class="hero-badge mb-3">
                    <i class="bi bi-stars"></i> PHP &amp; MySQL Academic Portal
                </span>
                <h1 class="display-5 fw-bold mb-3">
                    Welcome to Student Management System
                </h1>
                <p class="lead text-white-50 mb-4">
                    A streamlined, responsive web application to register students, validate enrollment details,
                    and manage student records securely with PHP and MySQL.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="register.php" class="btn btn-light btn-lg fw-semibold px-4 text-primary">
                        <i class="bi bi-person-plus-fill me-2"></i>Register Student
                    </a>
                    <a href="view_students.php" class="btn btn-outline-light btn-lg px-4">
                        <i class="bi bi-table me-2"></i>View Students
                    </a>
                </div>
            </div>
            <div class="col-lg-4 text-center d-none d-lg-block">
                <div class="p-4 rounded-4 bg-white bg-opacity-10 border border-white border-opacity-25">
                    <i class="bi bi-mortarboard display-1 text-info"></i>
                    <p class="mt-3 mb-0 fw-medium text-white-50">Fast &bull; Responsive &bull; Secure</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Feature Highlights -->
    <div class="row g-4">
        <div class="col-md-4">
            <div class="feature-card p-4 h-100">
                <div class="feature-icon bg-primary bg-opacity-10 text-primary mb-3">
                    <i class="bi bi-ui-checks"></i>
                </div>
                <h5 class="fw-bold mb-2">Validated Registration</h5>
                <p class="text-muted mb-0">
                    Client-side JavaScript and server-side PHP validation ensure accurate student names,
                    emails, 10-digit mobile numbers, and course selections.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card p-4 h-100">
                <div class="feature-icon bg-success bg-opacity-10 text-success mb-3">
                    <i class="bi bi-database-check"></i>
                </div>
                <h5 class="fw-bold mb-2">MySQL Persistence</h5>
                <p class="text-muted mb-0">
                    Student records are stored safely in the <code>student_db</code> MySQL database
                    using prepared statements and hashed passwords.
                </p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="feature-card p-4 h-100">
                <div class="feature-icon bg-info bg-opacity-10 text-info mb-3">
                    <i class="bi bi-phone"></i>
                </div>
                <h5 class="fw-bold mb-2">Responsive Design</h5>
                <p class="text-muted mb-0">
                    Built with Bootstrap 5 so administrators and students get a clean experience across
                    desktop, tablet, and mobile screens.
                </p>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
