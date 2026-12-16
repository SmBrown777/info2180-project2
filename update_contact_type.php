<?php
require_once 'auth.php';
require_once 'db.php';
require_once 'contact_timestamp.php';

header('Content-Type: application/json');

$contactId = $_POST['contact_id'] ?? '';
$type = $_POST['type'] ?? '';

if (!ctype_digit((string) $contactId) || (int) $contactId < 1) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid contact ID.'
    ]);
    exit();
}

if (!in_array($type, ['Sales Lead', 'Support'], true)) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid contact type.'
    ]);
    exit();
}

$sql = "UPDATE Contacts
        SET type = ?, updated_at = NOW()
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('si', $type, $contactId);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'updated_at' => contactUpdatedAt($conn, $contactId),
        'message' => 'Contact type updated successfully.'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Unable to update contact type.'
    ]);
}
?>