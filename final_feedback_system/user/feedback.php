<?php
session_start();
include '../db.php';
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}

$user = $_SESSION['user'];
$user_id = $conn->query("SELECT id FROM users WHERE username='$user'")->fetch_assoc()['id'];

// Check if user already submitted feedback
$check = $conn->prepare("SELECT COUNT(*) as count FROM responses WHERE user_id=?");
$check->bind_param("i", $user_id);
$check->execute();
$check_result = $check->get_result()->fetch_assoc();

if($check_result['count'] > 0){
    $submitted = true;
} else {
    $submitted = false;
}

$questions = $conn->query("SELECT * FROM questions");

if(isset($_POST['submit'])){
    foreach($questions as $q){
        $answer = $_POST['q'.$q['id']] ?? '';
        $stmt = $conn->prepare("INSERT INTO responses (user_id, question_id, answer) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $q['id'], $answer);
        $stmt->execute();
    }
    header("Location: feedback.php?submitted=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Feedback Form</title>
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background-color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding: 50px 20px;
        }

        .container {
            background-color: #fff;
            padding: 40px 35px;
            border-radius: 15px;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.12);
            max-width: 700px;
            width: 100%;
            animation: fadeIn 0.6s ease-in-out;
            text-align: center;
        }

        @keyframes fadeIn {
            0% {opacity:0; transform: translateY(-20px);}
            100% {opacity:1; transform: translateY(0);}
        }

        h2 {
            font-size: 28px;
            color: #333;
            margin-bottom: 25px;
        }

        /* Feedback questions */
        .question {
            margin-bottom: 25px;
            text-align: left;
        }

        .question p {
            font-weight: 600;
            margin-bottom: 12px;
            color: #555;
        }

        input[type=text] {
            width: 100%;
            padding: 12px 15px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
            transition: 0.3s;
        }

        input[type=text]:focus {
            border-color: #007BFF;
            box-shadow: 0 0 5px rgba(0,123,255,0.3);
            outline: none;
        }

        .options label {
            display: block;
            padding: 8px 12px;
            margin-bottom: 8px;
            background: #f7f7f7;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        .options input[type=radio] {
            margin-right: 10px;
            cursor: pointer;
        }

        .options label:hover {
            background: #e0f0ff;
        }

        .options input[type=radio]:checked + span {
            font-weight: bold;
            color: #007BFF;
        }

        input[type=submit] {
            width: 100%;
            padding: 14px 0;
            background-color: #28a745;
            color: #fff;
            border: none;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        input[type=submit]:hover {
            background-color: #218838;
        }

        hr {
            border: none;
            border-top: 1px solid #ddd;
            margin: 25px 0;
        }

        /* Success message styling */
        .success-container {
            padding: 30px;
            background-color: #e6f9ed;
            border: 2px solid #28a745;
            border-radius: 12px;
            text-align: center;
        }

        .success-container h2 {
            color: #28a745;
            font-size: 30px;
            margin-bottom: 15px;
        }

        .success-container p {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }

        .logout-link {
            display: inline-block;
            background-color: #007BFF;
            color: #fff;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: 0.3s;
        }

        .logout-link:hover {
            background-color: #0056b3;
        }

        .check-icon {
            font-size: 60px;
            color: #28a745;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">

<?php if(isset($_GET['submitted']) || $submitted): ?>
    <div class="success-container">
        <div class="check-icon">✅</div>
        <h2>Feedback Submitted!</h2>
        <p>Thank you for your valuable feedback. We appreciate your time.</p>
        <a href="logout.php" class="logout-link">Logout</a>
    </div>
<?php else: ?>
    <h2>📝 Feedback Form</h2>
    <form method="post">
        <?php foreach($questions as $q): ?>
            <div class="question">
                <p><?php echo htmlspecialchars($q['question']); ?></p>
                <?php if($q['type'] == 'text'): ?>
                    <input type="text" name="q<?php echo $q['id']; ?>" required>
                <?php else: 
                    $opts = explode(',', $q['options']); ?>
                    <div class="options">
                        <?php foreach($opts as $opt): ?>
                            <label>
                                <input type="radio" name="q<?php echo $q['id']; ?>" value="<?php echo htmlspecialchars($opt); ?>" required>
                                <span><?php echo htmlspecialchars($opt); ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <hr>
        <?php endforeach; ?>
        <input type="submit" name="submit" value="Submit Feedback">
    </form>
<?php endif; ?>

</div>
</body>
</html>
