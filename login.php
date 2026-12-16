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

                if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true]);
                    exit();
                }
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

    if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $error]);
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <title>User Login</title>
    <script src="users.js" defer></script>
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
        <p class="error" role="alert"><?= htmlspecialchars($error) ?></p>

    </form>

    <footer class="loginFooter">
        <p>Copyright &copy 2022 Dolphin CRM</p>
    </footer>
</body>
</html>