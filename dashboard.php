<?php
include "config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
}
?>

<h2>Dashboard</h2>

<a href="book.php">Book Appointment</a><br>
<a href="my appointments.php">My Appointments</a><br>
<a href="logout.php">Logout</a>