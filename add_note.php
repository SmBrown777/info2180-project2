<?php
require_once 'auth.php';
require_once 'db.php';
require_once 'contact_timestamp.php';

header('Content-Type: application/json');

$contactId = $_POST['contact_id'] ?? '';
$comment = trim ($_POST['comment'] ?? '');
$userId = $_SESSION['user_id'];

if (!ctype_digit((string) $contactId) || (int) $contactId < 1) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid contact ID.'
    ]);
    exit();
}

if ($comment === ''){
    echo json_encode([
        'success' => false,
        'message' => 'Please enter a note.'
    ]);
    exit();
}

$check = $conn->prepare("SELECT id FROM Contacts WHERE id = ?");
$check->bind_param('i', $contactId);
$check->execute();

if ($check->get_result()->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Contact not found.']);
    exit();
}

$sql = "INSERT INTO Notes (contact_id, comment, created_by)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param('isi', $contactId, $comment, $userId);

if ($stmt->execute()) {

    $update = $conn->prepare(
        "UPDATE Contacts SET updated_at = NOW() WHERE id = ?"
    );
    $update->bind_param('i', $contactId);
    $update->execute();

    echo json_encode([
        'success' => true,
        'updated_at' => contactUpdatedAt($conn, $contactId),
        'message' => 'Note added successfully.'
    ]);

} else {
    echo json_encode([
        'success' => false,
        'message' => 'Unable to add note.'
    ]);
}
?>