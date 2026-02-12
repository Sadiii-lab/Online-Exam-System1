<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);

$message = "";

if (isset($_POST['signUp'])) {
    $fName = trim($_POST['fName']);
    $lName = trim($_POST['lName']); 
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // VALIDATION CHECKS
    $errors = [];
    
    // First/Last name: string, min 5 chars
    if (!ctype_alpha($fName) || strlen($fName) < 4) {
        $errors[] = "First name must be letters only, minimum 4 characters";
    }
    if (!ctype_alpha($lName) || strlen($lName) < 2) {
        $errors[] = "Last name must be letters only, minimum 2 characters";
    }
    
    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter valid email address";
    }
    
    // Password: 8+ chars, 1 uppercase, 1 number, 1 symbol
    if (strlen($password) < 8) {
        $errors[] = "Password must be at least 8 characters";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $errors[] = "Password must contain 1 uppercase letter";
    } elseif (!preg_match('/[0-9]/', $password)) {
        $errors[] = "Password must contain 1 number";
    } elseif (!preg_match('/[!@#$%^&*]/', $password)) {
        $errors[] = "Password must contain 1 symbol (!@#$%^&*)";
    }
    
    // If no errors, save to DB
    if (empty($errors)) {
        include 'connect.php';
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (firstName, lastName, email, password, role) VALUES (?, ?, ?, ?, 'student')";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $fName, $lName, $email, $hashed_password);
        
        if ($stmt->execute()) {
            $message = '<div style="background:lightgreen;color:#155724;padding:12px;border-radius:5px;margin-bottom:20px;">Registered successfully! <a href="login_form.php" style="color:#0f5132;">Go to Login →</a></div>';
        } else {
            $message = '<div style="background:#f8d7da;color:#721c24;padding:12px;border-radius:5px;margin-bottom:20px;">Email already exists!</div>';
        }
    } else {
        // Show all errors
        $message = '<div style="background:#f8d7da;color:#721c24;padding:12px;border-radius:5px;margin-bottom:20px;">';
        $message .= implode('<br>', $errors);
        $message .= '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>
    <div class="container" id="signup">
        <h1 class="form-title">Register</h1>
        
        <?php if($message): echo $message; endif; ?>
        
        <form method="post" action="">
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="fName" id="fName" placeholder="First Name" value="<?php echo isset($_POST['fName'])?$_POST['fName']:''; ?>" required>
                <label for="fName">First Name</label>
            </div>
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="lName" id="lName" placeholder="Last Name" value="<?php echo isset($_POST['lName'])?$_POST['lName']:''; ?>" required>
                <label for="lName">Last Name</label>
            </div>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" id="email" placeholder="Email" value="<?php echo isset($_POST['email'])?$_POST['email']:''; ?>" required>
                <label for="email">Email</label>
            </div>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="Password" required>
                <label for="password">Password</label>
            </div>
            <input type="submit" class="btn" value="Sign Up" name="signUp">
        </form>
        <p class="or">----------or--------</p>
        <div class="links">
            <p>Already have an account?</p>
            <a href="login_form.php">Sign In</a>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
