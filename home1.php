<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital management website</title>

    <script src="https://kit.fontawesome.com/c1df782baf.js"></script>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-thin-rounded/css/uicons-thin-rounded.css'>
    <link rel='stylesheet' href='https://cdn-uicons.flaticon.com/2.1.0/uicons-regular-rounded/css/uicons-regular-rounded.css'>
    <link rel="stylesheet" href="home.css">

</head>
<body> 

    <!-- <header>
        
        <div class="logo"><img src="images/logo3.png" alt=""></div>

        <nav class="navbar">
            <a href="#Home">Home</a>
            <a href="#Home">About</a>
            <a href="#Home">Service</a>
            <a href="#Home">Gallery</a>
            <a href="#Home">Blog</a>
            <a href="#Home">Contact</a>
        </nav>

        <div class="right-icons">
            <div id="menu-bars" class="fas fa-bars"></div>
            <div class="btn">Make Appointment</div>
        </div>

    </header> -->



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

<div id="assignmentModal" class="modal">
                <div class="modal-content">
                    <span class="close" onclick="closeModal('assignmentModal')">&times;</span>
                    <h2>Add Assignment</h2>
                    <form method="POST" action="" enctype="multipart/form-data">
                        <input type="text" name="title" placeholder="Title" required>
                        <textarea name="description" placeholder="Description" rows="5" required></textarea>
                        <input type="file" name="file" required>
                        <input type="date" name="due_date" required>
                        <button type="submit" name="add_assignment">Add Assignment</button>
                    </form>
                </div>
            </div>



    <!-- header section ended -->

    <!-- Home section started -->

        <div class="main-home">

            <div class="home">
                <div class="home-left-content">
                    <h1>Welcome To Clinic Appointment System</h1>
                    <h2>We take care our<br> Patients Healths</h2>
                    <p class="lorem">Lorem ipsum dolor sit amet consectetur adipisicing elit. 
                        Possimus numquam veniam porro eius, fugiat vero ut ipsum libero</p>
                
                        <div class="home-btn">
                            <!-- <a href="">Read More</a> -->
                            <!-- <a class="homebtnsec" href="">Appointment</a> -->
                        </div>
                        
                    </div>

                <div class="home-right-content">
                    <img src="img/hero2.png" alt="">
                </div>
            </div>
        </div>


        <div class="technology">
            <div class="main-technology">
                
                <div class="inner-technology">
                    <span></span>
                    <i class="fi fi-tr-hands-heart"></i>
                    <h2>A good way to stay healthy</h2>
                    <p>Eat plenty of fruits, vegetables, and meat and fish, and limit your intake of fatty and sugary foods. Drink plenty of water every day. Exercise your body by walking, jogging, or doing your favorite sport for at least 30 minutes a day. Get 7 to 8 hours of sleep a day. In addition, meditation, yoga, or doing hobbies to reduce stress can also help. Fifth, avoid smoking and alcohol, and get regular health checkups.</p>
                </div>

                <div class="inner-technology">
                    <span></span>
                    <i class="fi fi-rr-doctor"></i>
                    <h2>Receive Treatment</h2>
                    <p><b>Medication</b> Take prescribed medicines as directed.<br><b>Surgery</b> If necessary, undergo surgery under specialist supervision.<br>
                    <b>Natural Remedies</b> Improve your diet and try natural healing methods if appropriate.</p>
                </div>

                <div class="inner-technology">
                    <span></span>
                    <i class="fi fi-tr-user-md"></i>
                    <h2>Which doctor should I consult?</h2>
                    <p>Observe any symptoms you are experiencing.If you feel unwell, seek medical attention.Visit a nearby clinic or hospital.Clearly explain your symptoms to the doctor.The doctor may recommend tests such as blood tests, X-rays, or MRIs.Based on the results, the doctor will diagnose your condition.</p>
                </div>
            </div>
        </div>

    <!-- home section ends -->

    <!-- About us section started -->

        <div class="main-about">

            <div class="about-heading">About Us</div>

            <div class="inner-main-about">
                <div class="about-inner-content-left">
                    <img src="img/about1.png" alt="">
                </div>

                <div class="about-inner-content">
                    <div class="about-right-content">
                        <h2>We're setting Standards in Research <br> what's more, Clinical Care.</h2>
                        <p>We provide the most full medical services, so every person could have the pportunity 
                         o receive qualitative medical help.</p>
                        <p class="aboutsec-content">
                            Our Clinic has grown to provide a world class facility for the treatment of tooth loss, dental cosmetics and bore advanced restorative dentistry. We are among
                             the most qualified implant providers in the AUS with over 30 years of uality training and experience.
                            </p>
                            
                    </div>
                </div>
            </div>
        </div>

    <!-- About us section ends -->

    <!-- our doctors -->

        <!-- <div class="main-doctors">
            <div class="doctors-heading">
                <h2>Our Doctors</h2>
            </div>

            <div class="main-inner-doctor">
                <div class="doc-poster">
                    <div class="doc-icons">
                        <i class="fa-solid fa-share"></i>
                        <i class="fa-solid fa-eye"></i>
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <img src="images/team1.jpg" alt="">

                    <div class="doc-details">
                        <h2>Mr Joe</h2>
                        
                        <i class="fa-brands fa-linkedin"></i>
                        <i class="fa-brands fa-instagram"></i>
                    </div>

                </div>

                <div class="doc-poster">
                    <div class="doc-icons">
                        <i class="fa-solid fa-share"></i>
                        <i class="fa-solid fa-eye"></i>
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <img src="images/team2.jpg" alt="">
                    <div class="doc-details">
                        <h2>Mr Joe</h2>
                        
                        <i class="fa-brands fa-linkedin"></i>
                        <i class="fa-brands fa-instagram"></i>
                    </div>
                </div>

                <div class="doc-poster">
                    <div class="doc-icons">
                        <i class="fa-solid fa-share"></i>
                        <i class="fa-solid fa-eye"></i>
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <img src="images/team3.jpg" alt="">
                    <div class="doc-details">
                        <h2>Mr Joe</h2>
                        
                        <i class="fa-brands fa-linkedin"></i>
                        <i class="fa-brands fa-instagram"></i>
                    </div>
                </div>

                <div class="doc-poster">
                    <div class="doc-icons">
                        <i class="fa-solid fa-share"></i>
                        <i class="fa-solid fa-eye"></i>
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <img src="images/team4.jpg" alt="">
                    <div class="doc-details">
                        <h2>Mr Joe</h2>
                        
                        <i class="fa-brands fa-linkedin"></i>
                        <i class="fa-brands fa-instagram"></i>
                    </div>
                </div>

                <div class="doc-poster">
                    <div class="doc-icons">
                        <i class="fa-solid fa-share"></i>
                        <i class="fa-solid fa-eye"></i>
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <img src="images/team5.jpg" alt="">
                    <div class="doc-details">
                        <h2>Mr Joe</h2>
                        
                        <i class="fa-brands fa-linkedin"></i>
                        <i class="fa-brands fa-instagram"></i>
                    </div>
                </div>

                <div class="doc-poster">
                    <div class="doc-icons">
                        <i class="fa-solid fa-share"></i>
                        <i class="fa-solid fa-eye"></i>
                        <i class="fa-solid fa-heart"></i>
                    </div>
                    <img src="images/team6.jpg" alt=""> -->

                    <!-- <div class="doc-details">
                        <h2>Mr Joe</h2>
                        
                        <i class="fa-brands fa-linkedin"></i>
                        <i class="fa-brands fa-instagram"></i>
                    </div>

                </div> -->
            </div>

        </div>

    <!-- our doctors ended -->

    <!-- our services -->

    <div class="our-service">
        <div class="service-heading">
            <h2>Our Services Description</h2>
        </div>

        <div class="main-services">
            <!-- <div class="inner-services">
                <div class="service-icon">
                    <i class="fa-solid fa-truck-medical"></i>
                </div>
                <h3>Health Check</h3>
                <p>We offer extensive medical procedures to outbound & inbound patients what it is and we are very proud achievement staff.</p>
            </div> -->

            <!-- <div class="inner-services">
                <div class="service-icon">
                    <i class="fa-regular fa-hospital"></i>
                </div>
                <h3>Health Check</h3>
                <p>We offer extensive medical procedures to outbound & inbound patients what it is and we are very proud achievement staff.</p>
            </div> -->

            <!-- <div class="inner-services">
                <div class="service-icon">
                    <i class="fa-regular fa-heart"></i>
                </div>
                <h3>Health Check</h3>
                <p>We offer extensive medical procedures to outbound & inbound patients what it is and we are very proud achievement staff.</p>
            </div> -->

            <div class="inner-services">
                <div class="service-icon">
                    <i class="fa-solid fa-notes-medical"></i>
                </div>
                <h3> Prevent Future Health Issues</h3>
                <p>Follow the doctor’s advice carefully.By following these preventive measures, you can reduce the risk of developing serious health conditions and lead a healthier life.


