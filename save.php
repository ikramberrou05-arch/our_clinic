
<html>
    <head>
    <link rel="stylesheet" href="style.css">
</head>
<?php
$conn = mysqli_connect("localhost", "root", "", "clinic_db");

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO patients (name, email, password) 
        VALUES ('$name', '$email', '$password')";

if(mysqli_query($conn, $sql)){
    echo "Registration successful";
} else {
    echo "An error occurred";
}
?>
</html>