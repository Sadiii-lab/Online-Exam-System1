<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome | EXAM.IO</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { 
            margin: 0;
            font-family: 'Inter', sans-serif; 
            background-color: #FDFDFB; /* Very light cream */
            color: #2D2D2D;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Simple Header */
        nav {
            padding: 40px 80px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo { font-weight: 600; font-size: 1.2rem; letter-spacing: 1px; }
        .logo span { color: #D4AF37; }

        /* Hero Content */
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 20px;
        }

        h1 { 
            font-size: 3.5rem; 
            font-weight: 300; 
            margin: 0; 
            letter-spacing: -1px;
            line-height: 1.2;
        }
        h1 b { font-weight: 600; }

        p { 
            color: #707070; 
            font-size: 1.1rem; 
            margin: 25px 0 40px 0; 
            max-width: 500px;
            line-height: 1.6;
        }

        /* Buttons */
        .actions { display: flex; gap: 20px; }
        
        .btn-dark {
            background: #2D2D2D;
            color: #FFF;
            padding: 18px 35px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: 0.3s;
        }
        .btn-dark:hover { background: #D4AF37; }

        .btn-outline {
            background: transparent;
            color: #2D2D2D;
            padding: 18px 35px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            border: 1px solid #E0E0E0;
            transition: 0.3s;
        }
        .btn-outline:hover { border-color: #2D2D2D; }

        footer {
            padding: 40px;
            text-align: center;
            font-size: 0.8rem;
            color: #A0A0A0;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

    <nav>
        <div class="logo">EXAM<span>.</span>IO</div>
        <div class="auth-links">
            <a href="login_form.php" style="text-decoration:none; color:#2D2D2D; font-size: 0.9rem; font-weight:600;">Sign In</a>
        </div>
    </nav>

    <main>
        <h1>Simplify your <b>Exams.</b></h1>
        <p>A quiet, focused space for students to take assessments and track their academic journey.</p>
        
        <div class="actions">
            <a href="signup.php" class="btn-dark">Create Account</a>
            <a href="login_form.php" class="btn-outline">Open Portal</a>
        </div>
    </main>

    <footer>
        © 2026 Examination System — Built for Excellence
    </footer>

</body>
</html>