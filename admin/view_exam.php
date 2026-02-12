<?php 
session_start(); 
require_once '../connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin' || !isset($_GET['id'])) {
    header('Location: admin_dashboard.php');
    exit;
}

$exam_id = $_GET['id'];

// Get Exam Details
$exam_stmt = $conn->prepare("SELECT * FROM exams WHERE id = ?");
$exam_stmt->bind_param("i", $exam_id);
$exam_stmt->execute();
$exam = $exam_stmt->get_result()->fetch_assoc();

// Get All Questions for this Exam
$q_stmt = $conn->prepare("SELECT * FROM questions WHERE exam_id = ?");
$q_stmt->bind_param("i", $exam_id);
$q_stmt->execute();
$questions = $q_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Exam - <?php echo $exam['title']; ?></title>
    <style>
        :root { --primary: #1a1a1a; --accent: #8c7355; --bg: #fcfaf7; --sidebar: #f5f0e9; --white: #ffffff; }
        body { font-family: 'Times New Roman', Times, serif; background-color: var(--bg); color: var(--primary); margin: 0; display: flex; }
        aside { width: 240px; background: var(--sidebar); border-right: 2px solid #e8e2d9; min-height: 100vh; padding: 40px 20px; }
        main { flex: 1; padding: 60px; }
        .nav-item { text-decoration: none; color: var(--primary); font-size: 18px; display: block; margin-bottom: 15px; padding: 12px; }
        
        .question-box { background: var(--white); border: 2px solid var(--primary); padding: 25px; margin-bottom: 30px; position: relative; }
        .q-number { position: absolute; top: -15px; left: 20px; background: var(--primary); color: white; padding: 2px 10px; font-weight: bold; }
        .option { padding: 8px; margin: 5px 0; border: 1px dashed #ccc; }
        .correct { border: 2px solid green; background: #f0fff0; font-weight: bold; }
    </style>
</head>
<body>

<aside>
    <div style="font-weight: bold; font-size: 22px; margin-bottom: 40px;">ADMIN</div>
    <a href="admin_dashboard.php" class="nav-item">📋 Back to Exams</a>
    <a href="manage_students.php" class="nav-item">📊 Student Marks</a>
</aside>

<main>
    <h1 style="font-size: 38px; margin-bottom: 10px;"><?php echo htmlspecialchars($exam['title']); ?></h1>
    <p style="margin-bottom: 40px; color: var(--accent);">Status: <?php echo strtoupper($exam['status']); ?> | Questions: <?php echo $questions->num_rows; ?></p>

    <?php $i = 1; while($q = $questions->fetch_assoc()): ?>
        <div class="question-box">
            <span class="q-number">Question <?php echo $i++; ?></span>
            <p style="font-size: 18px; font-weight: bold;"><?php echo htmlspecialchars($q['question_text']); ?></p>
            
            <div class="option <?php echo ($q['correct_option'] == 'A') ? 'correct' : ''; ?>">A) <?php echo htmlspecialchars($q['option_a']); ?></div>
            <div class="option <?php echo ($q['correct_option'] == 'B') ? 'correct' : ''; ?>">B) <?php echo htmlspecialchars($q['option_b']); ?></div>
            <div class="option <?php echo ($q['correct_option'] == 'C') ? 'correct' : ''; ?>">C) <?php echo htmlspecialchars($q['option_c']); ?></div>
            <div class="option <?php echo ($q['correct_option'] == 'D') ? 'correct' : ''; ?>">D) <?php echo htmlspecialchars($q['option_d']); ?></div>
        </div>
    <?php endwhile; ?>
</main>

</body>
</html>