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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Records</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background-color: #f0f8ff; }
        h2 { text-align: center; background-color: #e6f7ff; padding: 20px; color: #0066cc; }
        .containers{ width: 150%; max-width: 1500px; margin: 0 auto; font-size: 15px;}
        form { display: flex; justify-content: center; margin-bottom: 20px; }
        input[type="text"], button { padding: 10px; font-size: 16px; border-radius: 5px; }
        input[type="text"] { width: 300px; border: 2px solid #ddd; }
        button { background-color: #0099cc; color: white; border: none; cursor: pointer; margin-left: 10px; }
        button:hover { background-color: #0077b3; }
        table { width: 100%; border-collapse: collapse; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #0066cc; color: white; }
        tr:nth-child(even) { background-color: #f7faff; }
        tr:hover { background-color: #f1f9ff; }
        .no-records { text-align: center; padding: 20px; color: #888; }
        .cancel-btn { background-color: red; color: white; border: none; padding: 5px 10px; cursor: pointer; border-radius: 5px; }

        .button{
            display:inline-block;
            padding:10px 20px;
           font-size:18px;
           background-color: #0099cc;
            color: black;
            text-decoration:none;
            border-radius:5px;
            margin-bottom: 5px;
        }
            .button:hover{
                background: #ff9800;
            }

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


<div class="containers">
    <h2>Patient Records</h2>
    <a href="form1.php" class="button">To fail appointment</a>

    <!-- <button type="submit" onclick="appointment" value="appointment">Appointment</button> -->

    <!-- <form method="POST" action="">
        <input type="text" name="search" placeholder="Search ID, Name, Doctor, or Date" value="<?php echo isset($_POST['search']) ? htmlspecialchars($_POST['search']) : ''; ?>">
        <button type="submit">Search</button>
    </form> -->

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
                   
                </tr>";
                $counter++;  // Increment counter for the next row
            }
        } else {
            echo "<tr><td colspan='9' class='no-records'>No records found</td></tr>";
        }
        ?>
    </table>
</div>

<script>
    function appointment(){
      
      window.location="form1.php";
  }
</script>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
