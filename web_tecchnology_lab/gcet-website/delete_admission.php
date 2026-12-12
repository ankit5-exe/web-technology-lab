<?php
require __DIR__ . '/includes/functions.php';
require __DIR__ . '/includes/layout.php';
require __DIR__ . '/includes/db.php';
require_login();

// DELETE: only through POST with a valid token
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    check_csrf();
    $id = (int) post_value('id');
    $conn = db_connect();
    $stmt = $conn->prepare('DELETE FROM admissions WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $_SESSION['message'] = $stmt->affected_rows ? 'Record deleted.' : 'Record not found.';
}

header('Location: admin_admissions.php');
exit;
