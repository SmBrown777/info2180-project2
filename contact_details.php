<?php
require_once 'auth.php';
require_once 'layout.php';
require_once 'db.php';

$id = $_GET['id'] ?? '';

if (!ctype_digit((string) $id) || (int) $id < 1){
    render_page('Contact Details', '<p class="error-message">Invalid contact ID.</p>');
    exit();
}

$sql = "SELECT Contacts.*,
        creator.firstname AS creator_firstname,
        creator.lastname AS creator_lastname,
        assigned.firstname AS assigned_firstname,
        assigned.lastname AS assigned_lastname
        FROM Contacts
        JOIN Users AS creator ON Contacts.created_by = creator.id
        JOIN Users AS assigned ON Contacts.assigned_to = assigned.id
        WHERE Contacts.id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();

$result = $stmt->get_result();
$contact = $result->fetch_assoc();

if (!$contact) {
    render_page('Contact Details', '<p class="error-message">Contact not found.</p>');
    exit();
}

$name = trim(
    $contact['title'] . ' ' .
    $contact['firstname'] . ' ' .
    $contact['lastname']
);

$content = '
<div class="page-title">
    <h1>Contact Details</h1>
    <a href="dashboard.php" class="button" data-ajax>Back to Dashboard</a>
</div>

<div class="card contact-card">
    <h2>' . e($name) . '</h2>

    <div class="detail-grid">

        <div>
            <p><strong>Email:</strong></p>
            <p>' . e($contact['email']) . '</p>
        </div>

        <div>
            <p><strong>Telephone:</strong></p>
            <p>' . e($contact['telephone']) . '</p>
        </div>

        <div>
            <p><strong>Company:</strong></p>
            <p>' . e($contact['company']) . '</p>
        </div>

        <div>
            <p><strong>Contact Type:</strong></p>
            
            <select id="contact-type">
                <option value="Sales Lead" ' .
                    ($contact['type'] === 'Sales Lead' ? 'selected' : '') . '>
                    Sales Lead
                </option>

                <option value="Support" ' .
                    ($contact['type'] === 'Support' ? 'selected' : '') . '>
                    Support
                </option>
            </select>
            <div id="type-message"></div>
        </div>

        <div>
            <p><strong>Created By:</strong></p>
            <p>' . e($contact['creator_firstname'] . ' ' .
                    $contact['creator_lastname']) . '</p>
        </div>

        <div>
            <p><strong>Assigned To:</strong></p>
            <p>' . e($contact['assigned_firstname'] . ' ' .
                    $contact['assigned_lastname']) . '</p>

            <button type="button" id="assign-contact"> Assign to Me</button>
        </div>

        <div>
            <p><strong>Date Created:</strong></p>
            <p>' . e($contact['created_at']) . '</p>
        </div>

        <div>
            <p><strong>Last Updated:</strong></p>
            <p id="last-updated">' . e($contact['updated_at']) . '</p>
        </div>

    </div>
    <div id="assign-message"></div>
</div>

<div class="card notes-card">
    <h2>Notes</h2>

    <div id="notes-list">
        <p>Loading notes...</p>
    </div>
    <form id="add-note-form">
        <label for="note-comment">Add a Note:</label>

        <textarea id="note-comment" name="comment" required></textarea>

        <button type="submit">Add Note</button>
    </form>

    <div id="note-message"></div>
</div>
';

render_page('Contact Details', $content);
?>
