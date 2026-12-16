<?php
require_once 'auth.php';
require_once 'db.php';
require_once 'contact_timestamp.php';

header('Content-Type: application/json');

$contactId = $_POST['contact_id'] ?? '';
$userId = $_SESSION['user_id'];

if (!ctype_digit((string) $contactId) || (int) $contactId < 1){
    echo json_encode([
        'success' => false,
        'message' => 'Invalid contact ID.'
    ]);
    exit();
}

$sql = "UPDATE Contacts
        SET assigned_to = ?, updated_at = NOW()
        WHERE id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('ii', $userId, $contactId);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode([
        'success' => true,
        'updated_at' => contactUpdatedAt($conn, $contactId),
        'message' => 'Contact assigned to you successfully.',
        'name' => $_SESSION['firstname'] . ' ' . $_SESSION['lastname']
    ]);
}elseif ($stmt->affected_rows === 0) {

    $check = $conn->prepare("SELECT id FROM Contacts WHERE id = ?");
    $check->bind_param('i', $contactId);
    $check->execute();

    if ($check->get_result()->num_rows > 0) {
        echo json_encode([
            'success' => true,
            'updated_at' => contactUpdatedAt($conn, $contactId),
            'message' => 'This contact is already assigned to you.',
            'name' => $_SESSION['firstname'] . ' ' . $_SESSION['lastname']
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Contact not found.'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Unable to assign contact'
    ]);
}
?>