<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Base query
$sql = "SELECT * FROM patients WHERE 1=1"; // Ensures WHERE conditions append correctly
$params = [];
$types = "";

// Check if search term is provided
if (isset($_POST['search']) && !empty($_POST['search'])) {
    $searchTerm = "%" . $_POST['search'] . "%"; // For partial match

    // If the search term is numeric, search specifically by ID
    if (is_numeric($_POST['search'])) {
        $sql .= " AND id = ?";
        $params = [$_POST['search']]; // Searching for exact ID match
        $types = "i"; // 'i' for integer
    } else {
        // General search for Name, Doctor, or Appointment Date
        $sql .= " AND (name LIKE ? OR doctor_name LIKE ? OR appointment_date LIKE ?)";
        $params = [$searchTerm, $searchTerm, $searchTerm];
        $types = "sss"; // All treated as strings for LIKE operation
    }
}

// Prepare and execute the query
$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Handle delete request if any
if (isset($_POST['delete_id'])) {
    $deleteId = $_POST['delete_id'];

    // Delete query
    $deleteQuery = "DELETE FROM patients WHERE id = ?";
    $deleteStmt = $conn->prepare($deleteQuery);
    $deleteStmt->bind_param("i", $deleteId);
    if ($deleteStmt->execute()) {
        echo json_encode(['status' => 'success']);
    } else {
        echo json_encode(['status' => 'error']);
    }
    $deleteStmt->close();
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/boxicons@2.1.4/css/boxicons.min.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Records</title>
    <style>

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
        color:rgb(11, 11, 11);
    }

    .profile span {
        font-size: 12px;
        color:rgb(12, 12, 12);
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


        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            background-color: #f0f8ff; /* Soft blue background */
            color: #333;
        }
        h2 {
            text-align: center;
            color: #0066cc; /* Hospital blue */
            padding: 20px;
            background-color: #e6f7ff; /* Light blue */
            margin-top: 0;
            margin-left:450px;
        }
        .container {
            width: 90%;
            max-width: 1200px;
            margin-left: 10 auto;
          
        }
        form {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        
        }
        input[type="text"] {
            padding: 10px;
            width: 300px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 5px;
            margin-left:300px;
            margin-top:12px;
        
        }
        button {
            padding: 10px 20px;
            font-size: 16px;
            margin-left: 10px;
            background-color: #0099cc; /* Lighter hospital blue */
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top:auto;
        }
        button:hover {
            background-color: #0077b3; /* Darker blue on hover */
        }
        table {
            margin-left:240px;
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #0066cc; /* Hospital blue */
            color: white;
            font-size: 18px;
        }
        tr:nth-child(even) {
            background-color: #f7faff; /* Lightest blue for alternating rows */
        }
        tr:hover {
            background-color: #f1f9ff; /* Hover effect with light blue */
        }
        .no-records {
            text-align: center;
            padding: 20px;
            color: #888;
        }
        .delete-btn {
            background-color: red;
            color: white;
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .delete-btn:hover {
            background-color: darkred;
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
            <li><i class='bx bx-home'></i><a href="m4.php">Dashboard</a> </li>
            <li><i class='bx bx-user'></i><a href="adminpage.php">Doctors</a> </li>
            <li><i class='bx bx-calendar'></i><a href="Services3.php">Services</a> </li>
            <!-- <li><i class='bx bx-notepad'></i><a href=""> Appointment</li> -->
            <li><i class='bx bx-group'></i><a href="pselect.php">Patients</a> </li>
        </ul>
        
        
        <a href="form.php" class="button">Log out</a>
    </div> 
    

<div class="container">
    <h2>Patient Records</h2>

    <!-- Search Form -->
    <form method="POST" action="">
        <input type="text" name="search" placeholder="Search ID, Name, Doctor, or Date" value="<?php echo isset($_POST['search']) ? htmlspecialchars($_POST['search']) : ''; ?>">
        <button type="submit">Search</button>
    </form>

    <!-- Table -->
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Gender</th>
            <th>Contact</th>
            <th>Doctor</th>
            <th>Appointment Date</th>
            <th>Medical History</th>
            <th>Action</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            $counter = 1; // Start row numbering from 1
            while ($row = $result->fetch_assoc()) {
                echo "<tr>
                    <td>{$counter}</td>  <!-- Renumbered ID -->
                    <td>" . htmlspecialchars($row['name']) . "</td>
                    <td>{$row['age']}</td>
                    <td>{$row['gender']}</td>
                    <td>" . htmlspecialchars($row['contact']) . "</td>
                    <td>" . htmlspecialchars($row['doctor_name']) . "</td>
                    <td>{$row['appointment_date']}</td>
                    <td>" . htmlspecialchars($row['medical_history']) . "</td>
                    <td><button class='delete-btn' data-id='{$row['id']}'>Delete</button></td>
                </tr>";
                $counter++;  // Increment counter for the next row
            }
        } else {
            echo "<tr><td colspan='9' class='no-records'>No records found</td></tr>";
        }
        ?>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    // Handle Delete button click
    $(".delete-btn").click(function(){
        var patientId = $(this).data("id");
        var row = $(this).closest("tr");

        if(confirm("Are you sure you want to delete this record?")) {
            $.ajax({
                url: "", // Send the request to the same page
                type: "POST",
                data: { delete_id: patientId },
                success: function(response) {
                    var data = JSON.parse(response);
                    if(data.status === "success") {
                        row.remove();  // Remove the row from the table
                    } else {
                        alert("Failed to delete the record.");
                    }
                },
                error: function() {
                    alert("Error occurred while deleting the record.");
                }
            });
        }
    });
});
</script>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
