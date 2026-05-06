<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Patient registration</title>
</head>

<body>

<div class="navbar">
    <div>🏥 Clinic</div>
    <div>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
    </div>
</div>

<div class="container">

    <div class="card">

        <h2>Register a new patient</h2>

        <form action="save.php" method="POST">

            <input type="text" name="name" placeholder="name" required><br><br>

            <input type="email" name="email" placeholder="email" required><br><br>

            <input type="password" name="password" placeholder="password" required><br><br>

            <button class="btn" type="submit">Registration</button>

        </form>

    </div>

</div>

</body>
</html>


