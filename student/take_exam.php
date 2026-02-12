<?php
session_start();
require_once '../connect.php';

// 1. Security Check: Ensure user is logged in
if(!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$exam_id = $_GET['id'] ?? 0;
$student_id = $_SESSION['user_id'];
$show_result = false;
$score = 0;
$total_questions = 0;

// 2. Fetch Exam Details (Title and Duration)
$exam_info_stmt = $conn->prepare("SELECT title, duration_minutes FROM exams WHERE id = ?");
$exam_info_stmt->bind_param("i", $exam_id);
$exam_info_stmt->execute();
$exam_info = $exam_info_stmt->get_result()->fetch_assoc();

if (!$exam_info) {
    die("Exam not found.");
}

$duration_minutes = $exam_info['duration_minutes'] ?? 10; 

// --- STEP A: SUBMISSION LOGIC ---
if (isset($_POST['submit_exam'])) {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'ans_') === 0) {
            $total_questions++;
            $question_id = str_replace('ans_', '', $key);
            $selected_answer = strtoupper($value);

            $stmt = $conn->prepare("SELECT correct_answer FROM questions WHERE id = ?");
            $stmt->bind_param("i", $question_id);
            $stmt->execute();
            $result = $stmt->get_result()->fetch_assoc();

            if ($result && $result['correct_answer'] == $selected_answer) {
                $score++;
            }
        }
    }
    
    // Save Result to Database
    $stmt = $conn->prepare("INSERT INTO results (exam_id, student_id, score, total_marks) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiii", $exam_id, $student_id, $score, $total_questions);
    $stmt->execute();

    $show_result = true;
}

