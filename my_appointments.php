<?php
session_start();
include "db.php";
 if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}

$current_patient = $_SESSION['user_name'];
$sql = "SELECT * FROM appointments WHERE patient_name = '$current_patient'";
$result = $conn->query($sql);
?>
<head>
    <title> My Appointments</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .success-msg {
            background-color: #d4edda;
            color: #155724;
            padding: 15px;
            margin: 20px 0;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            text-align: center;
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background-color: #f8f9fa; }
    </style>
</head>
<body>

<div class="navbar">
    <div>🏥 Clinic</div>
    <div>
        <a href="appointment.php">Book a new appointment</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<div class="container">
    
     <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
        <div class="success-msg">
         Welcom!<b><?php echo htmlspecialchars($current_patient);?> You have successfully logged in!</b>، Book your appointment whenever you want.
        </div>
    <?php endif; ?>

    <div class="card">
        <h2>My schedule</h2>

        <table>
            <thead>
                <tr>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Date</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if ($result && $result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) { ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['patient_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['doctor_name']); ?></td>
                        <td><?php echo htmlspecialchars($row['date']); ?></td>
                        <td><?php echo htmlspecialchars($row['time']); ?></td>
                    </tr>
                    <?php } 
                } else { ?>
                    <tr>
                        <td colspan="4">No appointments are currently booked</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
   