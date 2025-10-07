<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

if(isset($_POST['add'])){
    $question = trim($_POST['question']);
    $type = $_POST['type'];
    $options = $type === 'mcq' ? trim($_POST['options']) : '';

    if(!empty($question)){
        $stmt = $conn->prepare("INSERT INTO questions (question, type, options) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $question, $type, $options);
        if($stmt->execute()){
            // Redirect to the same page after adding, so the form is cleared
            header("Location: add_question.php?msg=added");
            exit;
        } else {
            $error = "❌ Error adding question!";
        }
    } else {
        $error = "❌ Question cannot be empty!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Question</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e0e0e0;
            display: flex;
            justify-content: center;
            padding: 50px 20px;
        }
        .add-container {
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
            background: #28a745;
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
            background: #218838;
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
<div class="add-container">
    <h2>➕ Add Question</h2>

    <?php
    if(isset($_GET['msg']) && $_GET['msg'] === 'added') echo "<p class='success'>✅ Question added successfully!</p>";
    if(isset($error)) echo "<p class='error'>$error</p>";
    ?>

    <form method="post">
        <label>Question Text</label>
        <textarea name="question" required></textarea>

        <label>Question Type</label>
        <select name="type" id="type" onchange="toggleOptions()">
            <option value="text">Short Answer</option>
            <option value="mcq">MCQ</option>
        </select>

        <div id="options-field" style="display:none;">
            <label>MCQ Options (comma separated)</label>
            <input type="text" name="options">
        </div>

        <input type="submit" name="add" value="Add Question">
    </form>

    <a href="dashboard.php" class="back-link">⬅ Back to Dashboard</a>
</div>

<script>
    toggleOptions(); // Initialize display
</script>
</body>
</html>
