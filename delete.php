<?php
session_start();
require_once __DIR__ . '/config/db.php';

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id && isset($_GET['id'])) {
    $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
}

if (!$id || $id <= 0) {
    $_SESSION['flash_error'] = 'Invalid student ID provided.';
    header('Location: view_students.php');
    exit;
}

$stmt = $conn->prepare('DELETE FROM students WHERE id = ?');
$stmt->bind_param('i', $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    $_SESSION['flash_success'] = 'Student record #' . $id . ' deleted successfully.';
} else {
    $_SESSION['flash_error'] = 'Student record not found or could not be deleted.';
}

$stmt->close();
header('Location: view_students.php');
exit;
