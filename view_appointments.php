<html>
 <head>
    <link rel="stylesheet" href="style.css">
</head>
<?php
include "db.php";

$sql = "SELECT * FROM appointments";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo $row['patient_name'] . " - " . $row['doctor_name'] . " - " . $row['date'] . " - " . $row['time'] . "<br>";
}
?>
</html>