<?php
include "config/db.php";

$error = "";

// Handle login
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Plain password check (for test only)
    $stmt = $conn->prepare("SELECT role FROM users WHERE email=? AND password=? LIMIT 1");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        $_SESSION['email'] = $email;
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header("Location: admin.php");
        } else {
            header("Location: index.php");
        }
        exit();
    } else {
        $error = "Wrong email or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Anime Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body, html { height: 100%; }
        .login-container {
            height: 100%;
            display: flex;
            justify-content: center; 
            align-items: center;   
            background-color: #121212; 
        }
        .login-card { width: 350px; }
    </style>
</head>
<body>
<div class="login-container">
    <div class="card login-card p-4">
        <h4 class="text-center mb-3" style="color:black;">Anime Login</h4>
        <?php if ($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <form method="post">
            <input type="email" name="email" class="form-control mb-3"
                   placeholder="Gmail address" required>
            <input type="password" name="password" class="form-control mb-3"
                   placeholder="Password" required>
            <button type="submit" name="login" class="btn w-100" style="background-color:red; color:white;">
                Login
            </button>

            <a href="forgot_password.php"
               class="d-block text-center mt-3 text-decoration-none">
                Forgot password?
            </a>
        </form>
    </div>
</div>
</body>
</html>
