<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// Get the question ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])){
    die("❌ Invalid Question ID!");
}
$question_id = intval($_GET['id']);

// Fetch question details
$stmt = $conn->prepare("SELECT * FROM questions WHERE id=?");
$stmt->bind_param("i", $question_id);
$stmt->execute();
$result = $stmt->get_result();
$question = $result->fetch_assoc();

if(!$question){
    die("❌ Question not found!");
}

// Handle form submission
if(isset($_POST['update'])){
    $q_text = trim($_POST['question']);
    $q_type = $_POST['type'];
    $q_options = $q_type == 'mcq' ? trim($_POST['options']) : '';

    $stmt2 = $conn->prepare("UPDATE questions SET question=?, type=?, options=? WHERE id=?");
    $stmt2->bind_param("sssi", $q_text, $q_type, $q_options, $question_id);

    if($stmt2->execute()){
        $success = "✅ Question updated successfully!";
        // Refresh question details
        $question['question'] = $q_text;
        $question['type'] = $q_type;
        $question['options'] = $q_options;
    } else {
        $error = "❌ Failed to update question!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Question</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e0e0e0;
            display: flex;
            justify-content: center;
            padding: 50px 20px;
        }
        .edit-container {
            background: #fff;
            padding: 40px 30px;
            border-radius: 12px;
            box-shadow: 0px 8px 25px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 600px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }
        textarea, input[type=text], select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 15px;
        }
        input[type=submit] {
            background: #007bff;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 12px 25px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            transition: 0.3s;
        }
        input[type=submit]:hover {
            background: #0056b3;
        }
        .success {
            color: green;
            text-align: center;
            font-weight: 500;
            margin-bottom: 15px;
        }
        .error {
            color: red;
            text-align: center;
            font-weight: 500;
            margin-bottom: 15px;
        }
        a.back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #007BFF;
            text-decoration: none;
        }
        a.back-link:hover {
            color: #0056b3;
        }
    </style>
    <script>
        function toggleOptions() {
            const typeSelect = document.getElementById('type');
            const optionsField = document.getElementById('options-field');
            optionsField.style.display = typeSelect.value === 'mcq' ? 'block' : 'none';
        }
    </script>
</head>
<body>
<div class="edit-container">
    <h2>✏ Edit Question</h2>

    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <?php if(isset($success)) echo "<p class='success'>$success</p>"; ?>

    <form method="post">
        <label>Question Text</label>
        <textarea name="question" required><?php echo htmlspecialchars($question['question']); ?></textarea>

        <label>Question Type</label>
        <select name="type" id="type" onchange="toggleOptions()">
            <option value="text" <?php echo $question['type']=='text'?'selected':''; ?>>Short Answer</option>
            <option value="mcq" <?php echo $question['type']=='mcq'?'selected':''; ?>>MCQ</option>
        </select>

        <div id="options-field" style="display:<?php echo $question['type']=='mcq'?'block':'none'; ?>;">
            <label>MCQ Options (comma separated)</label>
            <input type="text" name="options" value="<?php echo htmlspecialchars($question['options']); ?>">
        </div>

        <input type="submit" name="update" value="Update Question">
    </form>

    <a href="list_questions.php" class="back-link">⬅ Back to Questions</a>
</div>

<script>
    toggleOptions(); // initialize display
</script>
</body>
</html>
