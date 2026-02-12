<?php 
include '../auth_check.php'; 
include '../connect.php'; 
$message = "";

if (isset($_POST['create_exam_and_question'])) {
    // 1. CREATE EXAM (YOUR table structure)
    $exam_title = trim($_POST['exam_title']);
    $duration = (int)$_POST['duration_minutes'];
    $instructions = trim($_POST['instructions']);
    
    $sql = "INSERT INTO exam (title, duration_minutes, instructions, status) VALUES (?, ?, ?, 'active')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sis", $exam_title, $duration, $instructions);
    $stmt->execute();
    $exam_id = $conn->insert_id;
    
    // 2. ADD QUESTION (YOUR table structure: exam_id, type, question_text, options)
    $question = trim($_POST['question']);
    $options_json = json_encode([
        trim($_POST['option_a']), 
        trim($_POST['option_b']), 
        trim($_POST['option_c']), 
        trim($_POST['option_d'])
    ]);
    $correct = $_POST['correct_answer'];
    
    $sql = "INSERT INTO questions (exam_id, type, question_text, options, correct_answer) VALUES (?, 'mcq', ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isss", $exam_id, $question, $options_json, $correct);
    
    if ($stmt->execute()) {
        $message = '<div style="background:lightgreen;color:#155724;padding:12px;border-radius:5px;margin-bottom:20px;">✅ Exam "' . $exam_title . '" + Question created! Exam ID: ' . $exam_id . '</div>';
    } else {
        $message = '<div style="background:#f8d7da;color:#721c24;padding:12px;border-radius:5px;margin-bottom:20px;">Error creating question!</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Exam + Question - Admin</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="container" id="signup">
        <h1 class="form-title">📝 Create Complete Exam</h1>
        
        <?php if($message): echo $message; endif; ?>
        
        <form method="post" action="">
            <!-- EXAM FIELDS (YOUR exam table) -->
            <h3 style="color:#667eea;margin:20px 0 10px 0;"><i class="fas fa-file-alt"></i> Exam Details</h3>
            <div class="input-group">
                <i class="fas fa-crown"></i>
                <input type="text" name="exam_title" placeholder="Math Final Exam 2026" value="<?php echo isset($_POST['exam_title'])?$_POST['exam_title']:''; ?>" required>
                <label>Exam Title</label>
            </div>
            <div class="input-group">
                <i class="fas fa-clock"></i>
                <input type="number" name="duration_minutes" placeholder="60" min="10" max="180" value="<?php echo isset($_POST['duration_minutes'])?$_POST['duration_minutes']:''; ?>" required>
                <label>Duration (minutes)</label>
            </div>
            <div class="input-group">
                <i class="fas fa-info-circle"></i>
                <textarea name="instructions" placeholder="Read all questions carefully. No cheating!" rows="3"><?php echo isset($_POST['instructions'])?$_POST['instructions']:''; ?></textarea>
                <label>Instructions</label>
            </div>
            
            <!-- QUESTION FIELDS (YOUR questions table) -->
            <h3 style="color:#667eea;margin:20px 0 10px 0;"><i class="fas fa-question-circle"></i> First Question</h3>
            <div class="input-group">
                <i class="fas fa-question"></i>
                <textarea name="question" placeholder="What is 2+2?" required><?php echo isset($_POST['question'])?$_POST['question']:''; ?></textarea>
                <label>Question</label>
            </div>
            <div class="input-group">
                <i class="fas fa-circle"></i>
                <input type="text" name="option_a" placeholder="A) 3" required>
                <label>Option A</label>
            </div>
            <div class="input-group">
                <i class="fas fa-circle"></i>
                <input type="text" name="option_b" placeholder="B) 4" required>
                <label>Option B</label>
            </div>
            <div class="input-group">
                <i class="fas fa-circle"></i>
                <input type="text" name="option_c" placeholder="C) 5" required>
                <label>Option C</label>
            </div>
            <div class="input-group">
                <i class="fas fa-circle"></i>
                <input type="text" name="option_d" placeholder="D) 6" required>
                <label>Option D</label>
            </div>
            <div class="input-group">
                <i class="fas fa-check-circle"></i>
                <select name="correct_answer" required>
                    <option value="">Select Correct Answer</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
                <label>Correct Answer</label>
            </div>
            
            <input type="submit" class="btn" value="✅ CREATE EXAM + QUESTION" name="create_exam_and_question" style="background:linear-gradient(45deg, #667eea, #764ba2);font-size:16px;">
        </form>
        
        <div class="links" style="margin-top:20px;">
            <a href="admin_dashboard.php" style="color:#667eea;font-weight:bold;"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
