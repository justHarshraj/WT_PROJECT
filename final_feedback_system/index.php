<!DOCTYPE html>
<html>
<head>
    <title>Online Feedback System</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e0e0e0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .landing-container {
            background: #fff;
            padding: 50px 40px;
            border-radius: 12px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.15);
            text-align: center;
            width: 400px;
        }
        h1 {
            color: #333;
            margin-bottom: 30px;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 15px;
            margin: 15px 0;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
            color: white;
            transition: 0.3s;
        }
        .user-btn {
            background: #007bff;
        }
        .user-btn:hover {
            background: #0056b3;
        }
        .admin-btn {
            background: #ff6600;
        }
        .admin-btn:hover {
            background: #e65c00;
        }
    </style>
</head>
<body>
    <div class="landing-container">
        <h1>📝 Online Feedback System</h1>
        <a href="user/login.php" class="btn user-btn">👤 User Login</a>
        <a href="admin/admin_login.php" class="btn admin-btn">🛠 Admin Login</a>
    </div>
</body>
</html>
