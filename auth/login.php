<?php
session_start();
include("../config/db.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($result);

    if($user && password_verify($password,$user['password'])){
        $_SESSION['user'] = $user;
        
        if($user['role'] == 'admin'){
            header("Location: ../admin/manage_users.php");
        } else {
            header("Location: ../user/dashboard.php");
        }
    } else {
        echo "Invalid Credentials";
    }
}
?>

<link rel="stylesheet" href="../style.css">
<div class="card">
<h2>Login</h2>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit">Login</button>
</form>
</div>