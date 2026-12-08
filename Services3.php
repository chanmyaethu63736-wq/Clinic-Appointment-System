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

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_sql = "DELETE FROM services3 WHERE id = $delete_id";
    if ($conn->query($delete_sql) === TRUE) {
        echo "<script>alert('Record deleted successfully');</script>";
    } else {
        echo "<script>alert('Error deleting record: " . $conn->error . "');</script>";
    }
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">
    <title>Upload Service</title>
    <style>
        /* General Styles */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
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
        top: 3px;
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
        color:rgb(12, 14, 16);
    }

    .profile span {
        font-size: 12px;
        color:rgb(18, 17, 17);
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

    ul li i {
        font-size: 22px;
        margin-right: 8px;
        color: blue;
        text-decoration: none;
    }
    ul li a{
        text-decoration: none;
    }


    ul li:hover {
        background: rgba(255, 255, 255, 0.2);
    }



        body {
            font-family: Arial, sans-serif;
            background-color: #fff;
            margin: 0;
            padding: 0;
        }

        h1 {
            text-align: center;
            color: #333;
            margin-top: 40px;
        }

        /* Table Styles */
        .container{
            width: 1400px;
            margin-left: 150px;
        }
        table {
            width: 90%;
            margin: 40px auto;
            border-collapse: collapse;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        th, td {
            padding: 15px;
            text-align: left;
        }

        th {
            background-color: skyblue;
        }

        td {
            background-color: #f9f9f9;
        }

        tr:nth-child(even) td {
            background-color: #f2f2f2;
        }

        tr:hover td {
            background-color: #e2f4e2;
        }

        .no-data {
            text-align: center;
            font-size: 1.2em;
            color: #999;
        }

        img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 5px;
        }

        .button{
            display:inline-block;
            padding:10px 20px;
           font-size:18px;
           background-color: #0099cc;
            color: black;
            text-decoration:none;
            border-radius:5px;
            margin-top: 280px;
        }
            .button:hover{
                background: #ff9800;
            }
        

        .update-btn {
            background-color: #4CAF50;
            color: white;
            margin: 10px 10px;
            
        }

        .delete-btn {
            background-color: #f44336;
            color: white;
            margin: 10px 10px;
           
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            table {
                width: 100%;
            }

            th, td {
                font-size: 14px;
            }

            img {
                width: 80px;
                height: 80px;
            }
        }

        .add-btn {
            background-color: #008CBA;
            color: white;
            display: block;
            margin: 20px auto;
            width: 150px;
            text-align: center;
            border-radius: 5px;
            margin-right:100px;
            text-decoration: none;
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
            <li><i class='bx bx-home'></i><a href="m4.php">Dashboard</a> </li>
            <li><i class='bx bx-user'></i><a href="adminpage.php">Doctors</a> </li>
            <li><i class='bx bx-calendar'></i><a href="Services3.php">Service</a> </li>
            <!-- <li><i class='bx bx-notepad'></i><a href=""> Appointment</li> -->
            <li><i class='bx bx-group'></i><a href="pselect.php">Patients</a> </li>
        </ul>
        
        
        <a href="form.php" class="button">Log out</a>
    </div> 
    


<div class="container">
    <h1>Services List</h1>
    <a href="services1.php" class="button add-btn">Add Service</a>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>English Title</th>
                <th>Myanmar Title</th>
                <th>Description</th>
                <th>Actions</th> <!-- Added column for buttons -->
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch data from services3 table
            $sql = "SELECT * FROM services3";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td><img src='" . $row['image'] . "' alt='Service Image'></td>";
                    echo "<td>" . $row['Eng_title'] . "</td>";
                    echo "<td>" . $row['Myanmar_title'] . "</td>";
                    echo "<td>" . $row['Description'] . "</td>";
                    echo "<td>
                            <a href='update.php?id=" . $row['id'] . "' class='button update-btn'>Update</a>
                            <a href='?delete_id=" . $row['id'] . "' class='button delete-btn' onclick='return confirm(\"Are you sure you want to delete this service?\")'>Delete</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='5' class='no-data'>No services found.</td></tr>";
            }

            $conn->close();
            ?>
        </tbody>
    </table>
</div>

</body>
</html>
