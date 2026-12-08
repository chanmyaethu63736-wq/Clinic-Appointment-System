<?php
$host = "localhost";
$user = "root";  // Change if needed
$password = "";  // Change if needed
$dbname = "project";

$conn = new mysqli($host, $user, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = trim($_POST['id']);
    $name = trim($_POST['name']);
    $degree = trim($_POST['degree']);
    $department = trim($_POST['department']);
    $duty_time = trim($_POST['duty_time']);
    $gender = $_POST['gender'];

    // Check if the doctor name already exists
    $check_stmt = $conn->prepare("SELECT id FROM doctor WHERE doctor_name = ?");
    $check_stmt->bind_param("s", $name);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        echo "<script>alert('Doctor with this name already exists!'); window.history.back();</script>";
        exit;
    }

    // Handle Profile Picture Upload
    $profile_picture = "";
    if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $target_file = $target_dir . basename($_FILES["profile_picture"]["name"]);
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        // Check if the file is an image
        $check = getimagesize($_FILES["profile_picture"]["tmp_name"]);
        if ($check === false) {
            echo "<script>alert('File is not an image!'); window.history.back();</script>";
            exit;
        }

        // Check if file already exists
        if (file_exists($target_file)) {
            echo "<script>alert('Sorry, file already exists.'); window.history.back();</script>";
            exit;
        }

        // Check file size (max 2MB)
        if ($_FILES["profile_picture"]["size"] > 2097152) {
            echo "<script>alert('Sorry, your file is too large.'); window.history.back();</script>";
            exit;
        }

        // Allow certain file formats
        if (!in_array($imageFileType, ["jpg", "jpeg", "png", "gif"])) {
            echo "<script>alert('Sorry, only JPG, JPEG, PNG & GIF files are allowed.'); window.history.back();</script>";
            exit;
        }

        if (move_uploaded_file($_FILES["profile_picture"]["tmp_name"], $target_file)) {
            $profile_picture = $target_file;
        } else {
            echo "<script>alert('Sorry, there was an error uploading your file.'); window.history.back();</script>";
            exit;
        }
    }

    // Securely Insert Data
    $stmt = $conn->prepare("INSERT INTO doctor (id, doctor_name, degree, department, duty_time, gender, profile_picture) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $id, $name, $degree, $department, $duty_time, $gender, $profile_picture);

    if ($stmt->execute()) {
        echo "<script>alert('Doctor added successfully!'); window.location.href = 'adminpage.php';</script>";
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Doctor</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Quicksand:wght@400;600&display=swap');
        
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #e3f2fd, #bbdefb);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.3);
            width: 320px;
            text-align: center;
            transition: transform 0.3s ease-in-out, box-shadow 0.3s ease-in-out;
        }
        .container:hover {
            transform: scale(1.05);
            box-shadow: 0 20px 35px rgba(0, 0, 0, 0.4);
        }
        h2 {
            color: #fff;
            background: linear-gradient(90deg, #1976d2, #1565c0);
            padding: 10px;
            border-radius: 10px;
            font-size: 22px;
            font-weight: 600;
            text-align: center;
            box-shadow: 0 5px 10px rgba(25, 118, 210, 0.5);
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 8px;
            text-align: left;
            font-size: 14px;
        }
        input, select {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 12px;
            transition: 0.3s;
            background: #f9f9f9;
        }
        select {
            appearance: none; /* Remove default dropdown arrow */
            background-color: #f9f9f9;
            background-image: url('data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%2216%22%20height%3D%2216%22%20viewBox%3D%220%200%2016%2016%22%3E%3Cpath%20fill-rule%3D%22evenodd%22%20d%3D%22M2%206L8%2012L14%206H2Z%22%2F%3E%3C%2Fsvg%3E');
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 30px; /* Space for the arrow */
        }
        input:focus, select:focus {
            border-color: #1976d2;
            box-shadow: 0 0 5px rgba(25, 118, 210, 0.5);
            outline: none;
            background: #fff;
        }
        button {
            width: 100%;
            padding: 10px;
            margin-top: 12px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            background: linear-gradient(90deg, #1976d2, #1565c0);
            color: white;
            font-size: 14px;
            font-weight: bold;
            transition: background 0.3s, transform 0.2s;
            box-shadow: 0 5px 12px rgba(25, 118, 210, 0.5);
        }
        button:hover {
            background: linear-gradient(90deg, #0d47a1, #0b3c91);
            transform: scale(1.05);
            box-shadow: 0 8px 15px rgba(25, 118, 210, 0.6);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Add Doctor</h2>
        <form id="adddoctor" action="" method="POST" enctype="multipart/form-data">
            <label for="profile_picture">Profile Picture:</label>
            <input type="file" name="profile_picture" accept="image/*" required>

            <label for="id">ID:</label>
            <input type="text" name="id" required>

            <label for="name">Name:</label>
            <input type="text" name="name" required>

            <label for="degree">Degree:</label>
            <input type="text" name="degree" required>

            <label for="department">Department:</label>
            <select name="department" required>
                <option value="" disabled selected>Select Department</option>
                <option value="Dentist">Dentist</option>
                <option value="Cardiologist">Cardiologist</option>
                <option value="Orthopedic">Orthopedic</option>
                <option value="Neurologist">Neurologist</option>
                <option value="Otology">Otology</option>
                <option value="General Doctor">General Doctor</option>
                <option value="Eye Specialist">Eye Specialist</option>
            </select>

            <label for="duty_time">Duty Time:</label>
            <input type="time" name="duty_time" required>

            <label for="gender">Gender:</label>
            <select name="gender" required>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <button type="submit">Add</button>
        </form>
    </div>
</body>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const form = document.getElementById("adddoctor");

        form.addEventListener("submit", function (event) {
            const name = form.name.value.trim();
            const degree = form.degree.value.trim();
            const department = form.department.value;
            const dutyTime = form.duty_time.value.trim();
            const gender = form.gender.value;

            if (!name || !degree || !department || !dutyTime || !gender) {
                alert("Please fill in all required fields.");
                event.preventDefault();
                return;
            }

            // Confirm before submission
            if (!confirm("Are you sure you want to add the doctor's details?")) {
                event.preventDefault();
            }
        });
    });
</script>
</html>
