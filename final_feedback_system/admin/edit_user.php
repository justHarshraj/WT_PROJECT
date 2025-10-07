<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// Get user ID
if(!isset($_GET['id'])){
    header("Location: list_users.php");
    exit;
}

$id = intval($_GET['id']);

// Fetch user details
$stmt = $conn->prepare("SELECT * FROM users WHERE id=? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    die("❌ User not found!");
}

$user = $result->fetch_assoc();

// Update user
if(isset($_POST['update'])){
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(!empty($password)){
        $password = md5($password);
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, username=?, password=? WHERE id=?");
        $stmt->bind_param("ssssi", $name, $email, $username, $password, $id);
    } else {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, username=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $email, $username, $id);
    }

    if($stmt->execute()){
        $msg = "✅ User updated successfully!";
        $user['name'] = $name;
        $user['email'] = $email;
        $user['username'] = $username;
    } else {
        $error = "❌ Error updating user! Maybe email/username already exists.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e0e0e0;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
        }
        .container {
            background: #fff;
            padding: 30px;
            margin-top: 40px;
            border-radius: 12px;
            width: 90%;
            max-width: 600px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
            text-align: center;
        }
        label {
            display: block;
            margin-top: 12px;
            font-weight: bold;
            color: #444;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
        }
        .btn {
            margin-top: 18px;
            padding: 10px 16px;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            color: white;
            transition: 0.3s;
        }
        .update-btn {
            background: #28a745;
        }
        .update-btn:hover {
            background: #218838;
        }
        .back-btn {
            background: #333;
            margin-left: 10px;
            text-decoration: none;
            display: inline-block;
            padding: 10px 16px;
            border-radius: 6px;
        }
        .back-btn:hover {
            background: #000;
        }
        .msg {
            text-align: center;
            margin-top: 12px;
            font-weight: bold;
            color: green;
        }
        .error {
            text-align: center;
            margin-top: 12px;
            font-weight: bold;
            color: red;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>✏ Edit User</h2>

    <?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

    <form method="post">
        <label>Full Name</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <label>Username</label>
        <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

        <label>Password <small>(Leave blank to keep current)</small></label>
        <input type="password" name="password" placeholder="New Password">

        <button type="submit" name="update" class="btn update-btn">💾 Update</button>
        <a href="list_users.php" class="btn back-btn">⬅ Back</a>
    </form>
</div>
</body>
</html>
