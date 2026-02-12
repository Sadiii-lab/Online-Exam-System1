<?php 
session_start(); 
require_once '../connect.php';

// 1. Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'student') {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

// 2. Fetch Student Profile Data
$user_query = $conn->query("SELECT * FROM users WHERE id = $user_id");
$user_data = $user_query->fetch_assoc();

// 3. Fetch Available Exams
$available_exams = [];
$exam_query = "SELECT e.*, (SELECT COUNT(*) FROM questions WHERE exam_id = e.id) as question_count 
               FROM exams e WHERE status = 'active' ORDER BY e.created_at DESC";
$res1 = $conn->query($exam_query);
if ($res1) {
    $available_exams = $res1->fetch_all(MYSQLI_ASSOC);
}

// 4. Fetch Results for Growth Analytics
$results = [];
$results_query = "SELECT r.*, e.title FROM results r 
                  JOIN exams e ON r.exam_id = e.id 
                  WHERE r.student_id = $user_id ORDER BY r.completed_at DESC LIMIT 5";
$res2 = $conn->query($results_query);
if ($res2) {
    $results = $res2->fetch_all(MYSQLI_ASSOC);
}

// 5. Calculate Stats
$avg_score = 0;
if (count($results) > 0) {
    $total_score = array_sum(array_column($results, 'score'));
    $avg_score = round($total_score / count($results));
}

