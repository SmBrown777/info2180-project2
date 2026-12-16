<?php
// Return the time stored by MySQL after a contact change.
function contactUpdatedAt($conn, $contactId) {
    $stmt = $conn->prepare("SELECT updated_at FROM Contacts WHERE id = ?");
    $stmt->bind_param('i', $contactId);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    return $row['updated_at'] ?? null;
}
