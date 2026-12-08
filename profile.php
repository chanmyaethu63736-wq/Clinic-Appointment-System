<?php
session_start();
require 'c.php';

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

$full_name = "N/A";
$email = isset($_SESSION['email']) ? $_SESSION['email'] : "N/A";

$query = "SELECT full_name FROM users WHERE email = ?";
if ($email !== "N/A") {
    if ($stmt = mysqli_prepare($conn, $query)) {
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $full_name);
        if (!mysqli_stmt_fetch($stmt)) {
            $full_name = "User not found";
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - ClinicCare</title>
    <script src="profile.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');


        :root{
    --maincolor:#28b495;
    --secondcolor:#f8a803;
    --thirdcolor:#f4ab01;
    --textcolor:#4A5764;
}

html{
    font-size: 62.5%;
    overflow-x: hidden;
    scroll-behavior: smooth;
    scroll-padding-top: 6rem;
}
header {
    position: fixed;
    top: 0;
    width: 100%;
    background: rgba(255, 255, 255, 0.1);
    background-color: lightblue;
    backdrop-filter: blur(10px);
    padding: 15px 0;
    z-index: 1000;
    box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    
}

.container {
    display: flex;
    justify-content: space-between;
    align-items: center;
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

.logo {
    font-size: 24px;
    font-weight: bold;
    color: #007bff;
}


nav ul {
    display: flex;
    list-style: none;
    padding: 0;
}

nav ul li {
    margin: 0 15px;
}

nav ul li a {
     font-size: 1.7rem;
    text-decoration: none;
    color: #007bff;
    font-weight: bold;
    transition: color 0.3s ease;
}

nav ul li a:hover {
    color: #ff9800;
    
}


.btn {
    background: #007bff;
    color: white;
    padding: 12px 20px;
    text-decoration: none;
    font-size: 1.3rem;
    border-radius: 8px;
    font-weight: bold;
    transition: background 0.3s ease;
}
.btn:hover {
    background: #ff9800;
}

        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .profile-container {
            max-width: 350px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            transition: all 0.3s ease;
        }

        .profile-header h2 {
            color: #fff;
            font-weight: 600;
        }

        .profile-pic {
            position: relative;
            margin-top: 15px;
        }

        .profile-pic img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            border: 4px solid #fff;
        }

        .upload-btn {
            position: absolute;
            bottom: 5px;
            right: 5px;
            background: #ff9800;
            color: white;
            padding: 8px;
            border-radius: 50%;
            cursor: pointer;
        }

        .profile-info {
            text-align: left;
            margin-top: 15px;
        }

        .profile-info label {
            font-weight: 600;
            color: white;
            display: block;
            margin-top: 10px;
        }

        .profile-info input {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 6px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 16px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            background: #e74c3c;
            color: white;
            transition: 0.3s;
        }

        button:hover {
            background: #c0392b;
        }

        .theme-toggle {
            position: absolute;
            top: 20px;
            right: 20px;
            font-size: 24px;
            cursor: pointer;
            color: white;
            transition: 0.3s;
        }
    </style>
</head>
<body>
<header>
    <div class="container">
        <div class="logo">💙 ClinicCare</div>
        <nav>
            <ul>
            <li><a href="home1.php">Home</a></li>
                <li><a href="user22.php">Services</a></li>
                <li><a href="Doctorhome1.php">Doctors</a></li>
                <li><a href="index1.php">Appointment</a></li>
                <li><a href="contant1.php">Contact</a></li>
            </ul>
        </nav>
        <a href="profile.php" class="btn login-btn">profile</a>
    </div>
</header>


    <div class="theme-toggle">
        <i class="fas fa-moon" id="dark-mode-toggle"></i>
    </div>
    <div class="profile-container">
        <div class="profile-header">
            <h2>My Profile</h2>
        </div>
        <div class="profile-pic">
            <img id="profile-img" src="img/p.avif" alt="Profile Picture">
            <label for="file-input" class="upload-btn"><i class="fas fa-camera"></i></label>
            <input type="file" id="file-input" accept="image/*" style="display: none;">
        </div>
        <div class="profile-info">
            <label>Full Name:</label>
            <input type="text" value="<?php echo htmlspecialchars($full_name); ?>" disabled>
            <label>Email:</label>
            <input type="email" value="<?php echo htmlspecialchars($email); ?>" disabled>
            <button id="logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </div>
    </div>
</body>
</html>
