<?php
session_start();
?>
<html>
<head>
   <title>Welcome to Our Clinic</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 0; padding: 0; background-color: blue; }
        .navbar { background-color: #0056b3; padding: 10px 0;display: flex; justify-content: space-between; align-items: center; color: white; flex-wrap=wrap}
        .navbar a { color: white; text-decoration:none; margin-left:20px; font-weight: bold; font-size: 14px;flex-wrap=wrap }
        
        .hero-container{ display: flex; align-items: center; justify-content: space-around; padding: 60px 10%; background:linear-gradient(135deg,#0F172a,#1e3a8a,#0ea5e9 100%); }
        .hero-text { max-width: 50%; }
        .hero-text h1 { color: #ffffff; font-size: 48px; margin-bottom: 10px; }
        .hero-text p { color: #ffffff; font-size: 18px; }
        .hero {
    display: flex;
    flex-direction: row;
}

body {
    display: block !important;
}
        .btn-book { background-color: #007bff; color: white; padding: 12px 25px; border-radius: 5px; text-decoration: none; display: inline-block; margin-top: 20px; font-weight: bold; }
        
        .hero-image-placeholder { 
            width: 400px; height:300px; background-color: #e9f1f8; 
            border-radius: 15px; display: flex; align-items: center; 
            justify-content: center; font-size: 80px; color: #0056b3;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1); border: 2px dashed #0056b3;
            margin-top:45px; 
        }
        
        
        .why-choose-us {text-align: center; padding: 60px 20px; background-color: #f1f1f1; }
        .features { display: flex; justify-content: center; gap: 25px; margin-top: 40px;flex-worap:wrap }
        .feature-box { background: white; padding: 30px; border-radius: 12px; width: 280px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); font-weight: bold; }
    </style>
</head>
<body>

<div class="navbar">
    <div style="font-size: 22px; font-weight: bold;">🏥 Clinic</div>
    <div class="nav-links>
        <a href="index.php">Home</a>
        <a href="my_appointments.php">My Appointments</a>
        <a href="appointment.php">Book Appointment</a>
        <a href="login.php">Login</a>
        
        <?php if(isset($_SESSION['user_name'])): ?>
            <a href="logout.php" style="color: #ffb3b3;">Logout</a>
        <?php endif; ?>
    </div>
</div>
<div class="hero-section">
<div class="hero-container">
    <div class="hero-text">
        <h1>Welcome to Our Clinic</h1>
        <p>Professional medical care with easy appointment booking. We provide high quality healthcare services with modern technology.</p>
        <a href="appointment.php" class="btn-book">Book Appointment</a>
    </div>
    
    <div class="hero-image">
       <div class="hero-image-placeholder" style="overflow: hidden; padding: 0;">
            <img src="clinicc.png" alt="Clinic" style="width: 400px; height: auto; object-fit: cover; display: block;">
        </div>
    </div>
</div>

<div class="why-choose-us">
    <h2>Why Choose Us?</h2>
    <p>We provide high quality healthcare services with modern technology.</p>
    
    <div class="features">
        <div class="feature-box">✓ Professional Doctors</div>
        <div class="feature-box">✓ Easy Booking</div>
        <div class="feature-box">✓ Fast Service</div>
    </div>
</div>

<script>
    const btn = document.querySelector('.btn-book');
    btn.addEventListener('click', function() {
        this.style.backgroundColor = '#28a745';
        this.innerText = 'Transfer in progress...';
        console.log("The booking button was successfully pressed!");
    });
</script>

</body>
</html>
