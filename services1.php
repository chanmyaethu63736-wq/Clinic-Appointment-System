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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Upload image to server
    $uploadDir = "uploads/"; // Directory to store images
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true); // Create directory if it doesn't exist
    }

    $imagePath = $uploadDir . basename($_FILES["image"]["name"]);
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $imagePath)) {
        // Get form data
        $eng_title = $_POST["eng_title"];
        $myanmar_title = $_POST["myanmar_title"];
        $description = $_POST["description"];

        // Insert data into services1 table
        $sql1 = "INSERT INTO services1 (image, eng_title, myanmar_title, description) VALUES (?, ?, ?, ?)";
        $stmt1 = $conn->prepare($sql1);
        $stmt1->bind_param("ssss", $imagePath, $eng_title, $myanmar_title, $description);

        if ($stmt1->execute()) {
            // Insert the same data into services3 table
            $sql2 = "INSERT INTO services3 (image, eng_title, myanmar_title, description) VALUES (?, ?, ?, ?)";
            $stmt2 = $conn->prepare($sql2);
            $stmt2->bind_param("ssss", $imagePath, $eng_title, $myanmar_title, $description);

            if ($stmt2->execute()) {
                header("Location: services3.php"); // Redirect to services3.php after successful insert
                exit(); // Ensure no further code is executed after redirect
            } else {
                echo "Error inserting data into services3: " . $stmt2->error;
            }

            $stmt2->close(); // Close the second statement
        } else {
            echo "Error inserting data into services1: " . $stmt1->error;
        }

        $stmt1->close(); // Close the first statement
    } else {
        echo "Error uploading image.";
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Service</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 50%;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-size: 1.2em;
            margin-bottom: 5px;
            display: block;
        }

        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            font-size: 1em;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        textarea {
            resize: vertical;
        }

        .submit-btn {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #4CAF50;
            color: white;
            font-size: 1.2em;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background-color: #45a049;
        }

    </style>
</head>
<body>
    <div class="container">
        <h1>Upload Service Details</h1>
        <form action="services1.php" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="eng_title">English Title:</label>
                <input type="text" id="eng_title" name="eng_title" required>
            </div>

            <div class="form-group">
                <label for="myanmar_title">Myanmar Title:</label>
                <input type="text" id="myanmar_title" name="myanmar_title" required>
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" rows="4" required></textarea>
            </div>

            <div class="form-group">
                <label for="image">Upload Image:</label>
                <input type="file" id="image" name="image" accept="image/*" required>
            </div>

            <button type="submit" class="submit-btn">Submit</button>
        </form>
    </div>

    <script>
        // Check if the image input is not empty before form submission
        document.querySelector("form").addEventListener("submit", function(e) {
            let imageInput = document.getElementById("image");

            if (imageInput.files.length === 0) {
                alert("Please upload an image.");
                e.preventDefault(); // Prevent form submission
            }
        });
    </script>
</body>
</html>
