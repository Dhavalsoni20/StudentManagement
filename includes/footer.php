</main>

<footer class="site-footer mt-auto py-4">
    <div class="container">
        <div class="row align-items-center gy-2">
            <div class="col-md-6 text-center text-md-start">
                <span class="fw-semibold text-white">Student Management System</span>
                <span class="text-white-50 ms-2 small">&copy; <?= date('Y') ?> All rights reserved.</span>
            </div>
            <div class="col-md-6 text-center text-md-end small text-white-50">
                Built with PHP, MySQL &amp; Bootstrap 5
            </div>
        </div>
    </div>
</footer>

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (!empty($loadValidationScript)): ?>
<script src="assets/js/validation.js"></script>
<?php endif; ?>
</body>
</html>
