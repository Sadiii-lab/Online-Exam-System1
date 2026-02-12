<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);


session_start();
if (isset($_POST['signIn'])) {
    include 'connect.php';
    
    $email = mysqli_real_escape_string($conn, $_POST['email']);  // ← $conn (not $connection)
    $password = $_POST['password'];
    
    $query = "SELECT id, email, password, role FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $query);  // ← $conn
    $user = mysqli_fetch_assoc($result);
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['last_activity'] = time();
        
        if ($_SESSION['role'] == 'admin') {
            header('Location: admin/admin_dashboard.php');
        } else {
            header('Location: student/dashboard.php');
        }
        exit();
    } else {
        $error = "Invalid email or password";
    }
}


?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body style="max-width:400px; margin:50px auto; font-family:Arial;">
    <h1>🔐 Login</h1>
    
    <?php if(isset($error)): ?>
        <div style="color:red; background:#ffebee; padding:10px; margin:10px 0; border-left:4px solid red;">
            ❌ <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST">
        <div style="margin-bottom:15px;">
            <input type="email" name="email" placeholder="admin@admin.com" 
                   value="<?php echo $_POST['email']??''; ?>" 
                   style="width:100%; padding:12px; border:1px solid #ddd;" required>
        </div>
        <div style="margin-bottom:20px;">
            <input type="password" name="password" placeholder="admin123" 
                   style="width:100%; padding:12px; border:1px solid #ddd;" required>
        </div>
        <button type="submit" name="signIn" style="width:100%; padding:15px; background:#4CAF50; color:white; border:none; font-size:16px;">
            LOGIN
        </button>
    </form>
    
    <p style="margin-top:20px; text-align:center; font-size:14px;">
        <strong>Admin:</strong> admin@admin.com / admin123<br>
        <strong>Student:</strong> student@test.com / 123456
    </p>
</body>
</html>