$hour = date('H');
$greeting = ($hour < 12) ? "Good Morning" : (($hour < 17) ? "Good Afternoon" : "Good Evening");
$first_initial = strtoupper(substr($user_data['firstName'] ?? 'S', 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal | EXAM.IO</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
    
    <style>
        body { 
            margin: 0; 
            font-family: 'DM Sans', sans-serif; 
            background-color: #F9F8F3; /* Cream Background */
            color: #3D3D3D; 
            display: flex; 
        }

        /* SIDEBAR */
        .sidebar { 
            width: 260px; 
            height: 100vh; 
            background: #FFFFFF; 
            position: fixed; 
            display: flex; 
            flex-direction: column; 
            border-right: 2px solid #F1EFE7;
        }

        .sidebar-header { 
            padding: 40px 30px; 
            font-size: 1.4rem; 
            font-weight: 800; 
            color: #3D3D3D; 
            letter-spacing: -1px;
        }
        .sidebar-header span { color: #D4AF37; }

        .nav-links { flex-grow: 1; padding: 10px 20px; }
        .nav-item { 
            padding: 14px 20px; 
            display: flex; 
            align-items: center; 
            text-decoration: none; 
            color: #8E8B82; 
            transition: 0.3s; 
            gap: 15px; 
            border-radius: 12px; 
            margin-bottom: 5px; 
            font-weight: 600;
        }
        .nav-item:hover, .nav-item.active { 
            background: #F9F8F3; 
            color: #D4AF37; 
        }

        /* MAIN CONTENT */
        .main-content { 
            margin-left: 260px; 
            flex-grow: 1; 
            padding: 50px; 
        }

        .section-header { margin-bottom: 40px; }
        
        .section-card { 
            background: #FFFFFF; 
            padding: 30px; 
            border-radius: 20px; 
            border: 1px solid #F1EFE7; 
            margin-bottom: 30px;
        }

        /* EXAM CARDS */
        .exam-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 20px; 
        }
        .exam-card { 
            background: #FFFFFF; 
            padding: 25px; 
            border-radius: 20px; 
            border: 1px solid #F1EFE7;
            transition: 0.3s;
        }
        .exam-card:hover { border-color: #D4AF37; transform: translateY(-3px); }

        /* GROWTH BAR */
        .growth-bar-bg { 
            width: 100%; 
            height: 12px; 
            background: #F1EFE7; 
            border-radius: 10px; 
            margin: 20px 0; 
            overflow: hidden; 
        }
        .growth-bar-fill { 
            height: 100%; 
            background: #D4AF37; 
            border-radius: 10px; 
            transition: 1s ease-out; 
        }

        /* PROFILE INITIAL */
        .profile-row { display: flex; align-items: center; gap: 20px; }
        .initial-avatar {
            width: 65px;
            height: 65px;
            background-color: #D4AF37;
            color: #FFFFFF;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 26px;
            font-weight: 700;
        }

        .btn-action { 
            display: inline-block; 
            padding: 12px 24px; 
            background: #3D3D3D; 
            color: #FFF; 
            text-decoration: none; 
            border-radius: 10px; 
            font-weight: 600; 
            margin-top: 15px;
            font-size: 14px;
        }
        .btn-action:hover { background: #D4AF37; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <div class="sidebar-header">EXAM<span>.</span>IO</div>
        
        <nav class="nav-links">
            <a href="#dashboard" class="nav-item active"><i class="fas fa-th-large"></i> Dashboard</a>
            <a href="#growth" class="nav-item"><i class="fas fa-chart-line"></i> My Growth</a>
            <a href="#profile" class="nav-item"><i class="fas fa-user"></i> Profile</a>
        </nav>

        <div style="padding: 30px; border-top: 1px solid #F1EFE7;">
            <a href="../logout.php" style="text-decoration:none; color: #E57373; font-weight:700;">
                <i class="fas fa-power-off"></i> Logout
            </a>
        </div>
    </aside>

    <main class="main-content">
        
        <section id="dashboard">
            <div class="section-header">
                <h1 style="margin:0; font-size: 32px;"><?php echo $greeting; ?>, <?php echo htmlspecialchars($user_data['firstName'] ?? 'Student'); ?>!</h1>
                <p style="color:#8E8B82; margin-top:5px;">Ready for your next challenge?</p>
            </div>

            <h2 style="font-size: 20px; margin-bottom: 20px;">Open Examinations</h2>
            <div class="exam-grid">
                <?php if(empty($available_exams)): ?>
                    <p>No exams available right now.</p>
                <?php else: foreach($available_exams as $exam): ?>
                    <div class="exam-card">
                        <div style="display:flex; justify-content: space-between; margin-bottom: 10px;">
                            <span style="font-weight:700; font-size: 18px;"><?php echo htmlspecialchars($exam['title']); ?></span>
                            <span style="color:#D4AF37; font-weight:700; font-size: 13px;"><?php echo $exam['duration_minutes']; ?>m</span>
                        </div>
                        <p style="color:#8E8B82; font-size: 14px; margin-bottom: 20px;">Total Questions: <?php echo $exam['question_count']; ?></p>
                        <a href="take_exam.php?id=<?php echo $exam['id']; ?>" class="btn-action">Start Exam</a>
                    </div>
                <?php endforeach; endif; ?>
            </div>
        </section>

        <section id="growth" style="margin-top: 60px;">
            <div class="section-card">
                <h2 style="margin-top:0; font-size: 22px;"><i class="fas fa-chart-line" style="margin-right:10px; color:#D4AF37;"></i> My Growth</h2>
                <p style="color:#8E8B82; font-size: 14px;">Your average score across all completed examinations.</p>
                
                <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-top: 30px;">
                    <span style="font-size: 48px; font-weight: 800;"><?php echo $avg_score; ?>%</span>
                    <span style="color:#8E8B82; font-size: 14px; margin-bottom: 10px;">Average Score</span>
                </div>
                
                <div class="growth-bar-bg">
                    <div class="growth-bar-fill" style="width: <?php echo $avg_score; ?>%;"></div>
                </div>
                <p style="font-size: 13px; color:#8E8B82;">Keep practicing to reach 100%!</p>
            </div>
        </section>

        <section id="profile" style="margin-top: 60px;">
            <h2 style="font-size: 22px; margin-bottom: 20px;">My Profile</h2>
            <div class="section-card">
                <div class="profile-row">
                    <div class="initial-avatar"><?php echo $first_initial; ?></div>
                    <div>
                        <h3 style="margin:0; font-size: 20px;"><?php echo htmlspecialchars(($user_data['firstName'] ?? '') . ' ' . ($user_data['lastName'] ?? '')); ?></h3>
                        <p style="margin:0; color:#8E8B82;"><?php echo htmlspecialchars($user_data['email'] ?? ''); ?></p>
                    </div>
                </div>
                
                <hr style="border:0; border-top: 1px solid #F1EFE7; margin: 30px 0;">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
                    <div>
                        <label style="color:#8E8B82; font-size: 12px; font-weight: 700; text-transform: uppercase;">Student ID</label>
                        <p style="margin:5px 0; font-weight: 700;">#<?php echo $user_id; ?></p>
                    </div>
                    <div>
                        <label style="color:#8E8B82; font-size: 12px; font-weight: 700; text-transform: uppercase;">Account Role</label>
                        <p style="margin:5px 0; font-weight: 700; text-transform: capitalize;"><?php echo htmlspecialchars($user_data['role'] ?? 'Student'); ?></p>
                    </div>
                    <div>
                        <label style="color:#8E8B82; font-size: 12px; font-weight: 700; text-transform: uppercase;">Member Since</label>
                        <p style="margin:5px 0; font-weight: 700;"><?php echo date('F Y', strtotime($user_data['created_at'] ?? 'now')); ?></p>
                    </div>
                </div>
            </div>
        </section>

    </main>

</body>
</html>