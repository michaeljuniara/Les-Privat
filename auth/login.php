<?php session_start(); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduKapi Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="logo">
        EduKapi
    </div>

    <div class="container">
        <div class="login-card">
            <h1>Welcome Back</h1>

            <form action="process_login.php" method="POST">
                <input
                    type="email"
                    name="email"
                    placeholder="Email Address"
                    required
                >

                <input
                    type="password"
                    name="password"
                    placeholder="Password"
                    required
                >

                <button type="submit">
                    Login
                </button>
            </form>

            <p>
                Didn't have an account?
                <a href="signup.php">Sign Up</a>
            </p>
        </div>
    </div>

</body>
</html>