<?php
session_start();
include '../db.php';

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit;
}

// Check if ID is provided
if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $question_id = intval($_GET['id']);

    // Optional: Delete associated responses first to avoid foreign key constraint error
    $stmt1 = $conn->prepare("DELETE FROM responses WHERE question_id = ?");
    $stmt1->bind_param("i", $question_id);
    $stmt1->execute();

    // Delete the question
    $stmt2 = $conn->prepare("DELETE FROM questions WHERE id = ?");
    $stmt2->bind_param("i", $question_id);
    if($stmt2->execute()){
        header("Location: list_questions.php?msg=deleted");
        exit;
    } else {
        echo "❌ Error deleting question!";
    }

} else {
    echo "❌ Invalid Question ID!";
}
?>
