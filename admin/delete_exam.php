    <?php
    session_start();
    //if(!isset($_SESSION['admin_id'])) {
    //  header("Location: admin_login.php");
        //exit();
    //}

    if(isset($_GET['id'])) {
        $exam_id = $_GET['id'];
        
        // Database connection
        $conn = new mysqli("localhost", "root", "", "login");
        
        // Delete exam
        $sql = "DELETE FROM exams WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $exam_id);
        $stmt->execute();
        
        $stmt->close();
        $conn->close();
        
        // Redirect back to dashboard
        header("Location: admin_dashboard.php?deleted=1");
        exit();
    }
    ?>
