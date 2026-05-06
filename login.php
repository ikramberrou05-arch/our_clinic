<?php
session_start();
?>
<html>

<head>
 <title>Login</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body { 
    font-family: Arial, sans-serif; 
    background: linear-gradient(135deg,#0F172a,#1e3a8a,#0ea5e9 100%);
    min-height: 100vh;
    margin: 0;
    display: flex; 
    justify-content: center; 
    align-items: center; 
}
  
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 350px; }
        h2 { text-align: center; color: #333; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        .btn { width: 100%; padding: 10px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer; }
        .btn:hover { background: #0056b3; }
        .alert { padding: 10px; border-radius: 5px; text-align: center; margin-bottom: 15px; font-size: 14px; }
        .success { background-color: #d1ecf1; color: #0c5460; border: 1px solid #bee5eb; }
        .error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
    </style>
</head>
<body>

<div class="card">
    <h2>Login</h2>

    <?php
    
    if (isset($_GET['msg']) && $_GET['msg'] == 'logged_out') {
        echo '<div class="alert success">Logged out successfully.See you soon</div>';
    }

    
    if (isset($_GET['error'])) {
        echo '<div class="alert error">Incorrect email addresss or password</div>';
    }
    ?>

    <form action="check_login.php" method="POST">
        <input type="email" name="email" placeholder="email" required>
        <input type="password" name="password" placeholder="password" required>
        <button type="submit" class="btn">Entrance</button>
    </form>
    
    <p style="text-align: center; font-size: 13px; margin-top: 15px;">
        <a href="register.php"> Register now</a>You d'ont have an account?
    </p>
</div>

</body>
</html>
