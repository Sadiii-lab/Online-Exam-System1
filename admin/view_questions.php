<?php 
session_start(); 
require_once '../connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

$exam_id = $_GET['id'] ?? 0;
if($exam_id == 0) {
    header('Location: dashboard.php');
    exit;
}

// Get exam info
$stmt = $conn->prepare("SELECT title FROM exams WHERE id = ?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$exam = $stmt->get_result()->fetch_assoc();

// Handle actions
if(isset($_POST['delete_question'])) {
    $question_id = $_POST['question_id'];
    $stmt = $conn->prepare("DELETE FROM questions WHERE id = ? AND exam_id = ?");
    $stmt->bind_param("ii", $question_id, $exam_id);
    $stmt->execute();
    $success = "Question deleted!";
}

if(isset($_POST['update_question'])) {
    $question_id = $_POST['question_id'];
    $question_text = $_POST['question_text'];
    $options = $_POST['option_a'].','.$_POST['option_b'].','.$_POST['option_c'].','.$_POST['option_d'];
    $correct_answer = $_POST['correct_answer'];
    
    $stmt = $conn->prepare("UPDATE questions SET question_text = ?, options = ?, correct_answer = ? WHERE id = ? AND exam_id = ?");
    $stmt->bind_param("sssii", $question_text, $options, $correct_answer, $question_id, $exam_id);
    if($stmt->execute()) {
        $success = "Question updated!";
    } else {
        $error = "Update failed!";
    }
}

// Get all questions for this exam
$stmt = $conn->prepare("SELECT * FROM questions WHERE exam_id = ? ORDER BY id");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$questions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Questions - <?php echo htmlspecialchars($exam['title']); ?></title>
    <style>
        body { font-family: Arial; max-width: 1000px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .header { background: linear-gradient(135deg, #2196F3, #21CBF3); color: white; padding: 25px; border-radius: 15px; text-align: center; margin-bottom: 30px; }
        .question-item { background: white; padding: 25px; margin-bottom: 20px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .question-text { font-size: 18px; font-weight: bold; color: #333; margin-bottom: 15px; }
        .options { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 15px 0; }
        .option-input { padding: 10px; border: 2px solid #ddd; border-radius: 6px; width: 100%; box-sizing: border-box; }
        .correct-answer { display: flex; align-items: center; gap: 10px; margin: 15px 0; }
        .btn { padding: 10px 20px; border: none; border-radius: 6px; cursor: pointer; text-decoration: none; display: inline-block; margin: 5px; }
        .btn-primary { background: #2196F3; color: white; }
        .btn-danger { background: #f44336; color: white; }
        .btn-success { background: #4CAF50; color: white; }
        .message { padding: 15px; border-radius: 8px; margin: 20px 0; }
        .success { background: #E8F5E8; color: #2E7D32; border-left: 4px solid #4CAF50; }
        .error { background: #FFEBEE; color: #D32F2F; border-left: 4px solid #f44336; }
    </style>
</head>
<body>
    <div class="header">
        <h1>📝 Manage Questions</h1>
        <h2><?php echo htmlspecialchars($exam['title']); ?></h2>
        <a href="dashboard.php" class="btn btn-primary">← Back to Dashboard</a>
    </div>

    <?php if(isset($success)): ?>
        <div class="message success">✅ <?php echo $success; ?></div>
    <?php endif; ?>
    
    <?php if(isset($error)): ?>
        <div class="message error">❌ <?php echo $error; ?></div>
    <?php endif; ?>

    <div style="background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-bottom: 30px;">
        <h3>Total Questions: <?php echo count($questions); ?></h3>
    </div>

    <?php if(empty($questions)): ?>
        <div style="text-align: center; padding: 50px; background: white; border-radius: 12px;">
            <h3>No questions yet!</h3>
            <p>Add questions manually or create new ones.</p>
        </div>
    <?php else: ?>
        <?php foreach($questions as $q): ?>
            <div class="question-item">
                <form method="POST">
                    <input type="hidden" name="question_id" value="<?php echo $q['id']; ?>">
                    
                    <div class="question-text">
                        <textarea name="question_text" style="width: 100%; padding: 12px; border: 2px solid #ddd; border-radius: 8px; font-size: 16px; min-height: 80px; resize: vertical;" required><?php echo htmlspecialchars($q['question_text']); ?></textarea>
                    </div>
                    
                    <div class="options">
                        <?php $options = explode(',', $q['options']); ?>
                        <div>
                            <label>A <input type="text" class="option-input" name="option_a" value="<?php echo htmlspecialchars($options[0] ?? ''); ?>" required></label>
                            <label>B <input type="text" class="option-input" name="option_b" value="<?php echo htmlspecialchars($options[1] ?? ''); ?>" required></label>
                        </div>
                        <div>
                            <label>C <input type="text" class="option-input" name="option_c" value="<?php echo htmlspecialchars($options[2] ?? ''); ?>" required></label>
                            <label>D <input type="text" class="option-input" name="option_d" value="<?php echo htmlspecialchars($options[3] ?? ''); ?>" required></label>
                        </div>
                    </div>
                    
                    <div class="correct-answer">
                        <label>Correct Answer:</label>
                        <select name="correct_answer" style="padding: 10px; border: 2px solid #2196F3; border-radius: 6px; font-size: 16px;">
                            <option value="A" <?php echo $q['correct_answer']=='A'?'selected':''; ?>>A</option>
                            <option value="B" <?php echo $q['correct_answer']=='B'?'selected':''; ?>>B</option>
                            <option value="C" <?php echo $q['correct_answer']=='C'?'selected':''; ?>>C</option>
                            <option value="D" <?php echo $q['correct_answer']=='D'?'selected':''; ?>>D</option>
                        </select>
                    </div>
                    
                    <div style="text-align: right;">
                        <button type="submit" name="update_question" class="btn btn-success">💾 Update Question</button>
                        <button type="submit" name="delete_question" class="btn btn-danger" onclick="return confirm('Delete this question?')">🗑️ Delete</button>
                    </div>
                </form>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
