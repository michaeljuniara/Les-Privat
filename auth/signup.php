<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduKapi Sign Up</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="logo">
    EduKapi
</div>

<div class="container">
    <div class="login-card">
        <h1>Create Account</h1>

        <form action="process_signup.php" method="POST">

            <input
                type="text"
                name="nama"
                placeholder="Nama Lengkap"
                required
            >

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

            <input
                type="password"
                name="repeat_password"
                placeholder="Repeat Password"
                required
            >

            <select name="role" id="roleSelect" required onchange="toggleStudentFields()">
                <option value="" selected disabled>
                    Select Role
                </option>
                <option value="student">Student</option>
                <option value="teacher">Teacher</option>
            </select>

            <button type="submit">
                Continue
            </button>

        </form>

        <p>
            Already have an account?
            <a href="login.php">Login</a>
        </p>
    </div>
</div>

</body>
</html>