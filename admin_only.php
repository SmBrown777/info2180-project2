<?php
// Include at the top of every page that only an Admin may use.
require_once __DIR__ . '/auth.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'Admin') {
    http_response_code(403);

    if (str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'errors' => ['Only an administrator can do this.']]);
    } else {
        echo '<p>Access denied. Only an administrator can view this page.</p>';
        echo '<p><a href="dashboard.php">Back to Home</a></p>';
    }
    exit;
}