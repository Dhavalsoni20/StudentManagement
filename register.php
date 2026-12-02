<?php
session_start();
require_once __DIR__ . '/config/db.php';

$errors = [];
$old = [
    'name'    => '',
    'email'   => '',
    'mobile'  => '',
    'gender'  => '',
    'course'  => '',
    'address' => '',
];

$courses = [
    'BCA'     => 'BCA (Bachelor of Computer Applications)',
    'MCA'     => 'MCA (Master of Computer Applications)',
    'B.Tech'  => 'B.Tech (Computer Science)',
    'M.Tech'  => 'M.Tech (Computer Science)',
    'B.Sc IT' => 'B.Sc IT (Information Technology)',
    'BBA'     => 'BBA (Bachelor of Business Administration)',
    'MBA'     => 'MBA (Master of Business Administration)',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $mobile   = trim($_POST['mobile'] ?? '');
    $gender   = trim($_POST['gender'] ?? '');
    $course   = trim($_POST['course'] ?? '');
    $address  = trim($_POST['address'] ?? '');

    $old = compact('name', 'email', 'mobile', 'gender', 'course', 'address');

    // Server-side validation matching frontend rules
    if ($name === '' || mb_strlen($name) < 3) {
        $errors[] = 'Full Name is required and must be at least 3 characters.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid Email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters long.';
    }
    if (!preg_match('/^\d{10}$/', $mobile)) {
        $errors[] = 'Mobile Number must be exactly 10 digits.';
    }
    if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
        $errors[] = 'Please select a Gender.';
    }
    if ($course === '' || !array_key_exists($course, $courses)) {
        $errors[] = 'Please select a valid Course.';
    }

    if (empty($errors)) {
        // Check if email already exists
        $checkStmt = $conn->prepare('SELECT id FROM students WHERE email = ? LIMIT 1');
        $checkStmt->bind_param('s', $email);
        $checkStmt->execute();
        $checkStmt->store_result();

        if ($checkStmt->num_rows > 0) {
            $errors[] = 'A student with this email address is already registered.';
            $checkStmt->close();
        } else {
            $checkStmt->close();
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $insertStmt = $conn->prepare(
                'INSERT INTO students (name, email, password, mobile, gender, course, address) VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            $insertStmt->bind_param('sssssss', $name, $email, $hashedPassword, $mobile, $gender, $course, $address);

            if ($insertStmt->execute()) {
                $insertStmt->close();
                $_SESSION['flash_success'] = 'Student "' . $name . '" has been registered successfully!';
                header('Location: register.php');
                exit;
            } else {
                $errors[] = 'Failed to register student. Please try again.';
                $insertStmt->close();
            }
        }
    }
}

$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);

$pageTitle = 'Register Student';
$loadValidationScript = true;
include __DIR__ . '/includes/header.php';
?>

<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">
            <div class="content-card p-4 p-md-5">
                <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2">
                    <div>
                        <h2 class="fw-bold mb-1">Student Registration</h2>
                        <p class="text-muted mb-0">Fill in the details below to enroll a new student.</p>
                    </div>
                    <a href="view_students.php" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-people me-1"></i>View All Students
                    </a>
                </div>

                <?php if ($flashSuccess): ?>
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <div>
                            <?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?>
                            <a href="view_students.php" class="alert-link ms-1">View Students &rarr;</a>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-octagon-fill me-1"></i>Please fix the following errors:</div>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Client-side JS validation message box -->
                <div id="clientValidationAlert" class="alert d-none" role="alert"></div>

                <form id="studentRegisterForm" action="register.php" method="POST" novalidate>
                    <div class="row g-3">
                        <!-- Full Name -->
                        <div class="col-12">
                            <label for="name" class="form-label fw-semibold">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="<?= htmlspecialchars($old['name'], ENT_QUOTES, 'UTF-8') ?>"
                                   placeholder="Enter full name (min. 3 characters)" minlength="3" required>
                            <div class="invalid-feedback">Full Name must be at least 3 characters.</div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?= htmlspecialchars($old['email'], ENT_QUOTES, 'UTF-8') ?>"
                                   placeholder="student@example.com" required>
                            <div class="invalid-feedback">Please enter a valid email address.</div>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6">
                            <label for="password" class="form-label fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" class="form-control" id="password" name="password"
                                   placeholder="Minimum 6 characters" minlength="6" required>
                            <div class="invalid-feedback">Password must be at least 6 characters.</div>
                        </div>

                        <!-- Mobile Number -->
                        <div class="col-md-6">
                            <label for="mobile" class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control" id="mobile" name="mobile"
                                   value="<?= htmlspecialchars($old['mobile'], ENT_QUOTES, 'UTF-8') ?>"
                                   placeholder="10-digit mobile number" pattern="\d{10}" maxlength="10" required>
                            <div class="invalid-feedback">Mobile number must be exactly 10 digits.</div>
                        </div>

                        <!-- Course -->
                        <div class="col-md-6">
                            <label for="course" class="form-label fw-semibold">Course <span class="text-danger">*</span></label>
                            <select class="form-select" id="course" name="course" required>
                                <option value="">-- Select Course --</option>
                                <?php foreach ($courses as $code => $label): ?>
                                    <option value="<?= htmlspecialchars($code, ENT_QUOTES, 'UTF-8') ?>"
                                        <?= $old['course'] === $code ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Please select a course.</div>
                        </div>

                        <!-- Gender -->
                        <div class="col-12">
                            <label class="form-label fw-semibold d-block">Gender <span class="text-danger">*</span></label>
                            <div id="genderGroup" class="gender-group d-flex flex-wrap gap-4 py-1">
                                <?php foreach (['Male', 'Female', 'Other'] as $g): ?>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="gender"
                                               id="gender<?= $g ?>" value="<?= $g ?>"
                                               <?= $old['gender'] === $g ? 'checked' : '' ?> required>
                                        <label class="form-check-label" for="gender<?= $g ?>"><?= $g ?></label>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div id="genderFeedback" class="invalid-feedback">Please select a gender.</div>
                        </div>

                        <!-- Address (Optional) -->
                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold">Address <span class="text-muted fw-normal">(Optional)</span></label>
                            <textarea class="form-control" id="address" name="address" rows="3"
                                      placeholder="Enter residential address..."><?= htmlspecialchars($old['address'], ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>

                        <!-- Buttons -->
                        <div class="col-12 d-flex flex-wrap gap-2 pt-2">
                            <button type="submit" class="btn btn-primary px-4 fw-semibold">
                                <i class="bi bi-check2-circle me-1"></i>Submit
                            </button>
                            <button type="reset" id="resetBtn" class="btn btn-outline-secondary px-4">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
