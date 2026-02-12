<?php 
session_start(); 
require_once '../connect.php'; // Your db_connect.php

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$error = '';
$success = '';

if(isset($_POST['create_exam'])) {
    $title = trim($_POST['title']);
    
    if(empty($title)) {
        $error = "Title required!";
    } else {
        $instructions = "Answer all 15 MCQs. Each correct answer = 2 marks. Total: 30 marks.";
        
        // FIXED: YOUR table name + proper prepare
        $sql = "INSERT INTO exams (title, duration_minutes, instructions, status) VALUES (?, 30, ?, 'active')";
        $stmt = $conn->prepare($sql);  // ✅ FIXED
        $stmt->bind_param("ss", $title, $instructions);
        
        if($stmt->execute()) {
            $exam_id = $conn->insert_id;
            header("Location: admin_dashboard.php?exam_id=" . $exam_id);  // ✅ REDIRECT
            exit();
        } else {
            $error = "Failed to create exam!";
        }
    }
}
?>

?>
<!DOCTYPE html>
<html>
<head>
    <title>Create Exam</title>
    
</head>
<body style="max-width:600px; margin:50px auto; font-family:Arial;">
    <h1>📝 Create New Exam</h1>
    
    <?php if($error): ?>
        <div style="color:#D32F2F; background:#FFEBEE; padding:15px; border-left:4px solid #D32F2F; margin:20px 0;">
            ❌ <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <?php if($success): ?>
        <div style="color:#2E7D32; background:#E8F5E8; padding:15px; border-left:4px solid #4CAF50; margin:20px 0;">
            ✅ <?php echo $success; ?>
            <br><a href="dashboard.php" style="color:#2196F3;">← View All Exams</a>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div style="margin-bottom:20px;">
            <label><strong>Exam Title:</strong></label><br>
            <input type="text" name="title" placeholder="e.g. Grade 10 Math Final Exam" value="<?php echo $_POST['title']??''; ?>" style="width:100%; padding:12px; border:2px solid #ddd; border-radius:8px; font-size:16px;" required>
        </div>
        
        <div style="margin-bottom:20px;">
           
            
        </div>
        
        <button type="submit" name="create_exam" style="background:#4CAF50; color:white; padding:15px 30px; border:none; border-radius:8px; font-size:18px; cursor:pointer; width:100%;">
            🚀 CREATE EXAM NOW
        </button>
    </form>
</body>
</html>
