<?php
session_start();
include '../db.php';

if(isset($_POST['login'])){
    $username = trim($_POST['username']);
    $password = md5($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username=? AND password=? LIMIT 1");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "⚠️ Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e0e0e0; /* grey background */
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-box {
            background: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0px 10px 25px rgba(0,0,0,0.15);
            width: 380px;
            text-align: center;
            transition: 0.3s ease-in-out;
        }
        .login-box:hover {
            transform: translateY(-3px);
            box-shadow: 0px 14px 30px rgba(0,0,0,0.25);
        }
        .login-box h2 {
            margin-bottom: 20px;
            color: #222;
            font-weight: 600;
        }
        .login-box input[type="text"],
        .login-box input[type="password"] {
            width: 100%;
            padding: 12px;
            margin: 12px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
            font-size: 15px;
            transition: 0.3s;
        }
        .login-box input:focus {
            border-color: #ff6600;
            box-shadow: 0px 0px 8px rgba(255,102,0,0.3);
        }
        .login-box input[type="submit"] {
            background: #ff6600;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            font-size: 16px;
            font-weight: 500;
        }
        .login-box input[type="submit"]:hover {
            background: #e65c00;
        }
        .error {
            color: #d9534f;
            font-size: 14px;
            margin-top: 12px;
        }
    </style>
</head>
<body>
<div class="login-box">
    <h2>🔐 Admin Login</h2>
    <form method="post">
        <input type="text" name="username" placeholder="Admin Username" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <input type="submit" name="login" value="Login">
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    </form>
</div>
</body>
</html>
