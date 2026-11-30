<?php
// AJAX endpoint: validates the New User form and saves the user.
require_once __DIR__ . '/admin_only.php';

function respond($status, $data) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Returns a submitted field as a string ('' if missing or sent as an array).
function field($name) {
    $value = $_POST[$name] ?? '';
    return is_string($value) ? $value : '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['success' => false, 'errors' => ['Invalid request method.']]);
}

if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], field('csrf_token'))) {
    respond(403, ['success' => false, 'errors' => ['Your session has expired. Reload the page and try again.']]);
}

// Sanitize
$firstname = trim(field('firstname'));
$lastname = trim(field('lastname'));
$email = trim(field('email'));
$newPassword = field('password');   // never trim or alter a password
$role = field('role');

// Validate
$errors = [];
$namePattern = "/^[\p{L}\p{M}][\p{L}\p{M}' .-]{0,31}\z/u";

if (!preg_match($namePattern, $firstname)) {
    $errors[] = 'Enter a valid first name (letters, spaces, hyphens and apostrophes, up to 32 characters).';
}
if (!preg_match($namePattern, $lastname)) {
    $errors[] = 'Enter a valid last name (letters, spaces, hyphens and apostrophes, up to 32 characters).';
}
if (strlen($email) > 255 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
// At least 8 characters, one letter, one capital letter and one number.
if (!preg_match('/^(?=.*[A-Za-z])(?=.*[A-Z])(?=.*\d).{8,}\z/u', $newPassword)) {
    $errors[] = 'Password must be at least 8 characters and include a letter, a capital letter and a number.';
} elseif (strlen($newPassword) > 72) {   // bcrypt ignores anything past 72 bytes
    $errors[] = 'Password is too long (maximum 72 characters).';
}
if (!in_array($role, ['Admin', 'Member'], true)) {
    $errors[] = 'Role must be Admin or Member.';
}

if ($errors) {
    respond(422, ['success' => false, 'errors' => $errors]);
}

try {
    require_once __DIR__ . '/db.php';
    $conn->set_charset('utf8mb4');

    $check = $conn->prepare('SELECT id FROM Users WHERE email = ?');
    $check->bind_param('s', $email);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        respond(409, ['success' => false, 'errors' => ['A user with that email already exists.']]);
    }

    // Prepared statement: user input is never joined into the SQL string.
    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    $insert = $conn->prepare(
        'INSERT INTO Users (firstname, lastname, password, email, role, created_at)
         VALUES (?, ?, ?, ?, ?, NOW())'
    );
    $insert->bind_param('sssss', $firstname, $lastname, $hash, $email, $role);
    $insert->execute();
} catch (mysqli_sql_exception $ex) {
    error_log($ex->getMessage());
    respond(500, ['success' => false, 'errors' => ['The user could not be saved. Please try again.']]);
}

respond(201, ['success' => true, 'message' => 'User added successfully.']);