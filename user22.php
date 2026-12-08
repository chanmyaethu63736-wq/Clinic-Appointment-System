<?php
// Database connection
$host = "localhost"; // Replace with your host
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$database = "project"; // Replace with your database name

$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch data from services3 table
$sql = "SELECT * FROM services3";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services</title>
    <style>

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

.container1 {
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

   
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 10px;
            margin-top:50px;
            
        }
        .container {
            max-width: 1200px;
            margin: auto;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            justify-content: center;
        }
        .card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            width: 500px;
            text-align: center;
            padding: 15px;
            text-align: justify;
        }
        .card img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }
        .card h3 {
            color: #333;
            font-size: 20px;
            margin: 15px 0 10px;
        }
        .card p {
            color: #666;
            font-size: 15px;
            padding: 0 10px;
        }
    </style>
</head>
<body>
<header>
        <div class="container1">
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
    <h1 style="text-align: center; color: #333;font-size: 30px; ">Our Services</h1>
    <div class="container">
        <?php
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<div class='card'>";
                echo "<img src='" . $row['image'] . "' alt='Service Image'>";
                echo "<h3>" . $row['Eng_title'] . "</h3>";
                echo "<p>" . $row['Myanmar_title'] . "</p>";
                echo "<p>" . $row['Description'] . "</p>";
                echo "</div>";
            }
        } else {
            echo "<p style='text-align:center; font-size: 1.2em; color: #999;'>No services available.</p>";
        }
        $conn->close();
        ?>
    </div>
</body>
</html>
