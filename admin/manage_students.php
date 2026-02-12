<?php 
session_start(); 
require_once '../connect.php';

// Security check: Only Admins allowed
if(!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit;
}

/** * This query pulls from the 'results' table as per your screenshot.
 * It joins 'users' to 'results' using 'student_id'.
 */
$query = "SELECT 
            CONCAT(users.firstName, ' ', users.lastName) AS full_name, 
            users.email,
            exams.title AS exam_name, 
            results.score,
            results.total_marks,
            results.completed_at 
          FROM users 
          LEFT JOIN results ON users.id = results.student_id 
          LEFT JOIN exams ON results.exam_id = exams.id 
          WHERE users.role = 'student'
          ORDER BY results.completed_at DESC";

$results = $conn->query($query);

// Error catch if a column is still mismatched
if (!$results) {
    die("Database Query Error: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Student Performance</title>
    <style>
        :root {
            --primary: #1a1a1a;
            --accent: #8c7355;
            --bg: #fcfaf7;
            --sidebar: #f5f0e9;
            --white: #ffffff;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            background-color: var(--bg);
            color: var(--primary);
            margin: 0;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styling */
        aside {
            width: 240px;
            background: var(--sidebar);
            border-right: 2px solid #e8e2d9;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
        }
        .side-logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 50px;
            border-bottom: 2px solid var(--primary);
            padding-bottom: 10px;
        }
        .nav-item {
            text-decoration: none;
            color: var(--primary);
            font-size: 18px;
            margin-bottom: 15px;
            padding: 12px;
            border: 1px solid transparent;
            display: block;
        }
        .nav-item.active {
            background: var(--white);
            border: 2px solid var(--primary);
            font-weight: bold;
        }

        /* Main Content Styling */
        main {
            flex: 1;
            padding: 60px;
        }
        .header-box {
            border-bottom: 3px solid var(--primary);
            margin-bottom: 40px;
            padding-bottom: 10px;
        }
        
        /* Table Styling */
        table {
            width: 100%;
            border-collapse: collapse;
            background: var(--white);
            border: 2px solid var(--primary);
        }
        th {
            background: var(--primary);
            color: var(--white);
            padding: 15px;
            text-align: left;
            text-transform: uppercase;
            font-size: 14px;
            letter-spacing: 1px;
        }
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            font-size: 16px;
        }
        tr:hover {
            background-color: #f9f6f2;
        }
        .status-badge {
            font-size: 12px;
            padding: 4px 8px;
            background: #eee;
            border-radius: 4px;
            color: #666;
        }
    </style>
</head>
<body>

<aside>
    <div class="side-logo">ADMIN PORTAL</div>
    <a href="admin_dashboard.php" class="nav-item">📋 Exam List</a>
    <a href="manage_students.php" class="nav-item active">👥 Student Records</a>
    <div style="margin-top: auto;">
        <a href="../logout.php" class="nav-item" style="color: #8b0000;">Logout</a>
    </div>
</aside>

<main>
    <div class="header-box">
        <h1 style="margin:0; font-size: 32px;">Student Performance Tracker</h1>
    </div>

    <table>
        <thead>
            <tr>
                <th>Full Name</th>
                <th>Email Address</th>
                <th>Exam Title</th>
                <th>Score Achieved</th>
                <th>Date Completed</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($results->num_rows > 0): ?>
                <?php while($row = $results->fetch_assoc()): ?>
                <tr>
                    <td><strong><?php echo htmlspecialchars($row['full_name']); ?></strong></td>
                    <td><?php echo htmlspecialchars($row['email']); ?></td>
                    <td><?php echo $row['exam_name'] ?? '<span class="status-badge">NOT ATTEMPTED</span>'; ?></td>
                    <td style="font-weight:bold; color: var(--accent);">
                        <?php 
                            if(isset($row['score'])) {
                                echo $row['score'] . " / " . $row['total_marks'];
                            } else {
                                echo "-";
                            }
                        ?>
                    </td>
                    <td>
                        <?php 
                            echo ($row['completed_at']) 
                            ? date('M d, Y | H:i', strtotime($row['completed_at'])) 
                            : "-"; 
                        ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="text-align:center; padding: 40px; color: #999;">
                        No student records found in the system.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</main>

</body>
</html>