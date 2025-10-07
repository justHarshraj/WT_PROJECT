<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// Delete user if requested
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM users WHERE id=$id");
    $msg = "❌ User deleted successfully!";
}

// Fetch all users
$result = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Users</title>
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
            max-width: 1000px;
            box-shadow: 0px 8px 20px rgba(0,0,0,0.15);
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        table th {
            background: #ff6600;
            color: white;
            text-align: center;
        }
        table td {
            background: #fafafa;
            text-align: center;
        }
        .btn {
            padding: 6px 12px;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
            color: white;
            transition: 0.3s;
            margin: 2px;
        }
        .edit-btn {
            background: #007bff;
        }
        .edit-btn:hover {
            background: #0056b3;
        }
        .delete-btn {
            background: #dc3545;
        }
        .delete-btn:hover {
            background: #a71d2a;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
        }
        .top-bar a {
            text-decoration: none;
            background: #333;
            color: white;
            padding: 8px 14px;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.3s;
        }
        .top-bar a:hover {
            background: #000;
        }
        .msg {
            margin-top: 15px;
            text-align: center;
            font-weight: 500;
            color: #28a745;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <a href="dashboard.php">⬅ Back to Dashboard</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <h2>👥 Manage Users</h2>

    <?php if(isset($msg)) echo "<p class='msg'>$msg</p>"; ?>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Username</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['name']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['username']); ?></td>
            <td>
                <a href="edit_user.php?id=<?php echo $row['id']; ?>" class="btn edit-btn">✏ Edit</a>
                <a href="list_users.php?delete=<?php echo $row['id']; ?>" class="btn delete-btn" onclick="return confirm('Are you sure you want to delete this user?');">🗑 Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
