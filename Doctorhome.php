













<?php
// Start session to track user login status
session_start();

// Database Connection
$host = "localhost";
$user = "root";
$password = "";
$dbname = "project";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Check if it's the user's first login
if (!isset($_SESSION['first_login']) || $_SESSION['first_login'] == true) {
    $_SESSION['first_login'] = false; // Set flag to false after first visit
    $firstLogin = true; // Flag to trigger the alert
} else {
    $firstLogin = false;
}

// Fetch distinct departments for sidebar filter
$department_query = "SELECT DISTINCT department FROM doctor";
$department_result = $conn->query($department_query);

// Get selected department from GET request
$selected_department = isset($_GET['department']) ? $_GET['department'] : '';

// Fetch doctors based on selected department
$doctor_query = "SELECT doctor_name, degree, department, duty_time, gender, profile_picture FROM doctor";
if (!empty($selected_department)) {
    $doctor_query .= " WHERE department = ?";
    $stmt = $conn->prepare($doctor_query);
    if ($stmt) {
        $stmt->bind_param("s", $selected_department);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        die("Error preparing the SQL query: " . $conn->error);
    }
} else {
    $result = $conn->query($doctor_query);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Clinic Appointment System - Book your doctor appointments easily.">
    <title>Clinic Appointment System</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/boxicons/css/boxicons.min.css">
    
    <style>
    /* CSS styles as before */
    header {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        /* background: rgba(20, 203, 223, 0.22); */
        background: lightblue;
        backdrop-filter: blur(10px);
        padding: 15px 0;
        z-index: 1000;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    .header-container {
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
        margin: 0;
    }

    nav ul li {
        margin: 0 15px;
    }

    nav ul li a {
        font-size: 1rem;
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
        font-size: 0.8rem;
        border-radius: 8px;
        font-weight: bold;
        transition: background 0.3s ease;
    }

    .btn:hover {
        background: #ff9800;
    }

    /* Body padding to avoid overlap with fixed header */
    body {
        padding-top: 120px; /* Increased padding for the fixed header */
        font-family: 'Poppins', sans-serif;
        margin: 0;
        padding: 0;
        display: flex;
        background:rgb(117, 173, 241);
    }

    /* Sidebar adjustments */
    .sidebar {
        width: 200px;  /* Adjusted sidebar width */
        background: #007bff;
        color: white;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        padding: 100px 10px 0;
        box-shadow: 2px 0 5px rgba(0, 0, 0, 0.2);
        overflow-y: auto;
    }

    .sidebar h2 {
        text-align: center;
        font-size: 18px;
    }

    .sidebar button {
        width: 100%;
        padding: 8px;
        font-size: 14px;
        border: none;
        border-radius: 5px;
        margin-bottom: 10px;
        background-color: #fff;
        color: #007bff;
        cursor: pointer;
    }

    .sidebar button:hover {
        background-color: #0056b3;
        color: white;
    }

    /* Adjusted container margin for the smaller sidebar */
    .container {
        margin-left: 220px; /* Increased margin to fit sidebar width */
        margin-top: 60px; /* Adjusted for smaller sidebar and header */
        padding: 20px;
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 20px;
    }

    .card {
        background: #fff;
        width: 280px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        text-align: left;
        padding: 15px;
        transition: 0.3s;
    }

    .card:hover {
        transform: scale(1.05);
    }

    .card img {
        width: 100%;
        height: 150px;
        object-fit: cover;
        border-radius: 8px;
    }

    .info {
        padding: 10px;
    }

    .info strong {
        font-size: 16px;
    }

    .btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        padding: 10px;
        background: #007bff;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        text-align: center;
        transition: background 0.3s ease;
    }

    .btn:hover {
        background: #0056b3;
    }

    </style>

</head>
<body>
<header>
    <div class="header-container">
        <div class="logo">💙 ClinicCare</div>
        <nav>
            <ul>
                <li><a href="hom.php">Home</a></li>
                <li><a href="user2.php">Services</a></li>
                <li><a href="Doctorhome.php">Doctors</a></li>
                <li><a href="contant.php">Contact</a></li>
            </ul>
        </nav>
        <a href="userlogin.php" class="btn login-btn">Login</a>
    </div>
</header>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2><i class='bx bx-clinic'></i> ClinicCare</h2>
        <form method="GET" action="Doctorhome.php">
            <button type="submit" name="department" value="">All Departments</button>
            <?php while ($department = $department_result->fetch_assoc()): ?>
                <button type="submit" name="department" value="<?= htmlspecialchars($department['department']) ?>"
                    <?php if ($department['department'] == $selected_department) echo 'style="background-color: #0056b3; color: white;"'; ?>>
                    <?= htmlspecialchars($department['department']) ?>
                </button>
            <?php endwhile; ?>
        </form>
    </div>

    <!-- Doctor Cards -->
    <div class="container">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card">
                <img src="<?= htmlspecialchars($row['profile_picture']) ?>" alt="Doctor">
                <div class="info">
                    <strong>Name:</strong> <?= htmlspecialchars($row['doctor_name']) ?><br>
                    <p><strong>Degree:</strong> <?= isset($row['degree']) ? htmlspecialchars($row['degree']) : '' ?></p>
                    <strong>Department:</strong> <?= htmlspecialchars($row['department']) ?><br>
                    <strong>Duty Time:</strong> <?= htmlspecialchars($row['duty_time']) ?><br>
                    <strong>Gender:</strong> <?= htmlspecialchars($row['gender']) ?><br>
                    <a href="#" class="btn" onclick="showSelectAlert()"><i class='bx bx-check-circle'></i> Select</a>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

<?php
$conn->close();
?>
</body>

<script>
// Trigger the alert on first login
<?php if ($firstLogin): ?>
    alert('Welcome to ClinicCare! You have successfully logged in for the first time!');
<?php endif; ?>


// Function to show a confirmation alert when selecting a doctor
function showSelectAlert() {
    alert('Do you have no account! Plase at first login!');
}
</script>

</html>
