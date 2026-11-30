<?php
require_once __DIR__ . '/admin_only.php';
require_once __DIR__ . '/layout.php';

// Token that proves a submission came from our own form (CSRF protection).
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

ob_start();
?>
<div class="page-title">
    <h1>New User</h1>
</div>

<div class="card">
    <div id="message" role="alert"></div>

    <form id="new-user-form" action="create_user.php" method="post" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

        <div class="grid">
            <label>First Name
                <input type="text" name="firstname" placeholder="Jane" maxlength="32" required>
            </label>
            <label>Last Name
                <input type="text" name="lastname" placeholder="Doe" maxlength="32" required>
            </label>
            <label>Email
                <input type="email" name="email" placeholder="something@example.com" maxlength="255" required>
            </label>
            <label>Password
                <input type="password" name="password" autocomplete="new-password" required>
                <small>At least 8 characters, with a number and a capital letter.</small>
            </label>
            <label>Role
                <select name="role">
                    <option value="Member">Member</option>
                    <option value="Admin">Admin</option>
                </select>
            </label>
        </div>

        <div class="actions">
            <button type="submit">Save</button>
        </div>
    </form>
</div>
<?php
render_page('New User', ob_get_clean());