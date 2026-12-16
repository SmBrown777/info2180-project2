<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/db.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$conn->set_charset('utf8mb4');
$users = $conn->query(
    'SELECT id, firstname, lastname
     FROM Users
     ORDER BY firstname, lastname, id'
)->fetch_all(MYSQLI_ASSOC);

ob_start();
?>
<div class="page-title">
    <h1>New Contact</h1>
</div>

<div class="card">
    <div id="message" role="alert"></div>

    <form id="new-contact-form" action="create_contact.php" method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

        <div class="grid">
            <label>Title
                <select name="title">
                    <option value="">Select a title</option>
                    <option value="Mr">Mr</option>
                    <option value="Mrs">Mrs</option>
                    <option value="Ms">Ms</option>
                    <option value="Dr">Dr</option>
                    <option value="Prof">Prof</option>
                </select>
            </label>
        </div>

        <div class="grid">
            <label>First Name
                <input type="text" name="firstname" maxlength="32" required>
            </label>
            <label>Last Name
                <input type="text" name="lastname" maxlength="32" required>
            </label>
            <label>Email
                <input type="email" name="email" maxlength="255" required>
            </label>
            <label>Telephone
                <input type="tel" name="telephone" maxlength="32">
            </label>
            <label>Company
                <input type="text" name="company" maxlength="255">
            </label>
            <label>Type
                <select name="type">
                    <option value="Sales Lead">Sales Lead</option>
                    <option value="Support">Support</option>
                </select>
            </label>
            <label>Assigned To
                <select name="assigned_to" required>
                    <option value="">Select a user</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= e($user['id']) ?>">
                            <?= e($user['firstname'] . ' ' . $user['lastname']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </label>
        </div>

        <div class="actions">
            <button type="submit">Save</button>
        </div>
    </form>
</div>
<?php
render_page('New Contact', ob_get_clean());
