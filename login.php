<?php
session_start();

require_once 'db.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(empty($email) || empty($password)){
        $error = "Please complete all fields";
    }
    else{

        $sql = "SELECT * FROM Users WHERE email = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows == 1){
            $user = $result->fetch_assoc();

            if(password_verify($password, $user['password'])){

                session_regenerate_id(true);

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['firstname'] = $user['firstname'];
                $_SESSION['lastname'] = $user['lastname'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                header("Location: dashboard.php");
                exit();

            }else{
                $error = "Invalid email or password.";
            }
        }else{
            $error = "Invalid email or password";
        }

        $stmt->close();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title> User Login</title>
</head>
<body>
    <header>
        <p>Dolphin CRM</p>
    </header>
    <form class="loginForm" method="post">
        <h1>Login</h1>
        <br>
        <input placeholder="Email address" id="email" name="email" type="email">
        <br>
        <input placeholder = "Password" type="password" name="password" id="password">
        <br>
        <button type="submit" class="loginBtn">Login</button>
        <br>
        <?php if (!empty($error)): ?>
            <p class="error">
                <?= htmlspecialchars($error)?>
            </p>
        <?php endif; ?>

    </form>

    <footer class="loginFooter">
        <p>Copyright &copy 2022 Dolphin CRM</p>
    </footer>
</body>
</html>