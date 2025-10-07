<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

$questions = $conn->query("SELECT * FROM questions ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Questions</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #e0e0e0; margin: 0; padding: 0; display: flex; justify-content: center; padding-top: 40px; }
        .container { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0px 8px 20px rgba(0,0,0,0.15); width: 90%; max-width: 900px; }
        h2 { text-align: center; color: #333; margin-bottom: 25px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table th, table td { padding: 12px; border-bottom: 1px solid #ddd; }
        table th { background: #ff6600; color: white; text-align: center; }
        table td { background: #fafafa; text-align: center; }
        .btn { padding: 6px 12px; border: none; border-radius: 6px; font-size: 14px; cursor: pointer; text-decoration: none; color: white; transition: 0.3s; }
        .edit-btn { background: #007bff; }
        .edit-btn:hover { background: #0056b3; }
        .delete-btn { background: #dc3545; }
        .delete-btn:hover { background: #a71d2a; }
        .top-bar { display: flex; justify-content: space-between; margin-bottom: 15px; }
        .top-bar a { text-decoration: none; background: #333; color: white; padding: 8px 14px; border-radius: 6px; font-size: 14px; transition: 0.3s; }
        .top-bar a:hover { background: #000; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <a href="dashboard.php">⬅ Back to Dashboard</a>
        <a href="add_question.php">➕ Add New Question</a>
    </div>

    <h2>📋 Manage Questions</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Question</th>
            <th>Type</th>
            <th>Options</th>
            <th>Actions</th>
        </tr>
        <?php while($row = $questions->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['question']); ?></td>
            <td><?php echo ($row['type']=='text') ? 'Short Answer' : 'MCQ'; ?></td>
            <td><?php echo ($row['type']=='mcq') ? htmlspecialchars($row['options']) : '-'; ?></td>
            <td>
                <a href="edit_question.php?id=<?php echo $row['id']; ?>" class="btn edit-btn">✏ Edit</a>
                <a href="delete_question.php?id=<?php echo $row['id']; ?>" class="btn delete-btn" onclick="return confirm('Are you sure to delete this question?');">🗑 Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
