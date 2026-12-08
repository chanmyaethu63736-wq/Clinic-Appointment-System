<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Regular expressions
    $email_pattern = "/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/";
    $password_pattern = "/^.{6,}$/"; // At least 6 characters

    $errors = [];

    // Validate email
    if (!preg_match($email_pattern, $email)) {
        $errors[] = "Invalid email format. Must contain '@'.";
    }

    // Validate password
    if (!preg_match($password_pattern, $password)) {
        $errors[] = "Password must be at least 6 characters long.";
    }

    // Check password confirmation
    if ($password !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        // Store Data in Session
        $_SESSION['full_name'] = $full_name;
        $_SESSION['email'] = $email;
        $_SESSION['password'] = password_hash($password, PASSWORD_DEFAULT); // Hash Password

        // Redirect to Profile Page
        header("Location: profile.php");
        exit();
    } else {
        $_SESSION['errors'] = $errors;
        header("Location: form.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Sign-Up</title>
    <link rel="stylesheet" href="style.css">
    <script defer src="app.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <div class="container">
        <div class="logo">💙 ClinicCare</div>
        <nav>
            <ul>
                <li><a href="hom.php">Home</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="doctor.php">Doctors</a></li>
                <li><a href="contant.php">Contact</a></li>
            </ul>
        </nav>
        <a href="userlogin.php" class="btn login-btn">Login</a>
    </div>
</header>
    <div class="signup-wrapper">
        <div class="signup-container">
            <form class="signup-form" action="check.php" method="post" id="signupForm" enctype="multipart/form-data">
                <h2>Create an Account</h2>
                <p class="subtitle">Sign up to book your appointment</p>
                <div class="input-group">
                    <input type="text" id="fullname" name="full_name" placeholder="Full Name" required>
                    <span class="icon">&#128100;</span>
                </div>
                <div class="input-group">
                    <input type="email" id="email" name="email" placeholder="Email Address" required>
                    <span class="icon">&#9993;</span>
                </div>
                <div class="input-group">
                    <input type="password" id="password" name="password" placeholder="Password" required>
                    <span class="icon">&#128274;</span>
                </div>
                <div class="input-group">
                    <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm Password" required>
                    <span class="icon">&#128274;</span>
                </div>
                <button type="submit">Sign Up</button>
                <p class="error-message" id="errorMessage"></p>
                <p class="login-link">Already have an account? <a href="form.php">Login</a></p>
            </form>
        </div>
    </div>
</body>




</html>
