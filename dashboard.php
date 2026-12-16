<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/db.php';

$filter = $_GET['filter'] ?? '';
$sql = 'SELECT id, title, firstname, lastname, email, company, type FROM Contacts';

if ($filter === 'assigned-to-me') {
    $userId = $_SESSION['user_id'];
    $stmt = $conn->prepare($sql . ' WHERE assigned_to = ?');
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    if ($filter === 'sales-leads') {
        $sql .= " WHERE type = 'Sales Lead'";
    } elseif ($filter === 'support') {
        $sql .= " WHERE type = 'Support'";
    }

    $result = $conn->query($sql);
}

$total = $result->num_rows;

$rows = '';

while ($contact = $result->fetch_assoc()) {
    $name = trim($contact['title'] . ' ' . $contact['firstname'] . ' ' . $contact['lastname']);

    $url = 'contact_details.php?id=' . (int) $contact['id'];
    $rows .= '<tr>'
        . '<td><a href="' . $url . '" data-ajax>' . e($name) . '</a></td>'
        . '<td>' . e($contact['email']) . '</td>'
        . '<td>' . e($contact['company']) . '</td>'
        . '<td>' . e($contact['type']) . '</td>'
        . '<td><a href="' . $url . '" data-ajax>View</a></td>'
        . '</tr>';
}

$content = '<div class="page-title">
    <h1>Dashboard</h1>
    <a class="button" href="new_contact.php" data-ajax>Add New Contact</a>
</div>';
$content .= "<p>Contacts: $total</p>";

$content .= '<p>Filter by:
    <a href="dashboard.php" data-ajax>All Contacts</a>
    <a href="dashboard.php?filter=sales-leads" data-ajax>Sales Leads</a>
    <a href="dashboard.php?filter=support" data-ajax>Support</a>
    <a href="dashboard.php?filter=assigned-to-me" data-ajax>Assigned to Me</a>
</p>';

$content .= '
<table>
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Company</th>
            <th>Type</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>' . $rows . '</tbody>
</table>';

render_page('Dashboard', $content);
