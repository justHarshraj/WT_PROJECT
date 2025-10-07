<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// Fetch counts
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_questions = $conn->query("SELECT COUNT(*) as count FROM questions")->fetch_assoc()['count'];
$total_responses = $conn->query("SELECT COUNT(*) as count FROM responses")->fetch_assoc()['count'];

// Count of each question type
$type_counts = $conn->query("SELECT type, COUNT(*) as count FROM questions GROUP BY type");
$question_types = [];
while($row = $type_counts->fetch_assoc()){
    $question_types[$row['type']] = $row['count'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #e0e0e0; margin: 0; padding: 0; }
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        h1 { text-align: center; color: #333; margin-bottom: 30px; }
        .cards { display: flex; justify-content: space-around; flex-wrap: wrap; gap: 20px; }
        .card { background: #fff; flex: 1 1 250px; padding: 30px 20px; border-radius: 12px; box-shadow: 0px 8px 20px rgba(0,0,0,0.15); text-align: center; transition: 0.3s; cursor: pointer; text-decoration: none; color: inherit; }
        .card:hover { transform: translateY(-5px); box-shadow: 0px 12px 25px rgba(0,0,0,0.2); }
        .card h2 { font-size: 2.5rem; margin-bottom: 10px; color: #ff6600; }
        .card p { font-size: 1.2rem; color: #555; }
        .top-bar { display: flex; justify-content: flex-end; padding: 20px; gap: 15px; }
        .top-bar a { text-decoration: none; background: #333; color: white; padding: 10px 16px; border-radius: 6px; font-size: 14px; transition: 0.3s; }
        .top-bar a:hover { background: #000; }
        .manage-links { display: flex; justify-content: center; margin-top: 30px; gap: 20px; }
        .manage-links a { text-decoration: none; background: #ff6600; color: white; padding: 12px 20px; border-radius: 8px; font-weight: 500; transition: 0.3s; }
        .manage-links a:hover { background: #e65c00; }
        .type-summary { margin-top: 20px; text-align: center; color: #555; font-weight: 500; }
    </style>
</head>
<body>
    <div class="top-bar">
        <a href="logout.php">🚪 Logout</a>
    </div>

    <div class="container">
        <h1>📊 Admin Dashboard</h1>

        <div class="cards">
            <a href="list_users.php" class="card">
                <h2><?php echo $total_users; ?></h2>
                <p>Total Users</p>
            </a>
            <a href="list_questions.php" class="card">
                <h2><?php echo $total_questions; ?></h2>
                <p>Total Questions</p>
            </a>
            <a href="responses.php" class="card">
                <h2><?php echo $total_responses; ?></h2>
                <p>Total Feedbacks</p>
            </a>
        </div>

        <div class="type-summary">
            <?php
            echo "Question Types: ";
            echo "Short Answer: " . ($question_types['text'] ?? 0) . " | ";
            echo "MCQ: " . ($question_types['mcq'] ?? 0);
            ?>
        </div>

        <div class="manage-links">
            <a href="add_question.php">➕ Add Question</a>
            <a href="list_questions.php">📋 Manage Questions</a>
            <a href="list_users.php">👥 Manage Users</a>
        </div>
    </div>
</body>
</html>
