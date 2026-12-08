<?php
$servername = "localhost";
$username = "root"; // Change if needed
$password = ""; // Change if needed
$dbname = "project"; // Ensure this matches your database

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (!isset($_POST['full_name'], $_POST['email'], $_POST['password'], $_POST['confirm_password'])) {
            echo "<script>alert('Error: Missing form data!'); window.location.href = 'userlogin.php';</script>";
            exit();
        }

        $fullName = trim($_POST['full_name']);
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];

        if (empty($fullName) || empty($email) || empty($password) || empty($confirmPassword)) {
            echo "<script>alert('Error: All fields are required!'); window.location.href = 'userlogin.php';</script>";
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo "<script>alert('Error: Invalid email format!'); window.location.href = 'userlogin.php';</script>";
            exit();
        }

        if ($password !== $confirmPassword) {
            echo "<script>alert('Error: Passwords do not match!'); window.location.href = 'userlogin.php';</script>";
            exit();
        }

        // Password must be at least 6 characters
        if (strlen($password) < 6) {
            echo "<script>alert('Error: Password must be at least 6 characters long!'); window.location.href = 'userlogin.php';</script>";
            exit();
        }

        // Hash password for security
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Insert into database
        $sql = "INSERT INTO users (full_name, email, password) VALUES (:full_name, :email, :password)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':full_name', $fullName);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashedPassword);
        $stmt->execute();

        echo "<script>alert('Account successfully created!'); window.location.href = 'form.php';</script>";
        exit();
    }
} catch (PDOException $e) {
    echo "<script>alert('Database Error: " . $e->getMessage() . "'); window.location.href = 'userlogin.php';</script>";
}
?>
