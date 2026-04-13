<?php
session_start();
include 'db.php';

if (isset($_SESSION['username'])) {
    header("Location: index.php");
    exit;
}

$error = "";

// Check if redirected from registration
$showAlert = isset($_GET['registered']) ? true : false;

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['username'] = $username;
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Student CRUD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e8f5e9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #2e7d32;
        }
        form {
            background-color: #c8e6c9;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 2px 2px 10px rgba(0,0,0,0.2);
        }
        input[type="text"], input[type="password"] {
            padding: 10px;
            margin: 10px 0;
            width: 100%;
            border-radius: 5px;
            border: 1px solid #4caf50;
        }
        button {
            background-color: #4caf50;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background-color: #388e3c;
        }
        .error { color: red; margin-bottom: 10px; }
        h2 { text-align: center; margin-bottom: 20px; }
        a { color: #1b5e20; text-decoration: none; }
        .register-link { margin-top: 15px; text-align: center; }
    </style>
</head>
<body>

<?php if ($showAlert): ?>
<script>
    alert("Registration successful! You can now login.");
</script>
<?php endif; ?>

<form method="POST">
    <h2>Login</h2>
    <?php if($error): ?>
        <div class="error"><?= $error ?></div>
    <?php endif; ?>
    Username: <input type="text" name="username" required>
    Password: <input type="password" name="password" required>
    <button type="submit" name="login">Login</button>
    <div class="register-link">
        <p>Don't have an account yet? <a href="registration.php">Register</a></p>
    </div>
</form>

</body>
</html>