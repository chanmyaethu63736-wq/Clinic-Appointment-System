<?php
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "project"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : "";
    $age = isset($_POST['age']) ? intval($_POST['age']) : 0;
    $gender = isset($_POST['gender']) ? htmlspecialchars($_POST['gender']) : "";
    $contact = isset($_POST['contact']) ? htmlspecialchars($_POST['contact']) : "";
    $doctorName = isset($_POST['doctorName']) ? htmlspecialchars($_POST['doctorName']) : "";
    $appointmentDate = isset($_POST['appointmentDate']) ? $_POST['appointmentDate'] : "";
    $medicalHistory = isset($_POST['medicalHistory']) ? htmlspecialchars($_POST['medicalHistory']) : "";

    if (empty($name) || empty($age) || empty($gender) || empty($contact) || empty($doctor_name) || empty($appointment_Date)) {
        die("Error: All fields are required!");
    }
    

    $stmt = $conn->prepare("INSERT INTO patients (name, age, gender, contact, doctorName, appointmentDate, medicalHistory) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sisssss", $name, $age, $gender, $contact, $doctorName, $appointmentDate, $medicalHistory);

    if ($stmt->execute()) {
        echo "<script>alert('Patient registered successfully!'); window.location.href='user.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
    $validGenders = ["Male", "Female", "Other"];
    $gender = isset($_POST['gender']) ? htmlspecialchars($_POST['gender']) : "";
    
    if (!in_array($gender, $validGenders)) {
        die("Error: Invalid gender selected!");
    }
    
    $stmt->close();
    $conn->close();
}


 ?>
<?php
$doctorName = isset($_GET['doctorName']) ? htmlspecialchars($_GET['doctorName']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration</title>
   <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

body {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    height: 100vh;
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: url('img/appo9.jpg') no-repeat center center/cover;
    padding-right: 50px;
}

.container {
    background: rgba(255, 255, 255, 0.2);
    backdrop-filter: blur(10px);
    border-radius: 12px;
    box-shadow: 0px 8px 20px rgba(0, 0, 0, 0.2);
    width: 320px;
    padding: 25px;
    text-align: center;
    border: 1px solid rgba(255, 255, 255, 0.3);
    animation: fadeIn 1s ease-in-out;
}

h2 {
    color: #333;
    font-size: 22px;
    margin-bottom: 15px;
    font-weight: 600;
}

.input-group {
    margin-bottom: 12px;
    text-align: left;
}

label {
    font-weight: 500;
    display: block;
    margin-bottom: 5px;
    color: #333;
    font-size: 14px;
}

input, select, textarea {
    width: 100%;
    padding: 10px;
    border-radius: 6px;
    border: none;
    font-size: 14px;
    background: rgba(255, 255, 255, 0.3);
    color: #333;
    outline: none;
    backdrop-filter: blur(8px);
    transition: 0.3s;
}

button {
    width: 100%;
    padding: 10px;
    background: linear-gradient(135deg, #ffda79, #ff8a00);
    color: #060131;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
    font-weight: 600;
}

button:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 18px rgba(255, 218, 121, 0.7);
}

    </style>
</head>
<body>
    <div class="container">
        <h2>🩺 Patient Registration Form</h2>
        <form id="patientForm" action="patientcheck.php" method="post">
            <div class="input-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Enter your full name" required>
            </div>

            <div class="input-group">
                <label for="age">Age</label>
                <input type="number" id="age" name="age" placeholder="Enter your age" required>
            </div>

            <div class="input-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="" disabled selected>Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>

            <div class="input-group">
    <label for="contact">Contact Number</label>
    <input type="text" id="contact" name="contact" placeholder="Enter your contact number" 
       pattern="^09\d{8,9}$" required title="Contact number must start with 09 and have 10 or 11 digits">
</div>

            <div class="input-group">
    <label for="doctorName">Doctor Name</label>
    <input type="text" id="doctorName" name="doctorName" value="<?= $doctorName ?>" placeholder="Enter doctor's name" required>
</div>

            <div class="input-group">
                <label for="appointmentDate">Appointment Date</label>
                <input type="date" id="appointmentDate" name="appointmentDate" required>
            </div>

            <div class="input-group">
                <label for="medicalHistory">Description</label>
                <textarea id="medicalHistory" name="medicalHistory" rows="3" placeholder="Enter any medical history"></textarea>
            </div>

            <button type="submit">Register</button>
        </form>
        <p id="message"></p>
    </div>

    <script>document.getElementById("patientForm").addEventListener("submit", function(event) {
    let name = document.getElementById("name").value.trim();
    let age = document.getElementById("age").value.trim();
    let gender = document.getElementById("gender").value;
    let contact = document.getElementById("contact").value.trim();
    let doctorName = document.getElementById("doctorName").value.trim();
    let appointmentDate = document.getElementById("appointmentDate").value;

    if (!name  !age  !gender  !contact  !doctorName  !appointmentDate) {
        alert("Please fill in all required fields.");
        event.preventDefault();
    }
});
</script>
</body>
</html>