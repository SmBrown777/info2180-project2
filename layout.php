<?php
// Escape text before printing it into HTML.
if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

// Prints the header and sidebar around a page's content.
function render_page($title, $content) {
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> - Dolphin CRM</title>
    <link rel="stylesheet" href="users.css">
    <script src="users.js" defer></script>
</head>
<body>
    <header>&#128044; Dolphin CRM</header>
    <div class="wrapper">
        <nav>
            <a href="dashboard.php" data-ajax>Home</a>
            <a href="new_contact.php" data-ajax>New Contact</a>
            <?php if ($_SESSION['role'] === 'Admin'): ?>
                <a href="users.php" data-ajax>Users</a>
            <?php endif; ?>
            <hr>
            <a href="logout.php">Logout</a>
        </nav>
        <main id="content"><?= $content ?></main>
    </div>
</body>
</html>
    <?php
}