</p>
            </div>

            <div class="inner-services">
                <div class="service-icon">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <h3> Appointment Booking</h3>
                <p>Patients can book appointments online anytime, 24 hours a day.The system sends automated reminders via SMS or email, reducing missed appointments.</p>
            </div>

            <div class="inner-services">
                <div class="service-icon">
                    <i class="fa-solid fa-user-doctor"></i>
                </div>
                <h3>Doctor's recommendation</h3>
                <p>1. Maintain a Strong Immune System<br>2. Be Aware of Emergency Symptoms<br>3. Follow Medical Treatments Properly<br>4. Get Regular Health Check-ups</p>
            </div>


            
        </div>
    </div>

    <!-- our services ended -->

    <!-- customer review -->
   
        <!-- <div class="main-review">
            <section>  
            <div class="review-heading">
                <h1>Our Customers Review</h1>
            </div>

            <div class="main-inner-review">

                <div class="review-inner-content">

                    <div class="review-box">
                        <img src="images/pic1.png" alt="">

                        <h2>Lara John</h2>
                        <div class="review-stars">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
    
                        <div class="review-text">
                            <p>Optio quod assumenda similique provident aliquid corrupti minima maxime tempore! Quas illo porro fuga consectetur repellat </p>
                        </div>

                    </div>

                    <div class="review-box">
                        <img src="images/pic2.png" alt="">

                        <h2>Lara John</h2>
                        <div class="review-stars">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
    
                        <div class="review-text">
                            <p>Optio quod assumenda similique provident aliquid corrupti minima maxime tempore! Quas illo porro fuga consectetur repellat</p>
                        </div>

                    </div>

                    <div class="review-box">
                        <img src="images/pic3.png" alt="">

                        <h2>Lara John</h2>
                        <div class="review-stars">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>
                        </div>
    
                        <div class="review-text">
                            <p>Optio quod assumenda similique provident aliquid corrupti minima maxime tempore! Quas illo porro fuga consectetur repellat</p>
                        </div>

                    </div>

                </div> -->

            </div>
        </section>
        </div>
    
    <!-- customer review -->


    <!-- footer -->

    <div class="main-footer">
        <div class="footer-inner">
            <div class="footer-content">
            <h1>Quick Links</h1>
                <div class="link">
                    <a href="hom.php">Home</a>
                <a href="user2.php">services</a>
                <a href="Doctorhome.php">Doctors</a>
                <a href="contant.php">Contact</a>
               
                </div>
            </div>

            <div class="footer-content">
                <h1>Follow Up</h1>
                <div class="link">
                <a href="https://facebook.com" target="_blank"><i class='bx bxl-facebook'></i></a>
    <a href="https://instagram.com" target="_blank"><i class='bx bxl-instagram'></i></a>
    <a href="https://twitter.com" target="_blank"><i class='bx bxl-twitter'></i></a>
                <!-- <a href="">Home</a>
                <a href="">Home</a> -->
                </div>
            </div>

            <div class="footer-content">
                <h1>Contact Up</h1>
                <div class="link">
                <a><i class='fas fa-phone'></i><br>Phone<br>09445261373</a>
                <a href=""><br>email<br>info@gmail.com</a>
                <a href=""><br>Location<br>123 Clinic Street, Myeik,Myanmar</a>

                </div>
            </div>

        </div>
    </div>
        
    <!-- footer ended -->


    <script src="script.js"></script>

</body>
</html>