<?php
require_once __DIR__ . '/admin_only.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/layout.php';

$conn->set_charset('utf8mb4');

$users = $conn->query(
    'SELECT firstname, lastname, email, role, created_at
     FROM Users
     ORDER BY created_at DESC, id DESC'
)->fetch_all(MYSQLI_ASSOC);

ob_start();
?>
<div class="page-title">
    <h1>Users</h1>
    <a class="button" href="new_user.php" data-ajax>+ Add User</a>
</div>

<div class="card table-wrap">
    <table>
        <thead>
            <tr><th>Name</th><th>Email</th><th>Role</th><th>Created</th></tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><strong><?= e($user['firstname'] . ' ' . $user['lastname']) ?></strong></td>
                <td><?= e($user['email']) ?></td>
                <td><?= e($user['role']) ?></td>
                <td><?= e(date('Y-m-d H:i', strtotime($user['created_at']))) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php
render_page('Users', ob_get_clean());