<?php
session_start();
include "db.php";


if (!isset($_SESSION['user_name'])) {
    header("Location: login.php");
    exit();
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    $patient_name = $_SESSION['user_name']; 
    
    
    $doctor_name = $_POST['doctor_name'];
    $date = $_POST['date'];
    $time = $_POST['time'];

    
    $sql = "INSERT INTO appointments (patient_name, doctor_name, date, time) 
            VALUES ('$patient_name', '$doctor_name', '$date', '$time')";

    if ($conn->query($sql)) {
        
        header("Location: my_appointments.php");
        exit();
    } else {
        echo "Database error: " . $conn->error;
    }
} else {
    
    header("Location: appointment.php");
    exit();
}
?>
