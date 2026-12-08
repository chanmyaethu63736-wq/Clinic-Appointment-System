<?php
// Database connection
$host = "localhost"; // Change this if your database is hosted elsewhere
$user = "root"; // Default user in XAMPP/MAMP
$password = ""; // Default password (empty in XAMPP)
$database = "project";

// Connect to MySQL database
$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Retrieve form data
$name = $_POST['name'];
$age = $_POST['age'];
$gender = $_POST['gender'];
$contact = $_POST['contact'];
$doctorName = $_POST['doctorName'];
$appointmentDate = $_POST['appointmentDate'];
$medicalHistory = $_POST['medicalHistory'];

// Prepare SQL statement
$sql = "INSERT INTO patients (name, age, gender, contact, doctor_name, appointment_date, medical_history)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sisssss", $name, $age, $gender, $contact, $doctorName, $appointmentDate, $medicalHistory);

// Execute and check for success
if ($stmt->execute()) {
    echo "<script>
            alert('Patient registered successfully!');
            window.location.href = 'index1.php'; // Redirect back to form
          </script>";
} else {
    echo "<script>
            alert('Error: Unable to register patient.');
            window.history.back(); // Go back to the form
          </script>";
}

// Close connection
$stmt->close();
$conn->close();
?>
