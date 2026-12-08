<?php
require "c.php";

// Doctor အသစ်ထည့်ရန် logic
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_doctor'])) {
    $doctor_name = $_POST['doctor_name'];
    $doctor_email = $_POST['doctor_email'];

    $insertQuery = "INSERT INTO doctor (name, email) VALUES ('$doctor_name', '$doctor_email')";
    
    if (mysqli_query($conn, $insertQuery)) {
        echo "<script>alert('New doctor added successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}

// Doctor အရေအတွက်ရေတွက်ခြင်း
$doctorquery = "SELECT COUNT(*) AS total FROM doctor";
$result = mysqli_query($conn, $doctorquery);
$doctorData = mysqli_fetch_assoc($result);
$doctor = $doctorData['total'];

// Patient အရေအတွက်ရေတွက်ခြင်း
$pquery = "SELECT COUNT(*) AS total FROM patients";
$result = mysqli_query($conn, $pquery);
$patientData = mysqli_fetch_assoc($result);
$patients = $patientData['total'];

$pquery = "SELECT COUNT(*) AS total FROM users";
$result = mysqli_query($conn, $pquery);
$userData = mysqli_fetch_assoc($result);
$user = $userData['total'];

$squery = "SELECT COUNT(*) AS total FROM services1";
$result = mysqli_query($conn, $squery);
$serviceData = mysqli_fetch_assoc($result);
$service = $serviceData['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            display: flex;
            background: linear-gradient(to right, #e3f2fd, #bbdefb);
            overflow-x: hidden;
        }
        .sidebar {
        width: 200px; /* Smaller width */
        background: linear-gradient(to right, #e3f2fd, #bbdefb);
        color: white;
        padding: 15px;
        height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        box-shadow: 3px 0 8px rgba(0, 0, 0, 0.2);
        position: fixed;
        left: 0;
    }

    .profile {
        text-align: center;
        width: 100%;
        padding-bottom: 15px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    }

    .profile img {
        width: 80px; /* Smaller profile picture */
        border-radius: 50%;
        margin-bottom: 8px;
        border: 2px solid white;
        transition: 0.3s;
    }

    .profile img:hover {
        transform: scale(1.1);
        box-shadow: 0px 6px 15px rgba(255, 255, 255, 0.3);
    }

    .profile p {
        font-size: 16px;
        font-weight: bold;
        margin-bottom: 2px;
        color:rgb(7, 8, 8);
    }

    .profile span {
        font-size: 12px;
        color:rgb(13, 12, 12);
    }

    ul {
        width: 100%;
        padding: 0;
        list-style: none;
        margin-top: 10px;
        text-decoration: none;
    }

    ul li {
        padding: 10px;
        cursor: pointer;
        font-size: 17px;
        font-weight: bold;
        transition: 0.3s;
        border-radius: 4px;
        display: flex;
        align-items: center;
        color: black;
    }
    ul li a{
        text-decoration: none;
    }

    ul li i {
        font-size: 22px;
        margin-right: 8px;
        color: blue;
    }

    ul li:hover {
        background: rgba(255, 255, 255, 0.2);
    }

    /* .logout {
        width: 100%;
        padding: 10px;
        background: linear-gradient(135deg, #ff9a9e, #fad0c4);
        color: white;
        border: none;
        cursor: pointer;
        border-radius: 4px;
        font-size: 14px;
        font-weight: bold;
        transition: 0.3s;
        margin-top: auto; /* Adjusted to be right after Patients */
    } */

    /* .logout:hover {
        background: linear-gradient(135deg, #ff758c, #ff7eb3);
    } */

    
        .main-content {
            flex-grow: 1;
            margin-left: 260px;
            padding: 30px;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 15px;
            border-radius: 12px;
            margin-left: 220px;
            box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.1);
        }
        input[type="text"] {
            padding: 12px;
            width: 60%;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
            transition: 0.3s;
        }
        input[type="text"]:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0px 0px 8px rgba(52, 152, 219, 0.5);
        }
        button {
            background: #27ae60;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            border-radius: 6px;
            font-size: 16px;
            font-weight: bold;
            transition: 0.3s;
        }
        button:hover {
            background: #219150;
        }
        .status {
            display: flex;
            justify-content: space-around;
            margin-top: 80px; /* Section ကို 80px အထိ အောက်ရွှေ့ */
            flex-wrap: wrap;
            margin:50px 170px 50px;
            gap: 10px;
        }
        .card {
            background: linear-gradient(135deg, #8e44ad, #2980b9);
            color: white;
            padding: 40px;
            text-align: center;
            width: 180px;
            border-radius: 15px;
            font-size: 22px;
            font-weight: bold;
            box-shadow: 5px 8px 16px rgba(0, 0, 0, 0.2);
            transition: 0.3s;
            position: relative;
            margin-left: 250px;
            margin-top:50px;
           
        }
        .card:hover {
            transform: scale(1.1);
            box-shadow: 7px 10px 20px rgba(0, 0, 0, 0.3);
        }
        .card::after {
            content: "";
            position: absolute;
            bottom: -8px;
            left: 50%;
            width: 60%;
            height: 6px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 10px;
            transform: translateX(-50%);
        }

        .button{
            display:inline-block;
            padding:10px 20px;
           font-size:18px;
           background-color: #0099cc;
            color: black;
            text-decoration:none;
            border-radius:5px;
            margin-top: 300px;
        }
            .button:hover{
                background: #ff9800;
            }


    </style>
</head>
<body>
    <div class="sidebar">
        <div class="profile">
            <img src="img/p.avif" alt="Admin Profile">
            <p>Administrator</p>
            <span>admin@gmail.com</span>
        </div>
        <ul>
            <li><i class='bx bx-home'></i><a href="m4.php">Dashboard</a></li>
            <li><i class='bx bx-user'></i><a href="adminpage.php">Doctors</a></li>
            <li><i class='bx bx-calendar'></i><a href="Services3.php">Services</a></li>
            <li><i class='bx bx-group'></i><a href="pselect.php">Patients</a></li>
        </ul>
        <a href="form.php" class="button">Log out</a>
    </div>
    <div class="main-content">
        <header>
            <input type="text" placeholder="Search Doctor name or Email">
            <button>Search</button>
            <div class="date"></div>
        </header>
        <div class="status">
            <div class="card"><?php echo $doctor; ?><br>Doctors</div>
            <div class="card"><?php echo $patients; ?><br>Patients</div>
            <div class="card"><?php echo $user; ?><br>User</div>
            <div class="card"><?php echo $service; ?><br>Services</div>
        </div>
        <!-- <div class="form-container">
            <h2>Add New Doctor</h2>
            <form method="POST">
                <input type="text" name="doctor_name" placeholder="Doctor Name" required>
                <input type="email" name="doctor_email" placeholder="Doctor Email" required>
                <button type="submit" name="add_doctor">Add Doctor</button>
            </form>
        </div> -->
    </div>
</body>
<script>
       
       
    function updateDate() {
        let today = new Date();
        let formattedDate = today.getFullYear() + "-" + 
                            String(today.getMonth() + 1).padStart(2, '0') + "-" + 
                            String(today.getDate()).padStart(2, '0');
        document.querySelector('.date').textContent = formattedDate;
    }
    updateDate();

    </script>
</html>
