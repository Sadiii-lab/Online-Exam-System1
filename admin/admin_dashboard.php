<?php 
session_start(); 
require_once '../connect.php';

if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

// Data fetching
$exams = $conn->query("SELECT * FROM exams ORDER BY created_at DESC");
$exam_count = $exams->num_rows;
$student_count_res = $conn->query("SELECT COUNT(*) as total FROM users WHERE role='student'");
$student_count = ($student_count_res) ? $student_count_res->fetch_assoc()['total'] : 0;

$success_msg = isset($_GET['exam_created']) ? "Confirmed: Exam #" . $_GET['exam_created'] . " has been added." : '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Management Dashboard</title>
    <style>
        :root {
            --primary: #1a1a1a;  /* High contrast black */
            --accent: #8c7355;   /* Deep tan */
            --text-main: #222222; /* Very dark grey for readability */
            --text-muted: #555555;
            --bg-creamy: #fcfaf7; /* Creamy white */
            --sidebar-bg: #f5f0e9; /* Slightly darker cream */
            --white: #ffffff;
        }

        body { 
            font-family: 'Times New Roman', Times, serif; /* High legibility */
            margin: 0; 
            background-color: var(--bg-creamy); 
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Navigation */
        aside {
            width: 260px;
            background: var(--sidebar-bg);
            border-right: 2px solid #e8e2d9;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
        }

        .side-logo { font-size: 24px; font-weight: bold; margin-bottom: 50px; border-bottom: 2px solid var(--accent); padding-bottom: 10px; }
        
        .nav-item { 
            text-decoration: none; 
            color: var(--text-main); 
            font-size: 18px; 
            margin-bottom: 20px; 
            padding: 10px;
            border-radius: 4px;
            transition: 0.2s;
        }
        .nav-item:hover { background: var(--white); color: var(--accent); }
        .nav-item.active { background: var(--accent); color: var(--white); }

        /* Main Content Area */
        main { flex: 1; padding: 40px 60px; }

        .header-row { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 40px; }

        /* Feature Cards (Simple Stats) */
        .feature-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 40px; }
        .simple-card { 
            background: var(--white); 
            padding: 25px; 
            border: 1px solid #e0d9cf;
            box-shadow: 4px 4px 0px #e0d9cf; /* "Hand-drawn" style shadow */
        }
        .simple-card h3 { margin: 0; font-size: 14px; text-transform: uppercase; color: var(--accent); }
        .simple-card p { margin: 10px 0 0; font-size: 32px; font-weight: bold; }

        /* Table Styling */
        .table-container { background: var(--white); border: 1px solid #e0d9cf; padding: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; border-bottom: 2px solid var(--primary); font-size: 16px; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 16px; }

        .btn-add-main { 
            background: var(--primary); color: var(--white); 
            padding: 12px 24px; text-decoration: none; font-weight: bold; 
        }

        .action-link { text-decoration: none; color: var(--accent); font-weight: bold; margin-right: 15px; }
        .action-link.del { color: #8b0000; }

        .status-tag { 
            padding: 4px 8px; border: 1px solid var(--text-main); font-size: 12px; font-weight: bold; 
        }
    </style>
</head>
<body>

<aside>
    <div class="side-logo">Portal Admin</div>
    <a href="admin_dashboard.php" class="nav-item">📋 Exam List</a>
    <a href="manage_students.php" class="nav-item">👥 Student Records</a>
    
    <div style="margin-top: auto;">
        <a href="../logout.php" class="nav-item" style="color: #8b0000;">Logout</a>
    </div>
</aside>

<main>
    <?php if($success_msg): ?>
        <div style="background:#fff; border: 2px solid var(--accent); padding:15px; margin-bottom:20px; font-weight: bold;">
            <?php echo $success_msg; ?>
        </div>
    <?php endif; ?>

    <div class="header-row">
        <div>
            <h1 style="margin:0; font-size: 36px;">Examination Overview</h1>
            <p style="color: var(--text-muted); margin: 5px 0 0;">Manage your academic content and testing modules.</p>
        </div>
        <a href="create_exam.php" class="btn-add-main">+ Create New Exam</a>
    </div>

    <div class="feature-grid">
        <div class="simple-card">
            <h3>Total Exams</h3>
            <p><?php echo $exam_count; ?></p>
        </div>
        <div class="simple-card">
            <h3>Registered Students</h3>
            <p><?php echo $student_count; ?></p>
        </div>
    </div>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Exam Title</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if($exams->num_rows > 0): ?>
                    <?php while($exam = $exams->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($exam['title']); ?></strong><br>
                            <small>ID: #<?php echo $exam['id']; ?></small>
                        </td>
                        <td><span class="status-tag"><?php echo strtoupper($exam['status']); ?></span></td>
                        <td><?php echo date('Y-m-d', strtotime($exam['created_at'])); ?></td>
                        <td>
                            <a href="admin_add_question.php?exam_id=<?php echo $exam['id']; ?>" class="action-link">Edit Questions</a>
                            <a href="javascript:void(0)" onclick="if(confirm('Delete?')) window.location.href='delete_exam.php?id=<?php echo $exam['id']; ?>'" class="action-link del">Delete</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" style="text-align:center; padding: 40px;">No exams found in database.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>

</body>
</html>