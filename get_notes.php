<?php
require_once 'auth.php';
require_once 'db.php';

header('Content-Type: application/json');

$contactId = $_GET['contact_id'] ?? '';

if (!ctype_digit((string) $contactId) || (int) $contactId < 1) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid contact ID.'
    ]);
    exit();
}

$sql = "SELECT Notes.comment, Notes.created_at,
        Users.firstname, Users.lastname
        FROM Notes
        JOIN Users ON Notes.created_by = Users.id
        WHERE Notes.contact_id = ?
        ORDER BY Notes.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $contactId);
$stmt->execute();

$result = $stmt->get_result();

$notes = [];

while ($row = $result->fetch_assoc()) {
    $notes[] = $row;
}

echo json_encode([
    'success' => true,
    'notes' => $notes
]);
?>