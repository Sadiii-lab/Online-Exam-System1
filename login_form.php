<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sign In</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body>

<div class="container">
    <h1 class="form-title">Sign In</h1>

    <form method="post" action="login.php">

        <div class="input-group">
            <i class="fas fa-envelope"></i>
            <input type="email" name="email" placeholder="Email" required>
            <label>Email</label>
        </div>

        <div class="input-group">
            <i class="fas fa-lock"></i>
            <input type="password" name="password" placeholder="Password" required>
            <label>Password</label>
        </div>

        <p class="recover">
            <a href="#">Recover Password</a>
        </p>

        <input type="submit" class="btn" value="Sign In" name="signIn">
    </form>

    <!-- MOVE HERE -->
    <div class="links">
        <p>Don't have an account?</p>
        <a href="signup.php">Sign Up</a>
    </div>
</div>

