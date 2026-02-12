<?php 
session_start(); 
require_once '../connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$exam_id = $_GET['exam_id'] ?? 0;
$exam = $conn->query("SELECT title FROM exams WHERE id = $exam_id")->fetch_assoc();

if(isset($_POST['add_question'])) {
    $question = mysqli_real_escape_string($conn, trim($_POST['question']));
    $opt1 = mysqli_real_escape_string($conn, trim($_POST['opt1']));
    $opt2 = mysqli_real_escape_string($conn, trim($_POST['opt2'])); 
    $opt3 = mysqli_real_escape_string($conn, trim($_POST['opt3']));
    $opt4 = mysqli_real_escape_string($conn, trim($_POST['opt4']));
    // Force uppercase to match student logic
    $correct = strtoupper($_POST['correct']); 

    // Glue them together with the pipe symbol
    $options_combined = "$opt1|$opt2|$opt3|$opt4";
    
    $sql = "INSERT INTO questions (exam_id, type, question_text, options, correct_answer) 
            VALUES ($exam_id, 'mcq', '$question', '$options_combined', '$correct')";

    if($conn->query($sql)) {
        $success = "✅ Question added!";
    } else {
        $error = "❌ Error: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Questions</title>
    <style>
        body { font-family: Arial; max-width: 700px; margin: 50px auto; background: #f4f4f4; }
        .form-container { background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .opt-row { display: flex; align-items: center; margin-bottom: 10px; }
        input[type="text"] { flex: 1; padding: 10px; margin-left: 10px; border: 1px solid #ccc; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>➕ Add Question: <?php echo htmlspecialchars($exam['title']); ?></h1>
        
        <?php if(isset($success)) echo "<p style='color:green'>$success</p>"; ?>
        
        <form method="POST">
            <textarea name="question" placeholder="Enter question..." style="width:100%; height:80px;" required></textarea><br><br>
            
            <div class="opt-row">
                <input type="radio" name="correct" value="A" required> <strong>A:</strong> 
                <input type="text" name="opt1" required>
            </div>
            <div class="opt-row">
                <input type="radio" name="correct" value="B"> <strong>B:</strong> 
                <input type="text" name="opt2" required>
            </div>
            <div class="opt-row">
                <input type="radio" name="correct" value="C"> <strong>C:</strong> 
                <input type="text" name="opt3" required>
            </div>
            <div class="opt-row">
                <input type="radio" name="correct" value="D"> <strong>D:</strong> 
                <input type="text" name="opt4" required>
            </div>
            
            <button name="add_question" style="width:100%; padding:15px; background:#4CAF50; color:white; border:none; cursor:pointer;">SAVE QUESTION</button>
        </form>
        <br><a href="admin_dashboard.php">Back to Dashboard</a>
    </div>
</body>
</html>