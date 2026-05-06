 <?php
session_start();
include "db.php"; 
if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

$patient_name = $_SESSION['user_name'];
?>
<head>
    <title>Book a new appointment</title>
    <link rel="stylesheet" href="style.css">
    <style>
         body { font-family: Arial, sans-serif; background-color: #f4f7f6; }
        .container { display: flex; justify-content: center; align-items: center; height: 80vh; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 400px; }
        .card h2 { text-align: center; color: #333; }
        input, button { width: 100%; padding: 10px; margin: 10px 0; border-radius: 5px; border: 1px solid #ccc; box-sizing: border-box; }
        button { background-color: #007bff; color: white; border: none; cursor: pointer; font-size: 16px; }
        button:hover { background-color: #0056b3; }
        .navbar { background: #007bff; padding: 15px ; color: white; display: flex; justify-content: space-between; }
        .navbar a { color: white; text-decoration: none; margin: 0 10px; }
    </style>
</head>
<body>

<div class="navbar">
    <div>🏥 Clinic</div>
    <div>
        <a href="my_appointments.php">My appointments</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    <div class="card">
        <h2Book a new appointment</h2>
        <p style="text-align: center;"Patient: <b><?php echo htmlspecialchars($patient_name); ?></b></p>
        
        
        <form action="save_appointment.php" method="POST">
            
            <label>Doctor's name</label>
            <input type="text" name="doctor_name" placeholder="Enter the doctor's name" required>

            <label>Date of appointment</label>
            <input type="date" name="date" required>

            <label>Time</label>
            <input type="time" name="time" required>

            <button type="submit">Confirm your booking now </button>
        </form>
    </div>
</div>

</body>
</html>
