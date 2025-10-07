<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// Fetch all users who submitted feedback
$users = $conn->query("SELECT DISTINCT u.id, u.name, u.email, u.username 
                       FROM users u 
                       JOIN responses r ON u.id = r.user_id");
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Feedback Responses</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e0e0e0;
            padding: 30px 20px;
        }
        .container {
            max-width: 1000px;
            margin: 0 auto;
            background: #fff;
            padding: 30px 20px;
            border-radius: 12px;
            box-shadow: 0px 8px 25px rgba(0,0,0,0.15);
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 10px;
            vertical-align: top;
        }
        th {
            background: #f7f7f7;
        }
        .user-name {
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>📋 User Feedback Responses</h2>

    <table>
        <tr>
            <th>User Name</th>
            <th>Username</th>
            <th>Email</th>
            <th>Responses</th>
        </tr>

        <?php while($user = $users->fetch_assoc()): ?>
            <tr>
                <td class="user-name"><?php echo htmlspecialchars($user['name']); ?></td>
                <td><?php echo htmlspecialchars($user['username']); ?></td>
                <td><?php echo htmlspecialchars($user['email']); ?></td>
                <td>
                    <?php
                    // Fetch all responses for this user
                    $stmt = $conn->prepare("SELECT q.question, r.answer 
                                            FROM responses r 
                                            JOIN questions q ON r.question_id = q.id 
                                            WHERE r.user_id = ?");
                    $stmt->bind_param("i", $user['id']);
                    $stmt->execute();
                    $res = $stmt->get_result();
                    while($row = $res->fetch_assoc()){
                        echo "<strong>" . htmlspecialchars($row['question']) . "</strong><br>";
                        echo htmlspecialchars($row['answer']) . "<br><hr>";
                    }
                    ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
