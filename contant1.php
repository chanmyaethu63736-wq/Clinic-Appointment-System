<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Clinic</title>
    <link rel="stylesheet" href="contant.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/js/all.min.js" crossorigin="anonymous"></script>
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

<section class="contact-section">
<h2>Contact Us</h2>
    <div class="container">
        
        <figure>
            <img src="img/contant.jpg" alt="Clinic Image" class="contact-image" >
            <p>***Our Clinic - Always Ready to Serve You***</p>
        </figure>
        <div class="contact-info">
            <div class="info-box" onclick="showAlert('Phone:09 445 261 373')">
                <i class="fas fa-phone"></i>
                <h3>Phone</h3>
                <p>09 445 261 373</p>
            </div>
            <div class="info-box" onclick="showAlert('Email: info@clinic.com')">
                <i class="fas fa-envelope"></i>
                <h3>Email</h3>
                <p>info@clinic.com</p>
            </div>
            <div class="info-box" onclick="showAlert('Location: 123 Clinic Street, Myeik, Tanintharyi Region, Myanmar')">
                <i class="fas fa-map-marker-alt"></i>
                <h3>Location</h3>
                <p> 123 Clinic Street, Myeik, Tanintharyi Region, Myanmar</p>
            </div>
        </div>
    </div>
</section>

<script>
    function showAlert(message) {
        alert(message);
    }
</script>

</body>
</html>
