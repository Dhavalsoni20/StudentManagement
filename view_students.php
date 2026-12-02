<?php
session_start();
require_once __DIR__ . '/config/db.php';

$result = $conn->query('SELECT id, name, email, mobile, course FROM students ORDER BY id ASC');
$students = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

$flashSuccess = $_SESSION['flash_success'] ?? null;
$flashError   = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

$pageTitle = 'View Students';
include __DIR__ . '/includes/header.php';
?>

<section class="container py-5">
    <div class="content-card p-4 p-md-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold mb-1">Registered Students</h2>
                <p class="text-muted mb-0">
                    Total Students: <span class="badge bg-primary rounded-pill"><?= count($students) ?></span>
                </p>
            </div>
            <a href="register.php" class="btn btn-primary fw-semibold">
                <i class="bi bi-person-plus-fill me-1"></i>Register New Student
            </a>
        </div>

        <?php if ($flashSuccess): ?>
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-check-circle-fill"></i>
                <div><?= htmlspecialchars($flashSuccess, ENT_QUOTES, 'UTF-8') ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if ($flashError): ?>
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <div><?= htmlspecialchars($flashError, ENT_QUOTES, 'UTF-8') ?></div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (empty($students)): ?>
            <div class="text-center py-5 border rounded-4 bg-light">
                <i class="bi bi-inbox display-4 text-secondary"></i>
                <h5 class="mt-3 fw-semibold">No Student Records Found</h5>
                <p class="text-muted mb-3">Get started by registering your first student.</p>
                <a href="register.php" class="btn btn-primary">
                    <i class="bi bi-person-plus me-1"></i>Register Student
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                            <th>Course</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td class="fw-semibold text-secondary">#<?= (int) $student['id'] ?></td>
                                <td class="fw-medium"><?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student['email'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($student['mobile'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-primary border border-primary border-opacity-25 px-2 py-1">
                                        <?= htmlspecialchars($student['course'], ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <form action="delete.php" method="POST" class="d-inline"
                                          data-student-name="<?= htmlspecialchars($student['name'], ENT_QUOTES, 'UTF-8') ?>"
                                          onsubmit="return confirm('Are you sure you want to delete ' + this.dataset.studentName + '?');">
                                        <input type="hidden" name="id" value="<?= (int) $student['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash3 me-1"></i>Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