// --- STEP B: FETCH QUESTIONS ---
$stmt = $conn->prepare("SELECT * FROM questions WHERE exam_id = ?");
$stmt->bind_param("i", $exam_id);
$stmt->execute();
$questions = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($exam_info['title']); ?> | Assessment</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            font-family: 'DM Sans', sans-serif; 
            background: #F9F8F3; 
            color: #3D3D3D; 
            margin: 0; padding: 40px 20px;
            line-height: 1.6;
        }
        .container { max-width: 850px; margin: 0 auto; }

        /* Floating Timer */
        #timer-box {
            position: fixed;
            top: 30px;
            right: 40px;
            background: #FFFFFF;
            padding: 15px 25px;
            border-radius: 16px;
            border: 1px solid #F1EFE7;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            text-align: center;
            z-index: 1000;
        }
        #timer-display { font-size: 26px; font-weight: 700; color: #3D3D3D; font-variant-numeric: tabular-nums; }
        .timer-label { font-size: 10px; text-transform: uppercase; color: #8E8B82; font-weight: 700; letter-spacing: 1px; }

        /* Instructions */
        .instruction-card {
            background: #FFFFFF;
            padding: 30px;
            border-radius: 24px;
            border: 1px solid #F1EFE7;
            margin-bottom: 40px;
        }
        .instruction-card h3 { margin-top: 0; color: #D4AF37; font-size: 20px; }
        .instruction-card ul { padding-left: 20px; margin-bottom: 0; }
        .instruction-card li { color: #8E8B82; font-size: 14px; margin-bottom: 8px; }

        /* Questions */
        .question-card { 
            background: #FFFFFF; 
            padding: 40px; 
            border-radius: 24px; 
            margin-bottom: 30px; 
            border: 1px solid #F1EFE7;
            box-shadow: 0 4px 12px rgba(0,0,0,0.01);
        }
        .q-text { font-weight: 700; font-size: 19px; margin-bottom: 25px; }

        .options-list { display: flex; flex-direction: column; gap: 14px; }
        .option-item {
            display: flex;
            align-items: center;
            padding: 20px;
            border: 1px solid #F1EFE7;
            border-radius: 14px;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .option-item:hover { background: #FDFDFB; border-color: #D4AF37; }
        input[type="radio"] { 
            margin-right: 15px; 
            accent-color: #D4AF37; 
            transform: scale(1.4); 
            cursor: pointer;
        }

        /* Buttons */
        .btn-submit {
            width: 100%;
            padding: 22px;
            background: #3D3D3D;
            color: white;
            border: none;
            border-radius: 18px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 20px;
        }
        .btn-submit:hover { background: #D4AF37; transform: translateY(-2px); }

        /* Results View */
        .result-card {
            background: white;
            padding: 60px 40px;
            border-radius: 30px;
            text-align: center;
            border: 1px solid #F1EFE7;
            max-width: 500px;
            margin: 0 auto;
        }
        .score-circle {
            width: 120px; height: 120px;
            background: #F9F8F3;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 30px auto;
            font-size: 32px;
            font-weight: 800;
            color: #D4AF37;
            border: 4px solid #F1EFE7;
        }
    </style>
</head>
<body oncontextmenu="return false;">

<div class="container">

    <?php if ($show_result): ?>
        <div class="result-card">
            <h1 style="margin:0;">Assessment Done.</h1>
            <p style="color: #8E8B82;">Here is your performance summary</p>
            
            <div class="score-circle">
                <?php echo ($total_questions > 0) ? round(($score/$total_questions)*100) : 0; ?>%
            </div>
            
            <p style="font-size: 18px; margin-bottom: 40px;">
                You got <b><?php echo $score; ?></b> out of <b><?php echo $total_questions; ?></b> correct.
            </p>
            
            <a href="dashboard.php" class="btn-submit" style="text-decoration: none; display: block;">Back to Dashboard</a>
        </div>
        <script>document.getElementById('timer-box').style.display = 'none';</script>

    <?php else: ?>

        <div id="timer-box">
            <div class="timer-label">Remaining</div>
            <div id="timer-display">00:00</div>
        </div>

        <header style="margin-bottom: 50px;">
            <h1 style="font-size: 36px; margin-bottom: 10px;"><?php echo htmlspecialchars($exam_info['title']); ?></h1>
            <div style="display: flex; gap: 20px; color: #8E8B82; font-weight: 600; font-size: 14px;">
                <span><i class="far fa-clock"></i> <?php echo $duration_minutes; ?> Minutes</span>
                <span><i class="far fa-file-alt"></i> <?php echo count($questions); ?> Questions</span>
            </div>
        </header>

        <div class="instruction-card">
            <h3><i class="fas fa-scroll"></i> Exam Rules</h3>
            <ul>
                <li>Please attempt all questions. There is no penalty for incorrect answers.</li>
                <li>The timer will auto-submit your exam once it reaches 00:00.</li>
                <li>Do not switch tabs or refresh the page, as your progress may be lost.</li>
            </ul>
        </div>

        <form method="POST" id="examForm" onsubmit="return confirmSubmission();">
            <?php foreach($questions as $index => $q): ?>
                <div class="question-card">
                    <div class="q-text">
                        <span style="color: #D4AF37; margin-right: 10px;"><?php echo $index+1; ?>.</span>
                        <?php echo htmlspecialchars($q['question_text']); ?>
                    </div>

                    <div class="options-list">
                        <?php 
                        $db_options = explode('|', $q['options']); 
                        $labels = ['A', 'B', 'C', 'D'];
                        foreach($labels as $i => $letter): 
                            if(isset($db_options[$i]) && trim($db_options[$i]) !== ''): 
                        ?>
                            <label class="option-item">
                                <input type="radio" name="ans_<?php echo $q['id']; ?>" value="<?php echo $letter; ?>" required>
                                <span style="font-weight: 700; width: 30px;"><?php echo $letter; ?>.</span> 
                                <?php echo htmlspecialchars(trim($db_options[$i])); ?>
                            </label>
                        <?php endif; endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <button type="submit" name="submit_exam" class="btn-submit">
                Complete and Submit
            </button>
        </form>
    <?php endif; ?>

</div>



<script>
    // 1. TIMER LOGIC
    let timeInMinutes = <?php echo $duration_minutes; ?>;
    let timeInSeconds = timeInMinutes * 60;
    const display = document.querySelector('#timer-display');
    let autoSubmitting = false;

    function startTimer() {
        const timerInterval = setInterval(function () {
            let minutes = Math.floor(timeInSeconds / 60);
            let seconds = timeInSeconds % 60;

            minutes = minutes < 10 ? '0' + minutes : minutes;
            seconds = seconds < 10 ? '0' + seconds : seconds;

            display.textContent = minutes + ":" + seconds;

            // Danger warning color (less than 1 min)
            if (timeInSeconds <= 60) {
                display.style.color = "#E57373";
            }

            if (--timeInSeconds < 0) {
                clearInterval(timerInterval);
                autoSubmitting = true; 
                alert("Your time is up. We are saving your results now.");
                document.getElementById('examForm').submit();
            }
        }, 1000);
    }

    // 2. CONFIRMATION LOGIC
    function confirmSubmission() {
        if (autoSubmitting) return true;
        return confirm("Ready to submit? Please double check your answers before clicking OK.");
    }

    // Initialize timer if form exists
    if (document.getElementById('examForm')) {
        startTimer();
    }
</script>

</body>
</html>