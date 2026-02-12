<?php
session_start();
require_once 'connect.php';

if (isset($_POST['signUp'])) {
    $firstName = trim($_POST['fName'] ?? '');
    $lastName = trim($_POST['lName'] ?? '');
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // FIELD-SPECIFIC VALIDATION (no page redirect)
    $firstNameError = '';
    $lastNameError = '';
    $emailError = '';
    $passwordError = '';
    
    if (empty($firstName)) {
        $firstNameError = 'Required!';
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $firstName)) {
        $firstNameError = 'Letters only!';
    } elseif (strlen($firstName) < 2) {
        $firstNameError = 'Min 2 chars!';
    }
    
    if (empty($lastName)) {
        $lastNameError = 'Required!';
    } elseif (!preg_match("/^[a-zA-Z ]*$/", $lastName)) {
        $lastNameError = 'Letters only!';
    } elseif (strlen($lastName) < 2) {
        $lastNameError = 'Min 2 chars!';
    }
    
    if (empty($email)) {
        $emailError = 'Required!';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $emailError = 'Invalid format!';
    } else {
        $stmt = $conn->prepare("SELECT COUNT(*) as count FROM users WHERE LOWER(email) = LOWER(?)");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $count = $result->fetch_assoc()['count'];
        if ($count > 0) $emailError = 'Email exists!';
    }
    
    if (empty($password)) {
        $passwordError = 'Required!';
    }
    
    // ONLY PROCESS IF ALL VALID
    if (empty($firstNameError) && empty($lastNameError) && empty($emailError) && empty($passwordError)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (firstName, lastName, email, password, role) VALUES (?, ?, ?, ?, 'student')");
        $stmt->bind_param("ssss", $firstName, $lastName, $email, $hashedPassword);
        
        if ($stmt->execute()) {
            $success = "Registered successfully! Please login.";
        } else {
            $error = "Registration failed!";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
    <h2>Student Registration</h2>
    
    <?php if(isset($error)): ?>
        <div style="color:red; background:#fee; padding:15px; border:1px solid red; margin:20px 0;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <?php if(isset($success)): ?>
        <div style="color:green; background:#efe; padding:15px; border:1px solid green; margin:20px 0;">
            <?php echo $success; ?>
            <a href="login.php">Go to Login →</a>
        </div>
    <?php endif; ?>

    <form method="POST">
        <div style="margin-bottom: 15px;">
            First Name: 
            <input type="text" name="fName" value="<?php echo $_POST['fName']??''; ?>" required>
            <?php if(isset($_POST['signUp']) && !empty($firstNameError)) echo '<span style="color:red;">'.$firstNameError.'</span>'; ?>
        </div>
        
        <div style="margin-bottom: 15px;">
            Last Name: 
            <input type="text" name="lName" value="<?php echo $_POST['lName']??''; ?>" required>
            <?php if(isset($_POST['signUp']) && !empty($lastNameError)) echo '<span style="color:red;">'.$lastNameError.'</span>'; ?>
        </div>
        
        <div style="margin-bottom: 15px;">
            Email: 
            <input type="email" name="email" value="<?php echo $_POST['email']??''; ?>" required>
            <?php if(isset($_POST['signUp']) && !empty($emailError)) echo '<span style="color:red;">'.$emailError.'</span>'; ?>
        </div>
        
        <div style="margin-bottom: 15px;">
            Password: 
            <input type="password" name="password" required>
            <?php if(isset($_POST['signUp']) && !empty($passwordError)) echo '<span style="color:red;">'.$passwordError.'</span>'; ?>
        </div>
        
        <button type="submit" name="signUp">Sign Up</button>
    </form>

    <p><a href="login.php">Already have account? Login</a></p>
</body>
</html>
