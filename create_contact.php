<?php
require_once __DIR__ . '/auth.php';

function respond($status, $data) {
    http_response_code($status);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function field($name) {
    $value = $_POST[$name] ?? '';
    if (!is_string($value) || !mb_check_encoding($value, 'UTF-8')) {
        respond(422, ['success' => false, 'errors' => ['The form contains an invalid field.']]);
    }

    return trim($value);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, ['success' => false, 'errors' => ['Invalid request method.']]);
}

$token = $_POST['csrf_token'] ?? '';
if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    respond(403, ['success' => false, 'errors' => ['Reload the form and try again.']]);
}

$title = field('title');
$firstname = field('firstname');
$lastname = field('lastname');
$email = field('email');
$telephone = field('telephone');
$company = field('company');
$type = field('type');
$assignedTo = filter_var(field('assigned_to'), FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 2147483647],
]);

$errors = [];

if (!in_array($title, ['', 'Mr', 'Mrs', 'Ms', 'Dr', 'Prof'], true)) {
    $errors[] = 'Choose a title from the list.';
}
if ($firstname === '' || mb_strlen($firstname, 'UTF-8') > 32) {
    $errors[] = 'Enter a first name of up to 32 characters.';
}
if ($lastname === '' || mb_strlen($lastname, 'UTF-8') > 32) {
    $errors[] = 'Enter a last name of up to 32 characters.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 255) {
    $errors[] = 'Enter a valid email address of up to 255 characters.';
}
if ($telephone !== '' && !preg_match('/\A(?=.*[0-9])[0-9+(). -]{1,32}\z/', $telephone)) {
    $errors[] = 'Enter a telephone number of up to 32 characters.';
}
if (mb_strlen($company, 'UTF-8') > 255) {
    $errors[] = 'Enter a company name of up to 255 characters.';
}
if (!in_array($type, ['Sales Lead', 'Support'], true)) {
    $errors[] = 'Choose Sales Lead or Support.';
}
if ($assignedTo === false) {
    $errors[] = 'Choose a user to assign the contact to.';
}

if ($errors) {
    respond(422, ['success' => false, 'errors' => $errors]);
}

try {
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    require_once __DIR__ . '/db.php';
    $conn->set_charset('utf8mb4');

    $check = $conn->prepare('SELECT id FROM Users WHERE id = ?');
    $check->bind_param('i', $assignedTo);
    $check->execute();
    if ($check->get_result()->num_rows === 0) {
        respond(422, ['success' => false, 'errors' => ['Choose a user who exists.']]);
    }

    $createdBy = $_SESSION['user_id'];
    $insert = $conn->prepare(
        'INSERT INTO Contacts
         (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())'
    );
    $insert->bind_param(
        'sssssssii',
        $title, $firstname, $lastname, $email, $telephone, $company, $type, $assignedTo, $createdBy
    );
    $insert->execute();
} catch (mysqli_sql_exception $exception) {
    error_log($exception->getMessage());
    respond(500, ['success' => false, 'errors' => ['The contact could not be saved. Please try again.']]);
}

respond(201, ['success' => true, 'message' => 'Contact added successfully.']);
